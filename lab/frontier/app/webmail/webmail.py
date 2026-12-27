#!/usr/bin/env python3
"""ROSTER Webmail — OCPA Region 4 internal correspondence gateway."""
import hashlib
import json
import os
import pathlib
import re
import secrets
import smtplib
import threading
import time
import zlib
from email.message import EmailMessage
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from urllib.parse import parse_qs, urlparse

from jinja2 import Environment, FileSystemLoader, StrictUndefined

import store
from content import EMAILS, LATE_MAIL, UI

# Account store migrated from the old provisioning script after the last
# audit: passwords are no longer kept in plaintext, only as MD5 digests
# (unsalted - the migration script just hashed whatever was there).
# sysadmin never went through first-login rotation, so its digest is still
# the provisioning template default; devuser was rotated in 2546-11.
USERS = {
    "sysadmin": "7c6fcedd3e8c1b6e7f52391ed9aaa4d9",
    "devuser": "09c22362404c714872bd726ab42a6bef",
}

# In-memory session store, same pattern as the CAIRN Records Terminal on
# archive. /inbox only renders once /login has actually accepted a
# password - reading it isn't a separate, unauthenticated path.
# token -> [account, time of the last request a person made]
SESSIONS = {}
IDLE = int(os.environ.get("SESSION_IDLE", 20 * 60))
DOMAIN = "ocpa.unsc.mil"


def token_of(handler):
    cookie_header = handler.headers.get("Cookie", "")
    for part in cookie_header.split(";"):
        part = part.strip()
        if part.startswith("roster_session="):
            return part[len("roster_session="):]
    return ""


def session_user(handler, active=True):
    """The account signed in here, or None. A session ends after IDLE seconds
    without use; the page asking for new mail by itself is not use."""
    token = token_of(handler)
    session = SESSIONS.get(token)
    if session is None:
        return None
    if time.monotonic() - session[1] > IDLE:
        SESSIONS.pop(token, None)
        return None
    if active:
        session[1] = time.monotonic()
    return session[0]


ADDRESS = re.compile(r"[A-Za-z0-9._+-]{1,64}@[A-Za-z0-9.-]{1,190}")
REFERENCE = re.compile(r"[mx][0-9]{1,9}")


def submit(sender, recipients, to, subject, body):
    """Hand a message to the mail gateway."""
    message = EmailMessage()
    message["From"], message["To"], message["Subject"] = sender, to, subject
    message.set_content(body)
    with smtplib.SMTP("127.0.0.1", 25, timeout=10) as smtp:
        smtp.send_message(message, sender, recipients)


def late_mail():
    """One staff mail that goes out shortly after the first login of the day."""
    try:
        submit(LATE_MAIL["from"], [LATE_MAIL["to"]], LATE_MAIL["to"], LATE_MAIL["subject"], LATE_MAIL["body"])
    except (OSError, smtplib.SMTPException):
        store.release("late mail")


def own_mail(user):
    """What this mailbox keeps, in the shape mail.js builds it from."""
    return [{"id": f"x{m['id']}", "folder": m["folder"], "from": m["sender"], "to": m["recipients"], "subject": m["subject"],
             "body": m["body"], "at": m["at"], "label": label(m["sender"]) if m["folder"] == "inbox" else "",
             "hue": hue(m["sender"] if m["folder"] == "inbox" else m["recipients"]), "runs": quote_runs(m["body"])}
            for m in store.messages(user)]


def state(user):
    return {"me": f"{user}@{DOMAIN}", "own": own_mail(user), **store.flags(user)}


def one_line(value, width):
    return " ".join(str(value).split())[:width]


def save(user, data, folder):
    """Write a draft, or a sent message once the gateway has taken it."""
    to, subject, body = one_line(data.get("to", ""), 600), one_line(data.get("subject", ""), 200), str(data.get("body", ""))[:60000]
    sender = f"{user}@{DOMAIN}"
    if folder == "sent":
        recipients = [part.strip() for part in to.split(",") if part.strip()]
        if not 0 < len(recipients) <= 10 or not all(ADDRESS.fullmatch(r) for r in recipients):
            return 400
        try:
            submit(sender, recipients, to, subject, body)
        except (OSError, smtplib.SMTPException):
            return 502
    if store.put(user, folder, sender, to, subject, body) is None:
        return 507
    editing = str(data.get("id") or "")
    if REFERENCE.fullmatch(editing) and editing[0] == "x":
        store.drop_draft(user, int(editing[1:]))
    return 200


def act(user, path, data):
    """Everything the page can ask for. Returns an HTTP status."""
    if path == "/mail/send":
        return save(user, data, "sent")
    if path == "/mail/draft":
        return save(user, data, "drafts")
    ref = str(data.get("id", ""))
    if not REFERENCE.fullmatch(ref):
        return 400
    if path == "/mail/flag" and data.get("set") in store.FLAGS:
        store.flag(user, data["set"], ref, bool(data.get("on")))
        return 200
    if path == "/mail/drop" and ref[0] == "x":
        store.drop_draft(user, int(ref[1:]))
        return 200
    return 404


HERE = pathlib.Path(__file__).resolve().parent
PORTAL_ASSETS = pathlib.Path("/var/www/html/portal/assets")

# The only files this gateway serves. Exact-match lookup: the request path is
# never joined onto a directory.
STATIC = {
    "/favicon.png": (PORTAL_ASSETS / "ocpa_seal.png", "image/png"),
    "/ui/roboto.woff2": (PORTAL_ASSETS / "ui/roboto.woff2", "font/woff2"),
    "/ui/noto-sans-tc.woff2": (PORTAL_ASSETS / "ui/noto-sans-tc.woff2", "font/woff2"),
    "/ui/t_reyes.jpg": (PORTAL_ASSETS / "t_reyes.jpg", "image/jpeg"),
    "/ui/icons.svg": (HERE / "icons.svg", "image/svg+xml"),
    "/ui/assembly_points.svg": (HERE / "files/assembly_points.svg", "image/svg+xml"),
    "/ui/cam09_0540.webp": (HERE / "files/cam09_0540.webp", "image/webp"),
    "/ui/mail.css": (HERE / "mail.css", "text/css; charset=utf-8"),
    "/ui/mail.js": (HERE / "mail.js", "text/javascript; charset=utf-8"),
}

# Staff with a badge photo on the directory; everyone else gets initials.
PHOTOS = {"t.reyes@ocpa.unsc.mil": "/ui/t_reyes.jpg"}


# Labels are filed by sender. Personal mail stays without one.
LABELS = {
    "facilities": ("facilities", "cafeteria", "mailroom"),
    "systems": ("systems", "t.reyes"),
    "hr": ("hr", "payroll", "travel"),
    "security": ("security",),
    "records": ("records",),
}


def label(addr):
    sender = addr.split("@")[0]
    return next((name for name, senders in LABELS.items() if sender in senders), "")


def hue(addr):
    return zlib.crc32(addr.encode()) % 360


def short_date(date):
    """Time for today's mail, no year for this year's, as in the list of
    any mail client."""
    if date.startswith("2555-03-20 "):
        return date[11:]
    return date[5:10] if date.startswith("2555") else date[:10]


def snippet(body):
    """The start of a message as one line, without the greeting."""
    parts = [p for p in body.split("\n\n") if p.strip() and not p.startswith(">")]
    if len(parts) > 1 and len(parts[0]) < 24:
        parts = parts[1:]
    return " ".join(" ".join(parts).split())[:160]


def initials(addr):
    parts = addr.split("@")[0].split(".")
    return "".join(p[0] for p in parts[:2] if p).upper()


def quote_runs(body):
    """Split a plain-text message into (depth, text) runs by its leading
    ">" marks, so replies can be indented the way mail clients show them."""
    runs = []
    for line in body.split("\n"):
        depth = 0
        while line.startswith(">"):
            depth, line = depth + 1, line[1:].removeprefix(" ")
        if runs and runs[-1][0] == depth:
            runs[-1][1].append(line)
        else:
            runs.append((depth, [line]))
    return [(depth, "\n".join(lines)) for depth, lines in runs]


templates = Environment(
    loader=FileSystemLoader(HERE / "templates"),
    autoescape=True, trim_blocks=True, lstrip_blocks=True, undefined=StrictUndefined,
)
templates.filters.update(
    initials=initials, quote_runs=quote_runs, label=label, hue=hue, short_date=short_date, snippet=snippet)


def page(name, **values):
    return templates.get_template(name).render(ui=UI, **values).encode()


class WebmailHandler(BaseHTTPRequestHandler):
    def do_GET(self):
        parsed = urlparse(self.path)
        if parsed.path == "/" or parsed.path == "/login":
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page("login.html", failed_user=None, expired=parsed.query == "expired"))
        elif parsed.path == "/mail/state":
            # ?idle: the page is only looking for new mail, nobody is there.
            user = session_user(self, active=parsed.query != "idle")
            self.send_json(*((200, state(user)) if user else (401, {})))
        elif parsed.path == "/inbox":
            user = session_user(self)
            if not user:
                self.send_response(302)
                self.send_header("Location", "/login?expired" if token_of(self) else "/")
                self.end_headers()
                return
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.send_header("Cache-Control", "no-store")
            self.end_headers()
            self.wfile.write(page("inbox.html", emails=EMAILS, user=user, state=state(user), photos=PHOTOS, labels=list(LABELS)))
        elif parsed.path in STATIC:
            path, ctype = STATIC[parsed.path]
            try:
                with open(path, "rb") as f:
                    data = f.read()
                self.send_response(200)
                self.send_header("Content-Type", ctype)
                self.end_headers()
                self.wfile.write(data)
            except OSError:
                self.send_response(404)
                self.end_headers()
        else:
            self.send_response(404)
            self.end_headers()

    def send_json(self, status, data):
        self.send_response(status)
        self.send_header("Content-Type", "application/json")
        self.send_header("Cache-Control", "no-store")
        self.end_headers()
        self.wfile.write(json.dumps(data).encode())

    def do_POST(self):
        length = int(self.headers.get("Content-Length", 0))
        if length > 256 * 1024:
            self.send_json(413, {})
            return
        body = self.rfile.read(length).decode("utf-8", "replace")
        if self.path.startswith("/mail/"):
            user = session_user(self)
            if not user:
                self.send_json(401, {})
                return
            try:
                data = json.loads(body)
            except ValueError:
                data = None
            # Forms on other sites cannot send this type.
            if not isinstance(data, dict) or self.headers.get_content_type() != "application/json":
                self.send_json(400, {})
                return
            status = act(user, self.path, data)
            self.send_json(status, state(user) if status == 200 else {})
            return
        if self.path == "/logout":
            SESSIONS.pop(token_of(self), None)
            self.send_response(302)
            self.send_header("Location", "/")
            self.send_header("Set-Cookie", "roster_session=; Path=/; Max-Age=0")
            self.end_headers()
            return
        params = parse_qs(body)
        if self.path == "/login":
            user = params.get("user", [""])[0]
            pw = params.get("pass", [""])[0]
            # Vulnerable: no rate limiting, no account lockout
            if user in USERS and USERS[user] == hashlib.md5(pw.encode()).hexdigest():
                token = secrets.token_hex(16)
                SESSIONS[token] = [user, time.monotonic()]
                if store.claim("late mail"):
                    threading.Timer(35, late_mail).start()
                self.send_response(302)
                self.send_header("Location", "/inbox")
                self.send_header("Set-Cookie", f"roster_session={token}; Path=/; HttpOnly; SameSite=Lax")
                self.end_headers()
            else:
                self.send_response(200)
                self.send_header("Content-Type", "text/html; charset=utf-8")
                self.end_headers()
                self.wfile.write(page("login.html", failed_user=user, expired=False))
        else:
            self.send_response(404)
            self.end_headers()


if __name__ == "__main__":
    store.setup()
    server = ThreadingHTTPServer(("0.0.0.0", 8025), WebmailHandler)
    print("ROSTER webmail running on port 8025")
    server.serve_forever()
