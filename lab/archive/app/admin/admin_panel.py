#!/usr/bin/env python3
"""CAIRN Records Terminal — restricted disposition archive (internal only)."""
import os
import pwd
import secrets
import sqlite3
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from urllib.parse import parse_qs, urlparse

from content import RECORDS, UI

DB_PATH = "/opt/admin/admin.db"

# In-memory session store. A successful login (legitimate creds, checked
# via a parameterized query) is what gates /dashboard and /records/*.
VALID_SESSIONS = set()


def has_valid_session(handler):
    cookie_header = handler.headers.get("Cookie", "")
    for part in cookie_header.split(";"):
        part = part.strip()
        if part.startswith("cairn_session="):
            return part[len("cairn_session="):] in VALID_SESSIONS
    return False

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
    for r in RECORDS:
        if r[0] == rid:
            return r
    return None


# Personnel photos attached to the record that quotes/signs them.
RECORD_PHOTOS = {
    101: ("i_petrov.jpg", "Cmdr. I. Petrov"),
    102: ("m_castel.jpg", "Dr. M. Castel"),
    104: ("m_kade.jpg", "CPO M. Kade"),
    105: ("r_achebe.jpg", "Dr. R. Achebe"),
}


ASSET_TYPES = {
    ".jpg": "image/jpeg", ".jpeg": "image/jpeg", ".png": "image/png", ".webp": "image/webp",
    ".css": "text/css; charset=utf-8", ".woff2": "font/woff2",
}


def page(title, body, cls=""):
    return (
        f'<!DOCTYPE html><html lang="{UI["lang"]}"><head><meta charset="utf-8">'
        '<meta name="viewport" content="width=device-width, initial-scale=1">'
        f'<title>{title}</title>'
        '<link rel="icon" type="image/webp" href="/assets/oni_seal.webp">'
        '<link rel="stylesheet" href="/assets/cairn.css"></head>'
        f'<body class="{cls}"><div class="classbar">{UI["classbar"]}</div>{body}</body></html>'
    ).encode()


def masthead(heading):
    return (
        '<header class="masthead"><img src="/assets/oni_seal.webp" width="480" height="480" alt="Office of Naval Intelligence">'
        f'<div><p>{UI["login_title"]}</p><h1>{heading}</h1></div></header>'
    )


def login_page(notice=""):
    return page(UI["login_title"], (
        '<main class="gate"><section>'
        '<img class="seal" src="/assets/oni_seal.webp" width="480" height="480" alt="Office of Naval Intelligence">'
        f'<h1>{UI["login_seal_h1"]}</h1><p>{UI["login_warning"]}</p>{notice}'
        '<form method="POST" action="/login">'
        f'<label>{UI["placeholder_user"]}<input name="username" autocomplete="username" placeholder="{UI["placeholder_user"]}"></label>'
        f'<label>{UI["placeholder_pass"]}<input name="password" type="password" autocomplete="current-password" placeholder="{UI["placeholder_pass"]}"></label>'
        f'<button type="submit">{UI["access_button"]}</button>'
        "</form></section></main>"
    ), "door")


def record_links(current=None):
    out = ""
    for rid, title, _ in RECORDS:
        here = ' aria-current="page"' if rid == current else ""
        out += f'<li><a href="/records/{rid}"{here}><span>[{rid}]</span> {title}</a></li>'
    return out


def record_page(record):
    rid, title, text = record
    subject = ""
    if rid in RECORD_PHOTOS:
        fname, pname = RECORD_PHOTOS[rid]
        subject = (
            f'<figure class="subject"><a href="/assets/{fname}" target="_blank" rel="noopener"><img src="/assets/{fname}" alt=""></a>'
            f'<figcaption><b>{pname}</b> {UI["photo_on_file"]}</figcaption></figure>'
        )
    return page(title, (
        f'{masthead(title)}<div class="file"><aside><a class="back" href="/dashboard">{UI["back_to_index"]}</a>{subject}'
        f'<nav><ul>{record_links(rid)}</ul></nav></aside><main><pre>{text}</pre></main></div>'
    ))


class AdminHandler(BaseHTTPRequestHandler):
    def do_GET(self):
        parsed = urlparse(self.path)
        if parsed.path == "/" or parsed.path == "/login":
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(login_page())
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
            if not has_valid_session(self):
                self.send_response(302)
                self.send_header("Location", "/")
                self.end_headers()
                return
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page(UI["dashboard_title"], (
                f'{masthead(UI["dashboard_h1"])}<div class="index"><main><ul class="records">{record_links()}</ul></main>'
                f'<aside><h2>{UI["terminal_status"]}</h2><pre class="backend">'
                f"{UI['status_hostname']} {os.uname().nodename}\n"
                f"{UI['status_user']} {pwd.getpwuid(os.getuid()).pw_name}\n"
                f"{UI['status_role']}\n"
                f"{UI['status_decommission']}\n"
                "</pre></aside></div>"
            ), "hall"))
        elif parsed.path.startswith("/records/"):
            if not has_valid_session(self):
                self.send_response(302)
                self.send_header("Location", "/")
                self.end_headers()
                return
            try:
                rid = int(parsed.path.split("/records/")[1])
            except ValueError:
                rid = -1
            record = record_by_id(rid)
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            if record:
                self.wfile.write(record_page(record))
            else:
                self.wfile.write(page(UI["login_title"], (
                    f'{masthead(UI["dashboard_h1"])}<p class="denied" role="alert">{UI["record_not_found"]}</p>'
                    f'<a class="back" href="/dashboard">{UI["back_to_index"]}</a>'
                )))
        else:
            self.send_response(404)
            self.end_headers()

    def do_POST(self):
        length = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(length).decode()
        params = parse_qs(body)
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
                VALID_SESSIONS.add(token)
                self.send_response(302)
                self.send_header("Location", "/dashboard")
                self.send_header("Set-Cookie", f"cairn_session={token}; Path=/")
                self.end_headers()
            else:
                self.send_response(200)
                self.send_header("Content-Type", "text/html; charset=utf-8")
                self.end_headers()
                denied = f"<div class='denied' role='alert'><h2>{UI['access_denied']}</h2><a href='/'>{UI['back_link']}</a></div>"
                self.wfile.write(login_page(denied))


if __name__ == "__main__":
    init_db()
    server = ThreadingHTTPServer(("0.0.0.0", 8080), AdminHandler)
    print("CAIRN records terminal running on port 8080")
    server.serve_forever()
