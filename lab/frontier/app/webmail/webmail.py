#!/usr/bin/env python3
"""ROSTER Webmail — OCPA Region 4 internal correspondence gateway."""
import hashlib
import pathlib
import secrets
import zlib
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from urllib.parse import parse_qs, urlparse

from jinja2 import Environment, FileSystemLoader, StrictUndefined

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
VALID_SESSIONS = set()


def has_valid_session(handler):
    cookie_header = handler.headers.get("Cookie", "")
    for part in cookie_header.split(";"):
        part = part.strip()
        if part.startswith("roster_session="):
            return part[len("roster_session="):] in VALID_SESSIONS
    return False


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
            self.wfile.write(page("login.html", failed_user=None))
        elif parsed.path == "/inbox":
            if not has_valid_session(self):
                self.send_response(302)
                self.send_header("Location", "/")
                self.end_headers()
                return
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page("inbox.html", emails=EMAILS + [LATE_MAIL], late=LATE_MAIL, photos=PHOTOS, labels=list(LABELS)))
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

    def do_POST(self):
        length = int(self.headers.get("Content-Length", 0))
        body = self.rfile.read(length).decode()
        params = parse_qs(body)
        if self.path == "/login":
            user = params.get("user", [""])[0]
            pw = params.get("pass", [""])[0]
            # Vulnerable: no rate limiting, no account lockout
            if user in USERS and USERS[user] == hashlib.md5(pw.encode()).hexdigest():
                token = secrets.token_hex(16)
                VALID_SESSIONS.add(token)
                self.send_response(302)
                self.send_header("Location", "/inbox")
                self.send_header("Set-Cookie", f"roster_session={token}; Path=/")
                self.end_headers()
            else:
                self.send_response(200)
                self.send_header("Content-Type", "text/html; charset=utf-8")
                self.end_headers()
                self.wfile.write(page("login.html", failed_user=user))


if __name__ == "__main__":
    server = ThreadingHTTPServer(("0.0.0.0", 8025), WebmailHandler)
    print("ROSTER webmail running on port 8025")
    server.serve_forever()
