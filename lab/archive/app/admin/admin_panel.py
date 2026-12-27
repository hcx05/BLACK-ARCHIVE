#!/usr/bin/env python3
"""CAIRN Records Terminal — restricted disposition archive (internal only)."""
import os
import pathlib
import pwd
import re
import secrets
import sqlite3
import threading
import time
import unicodedata
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from urllib.parse import parse_qs, urlparse

from jinja2 import Environment, FileSystemLoader, StrictUndefined

from content import RECORDS, SEALED, UI

DB_PATH = "/opt/admin/admin.db"

# Every login, logout and document opened here goes in this file; file access
# on the shares is added to it by audit/smb_audit.py.
ACCESS_LOG = "/var/log/cairn/access.log"
STATION_DATE = "2555-03-20"

# In-memory session store. A successful login (legitimate creds, checked
# via a parameterized query) is what gates /dashboard and /records/*.
# token -> (account, time of login)
SESSIONS = {}


# Individual custody records stay sealed until the reader gives the subject's
# originating case number. A release lasts as long as the login it was given to.
# After FREE_MISMATCHES wrong numbers, every further one suspends releases for
# HOLD_SECONDS, for the whole terminal: logging in again does not clear it.
RELEASED = set()  # (token, record id)
FREE_MISMATCHES = 1
HOLD_SECONDS = 15 * 60
release_lock = threading.Lock()
mismatches = 0
hold_until = 0.0


def request_release(token, rid, given):
    """Returns (outcome, message), outcome being the action for the access log."""
    global mismatches, hold_until
    given = unicodedata.normalize("NFKC", given).strip().upper()
    given = re.sub(r"[\u2010-\u2015\u2212]", "-", given)
    with release_lock:
        if time.time() < hold_until:
            return "RELEASE_HELD", UI["release_held"].format(time.strftime("%H:%M", time.gmtime(hold_until + 59)))
        number = re.fullmatch(r"(?:OCPA-R4-)?(\d{5})", given)
        if not number:
            return "RELEASE_ERROR", UI["release_format"]
        if "OCPA-R4-" + number[1] == SEALED[rid]:
            mismatches = 0
            RELEASED.add((token, rid))
            return "RELEASED", ""
        mismatches += 1
        if mismatches > FREE_MISMATCHES:
            hold_until = time.time() + HOLD_SECONDS
            return "RELEASE_DENIED", UI["release_held"].format(time.strftime("%H:%M", time.gmtime(hold_until + 59)))
        return "RELEASE_DENIED", UI["release_denied"]


def token_of(handler):
    cookie_header = handler.headers.get("Cookie", "")
    for part in cookie_header.split(";"):
        part = part.strip()
        if part.startswith("cairn_session="):
            return part[len("cairn_session="):]
    return ""


def session_of(handler):
    return SESSIONS.get(token_of(handler))


def log_access(handler, user, action, item="-"):
    user = "".join(c if c.isprintable() else "?" for c in user)[:20] or "-"
    with open(ACCESS_LOG, "a") as f:
        f.write(f"{STATION_DATE} {time.strftime('%H:%M:%S')}  {user:<20}  {handler.client_address[0]:<15}  {action:<14}  {item}\n")


def recent_access(count):
    """The last entries, newest first, as (time, user, source, action, item)."""
    with open(ACCESS_LOG, "rb") as f:
        f.seek(max(0, os.fstat(f.fileno()).st_size - 16384))
        lines = f.read().decode("utf-8", "replace").splitlines()
    rows = [re.match(r"(\S+ \S+)  (.{20,}?)  (\S+) *  (\S+) *  (.+)$", line) for line in lines]
    return [[part.strip() for part in row.groups()] for row in rows if row][:-count - 1:-1]


def init_db():
    conn = sqlite3.connect(DB_PATH)
    c = conn.cursor()
    c.execute("""CREATE TABLE IF NOT EXISTS admins (
        id INTEGER PRIMARY KEY, username TEXT, password TEXT, role TEXT
    )""")
    # A second, weak-password account here (there used to be one: operator/
    # operator123) would be reachable by guessing alone and would grant the
    # exact same session as the legitimate credential, since sessions carry
    # no role check - that bypasses the sync.conf discovery path entirely.
    # One account, one way in.
    c.execute("INSERT OR IGNORE INTO admins (id, username, password, role) VALUES (1, 'administrator', 'Records!Access99', 'superadmin')")
    conn.commit()
    conn.close()


def record_by_id(rid):
    for r in CATALOGUE:
        if r["id"] == rid:
            return r
    return None


# Personnel photos attached to the record that quotes/signs them.
RECORD_PHOTOS = {
    101: ("i_petrov.jpg", "Cmdr. I. Petrov"),
    102: ("m_castel.jpg", "Dr. M. Castel"),
    104: ("m_kade.jpg", "CPO M. Kade"),
    105: ("r_achebe.jpg", "Dr. R. Achebe"),
    112: ("r_achebe.jpg", "Dr. R. Achebe"),
}


ASSET_TYPES = {
    ".jpg": "image/jpeg", ".jpeg": "image/jpeg", ".png": "image/png", ".webp": "image/webp", ".svg": "image/svg+xml",
    ".css": "text/css; charset=utf-8", ".js": "text/javascript; charset=utf-8", ".woff2": "font/woff2",
}


templates = Environment(
    loader=FileSystemLoader(pathlib.Path(__file__).resolve().parent / "templates"),
    autoescape=True, trim_blocks=True, lstrip_blocks=True, undefined=StrictUndefined,
)


def fields(text):
    """The "LABEL: value" lines from the head of a document (everything above
    its first blank line)."""
    return re.findall(r"^([A-Z][A-Z ]*): (.+)$", text.split("\n\n")[0], re.M)


# The index lists each document with the date it gives for itself, if any.
CATALOGUE = [{"id": rid, "title": title, "fields": fields(text), "date": dict(fields(text)).get("DATE", ""), "text": text,
              "sealed": rid in SEALED}
             for rid, title, text in RECORDS]


def page(name, **values):
    return templates.get_template(name).render(ui=UI, records=CATALOGUE, **values).encode()


class AdminHandler(BaseHTTPRequestHandler):
    def send_page(self, name, **values):
        self.send_response(200)
        self.send_header("Content-Type", "text/html; charset=utf-8")
        self.end_headers()
        self.wfile.write(page(name, **values))

    def do_GET(self):
        parsed = urlparse(self.path)
        if parsed.path == "/" or parsed.path == "/login":
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page("login.html", denied=False))
        elif parsed.path.startswith("/assets/"):
            fname = os.path.basename(parsed.path)
            ctype = ASSET_TYPES.get(os.path.splitext(fname)[1].lower(), "application/octet-stream")
            try:
                with open(f"/opt/admin/assets/{fname}", "rb") as f:
                    data = f.read()
                self.send_response(200)
                self.send_header("Content-Type", ctype)
                self.end_headers()
                self.wfile.write(data)
            except OSError:
                self.send_response(404)
                self.end_headers()
        elif parsed.path == "/dashboard":
            session = session_of(self)
            if not session:
                self.send_response(302)
                self.send_header("Location", "/")
                self.end_headers()
                return
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page("index.html", opened=session[1], access=recent_access(12), status=[
                (UI["status_hostname"], os.uname().nodename),
                (UI["status_user"], pwd.getpwuid(os.getuid()).pw_name),
                (UI["status_role"], UI["status_role_value"]),
                (UI["status_decommission"], UI["status_decommission_value"]),
            ]))
        elif parsed.path.startswith("/records/"):
            session = session_of(self)
            if not session:
                self.send_response(302)
                self.send_header("Location", "/")
                self.end_headers()
                return
            try:
                rid = int(parsed.path.split("/records/")[1])
            except ValueError:
                rid = -1
            record = record_by_id(rid)
            if record and record["sealed"] and (token_of(self), rid) not in RELEASED:
                self.send_page("sealed.html", record=record, message="")
                return
            log_access(self, session[0], "RECORD_VIEW" if record else "RECORD_MISSING", rid if record else "-")
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page("record.html", record=record, photo=RECORD_PHOTOS.get(rid),
                                  prev=record_by_id(rid - 1), next=record_by_id(rid + 1)))
        else:
            self.send_response(404)
            self.end_headers()

    def do_POST(self):
        length = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(length).decode("utf-8", "replace")
        params = parse_qs(body)
        release = re.fullmatch(r"/records/(\d+)", self.path)
        if release and int(release[1]) in SEALED:
            session, rid = session_of(self), int(release[1])
            message = ""
            if session:
                outcome, message = request_release(token_of(self), rid, params.get("case_number", [""])[0])
                log_access(self, session[0], outcome, rid)
            if message:
                self.send_page("sealed.html", record=record_by_id(rid), message=message)
                return
            self.send_response(303)
            self.send_header("Location", f"/records/{rid}" if session else "/")
            self.end_headers()
            return
        if self.path == "/logout":
            session = SESSIONS.pop(token_of(self), None)
            if session:
                log_access(self, session[0], "LOGOUT")
            self.send_response(302)
            self.send_header("Location", "/")
            self.send_header("Set-Cookie", "cairn_session=; Path=/; Max-Age=0")
            self.end_headers()
            return
        if self.path == "/login":
            username = params.get("username", [""])[0]
            password = params.get("password", [""])[0]
            conn = sqlite3.connect(DB_PATH)
            c = conn.cursor()
            c.execute("SELECT * FROM admins WHERE username=? AND password=?", (username, password))
            result = c.fetchone()
            conn.close()
            if result:
                token = secrets.token_hex(16)
                SESSIONS[token] = (username, int(time.time()))
                log_access(self, username, "LOGIN")
                self.send_response(302)
                self.send_header("Location", "/dashboard")
                self.send_header("Set-Cookie", f"cairn_session={token}; Path=/")
                self.end_headers()
            else:
                log_access(self, username, "LOGIN_DENIED")
                self.send_response(200)
                self.send_header("Content-Type", "text/html; charset=utf-8")
                self.end_headers()
                self.wfile.write(page("login.html", denied=True))


if __name__ == "__main__":
    init_db()
    server = ThreadingHTTPServer(("0.0.0.0", 8080), AdminHandler)
    print("CAIRN records terminal running on port 8080")
    server.serve_forever()
