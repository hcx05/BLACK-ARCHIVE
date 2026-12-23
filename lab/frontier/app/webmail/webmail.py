#!/usr/bin/env python3
"""ROSTER Webmail — OCPA Region 4 internal correspondence gateway."""
import datetime
import hashlib
import html
import re
import secrets
from http.server import ThreadingHTTPServer, BaseHTTPRequestHandler
from urllib.parse import parse_qs, urlparse

from content import EMAILS, UI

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


PORTAL_ASSETS = "/var/www/html/portal/assets/"

# The only files this gateway serves. Exact-match lookup: the request path is
# never joined onto a directory.
STATIC = {
    "/favicon.png": (PORTAL_ASSETS + "ocpa_seal.png", "image/png"),
    "/ui/unsc.svg": (PORTAL_ASSETS + "ui/unsc.svg", "image/svg+xml"),
    "/ui/saira.woff2": (PORTAL_ASSETS + "ui/saira.woff2", "font/woff2"),
    "/ui/share-tech-mono.woff2": (PORTAL_ASSETS + "ui/share-tech-mono.woff2", "font/woff2"),
    "/ui/noto-sans-tc.woff2": (PORTAL_ASSETS + "ui/noto-sans-tc.woff2", "font/woff2"),
    "/ui/t_reyes.jpg": (PORTAL_ASSETS + "t_reyes.jpg", "image/jpeg"),
    "/ui/mail.css": ("/opt/webmail/mail.css", "text/css; charset=utf-8"),
    "/ui/mail.js": ("/opt/webmail/mail.js", "text/javascript; charset=utf-8"),
}

# Staff with a badge photo on the directory; everyone else gets initials.
PHOTOS = {"t.reyes@ocpa.unsc.mil": "/ui/t_reyes.jpg"}


def initials(addr):
    name = addr.split("@")[0]
    parts = [p for p in name.replace(".", " ").split(" ") if p]
    return "".join(p[0] for p in parts[:2]).upper() or "?"


def avatar(addr):
    if addr in PHOTOS:
        return f'<img class="avatar" src="{PHOTOS[addr]}" width="420" height="524" alt="">'
    return f'<span class="avatar" aria-hidden="true">{initials(addr)}</span>'


def page(body, cls=""):
    return (
        f'<!DOCTYPE html><html lang="{UI["lang"]}"><head><meta charset="utf-8">'
        '<meta name="viewport" content="width=device-width, initial-scale=1">'
        f'<title>{UI["page_title"]}</title>'
        '<link rel="icon" type="image/png" href="/favicon.png">'
        '<link rel="stylesheet" href="/ui/mail.css"></head>'
        f'<body class="{cls}"><div class="banner">{UI["banner"]}</div>{body}</body></html>'
    ).encode()


FOLDERS = [(UI["folder_inbox"], True), (UI["folder_sent"], False), (UI["folder_drafts"], False), (UI["folder_trash"], False)]


def activity_html():
    """LOCAL ACTIVITY strip: one row per weekday, one bar per message, placed
    by the hour it came in. Red marks mail from the current year."""
    rows = [""] * 7
    newest = EMAILS[0]["date"][:4]
    for m in EMAILS:
        day, _, clock = m["date"].partition(" ")
        if clock:
            h, mi = clock.split(":")
            cls = ' class="new"' if day[:4] == newest else ""
            rows[datetime.date.fromisoformat(day).weekday()] += f'<i{cls} style="left:{(int(h) * 60 + int(mi)) / 14.4:.1f}%"></i>'
    return '<div class="activity" aria-hidden="true">' + "".join(f"<div>{r}</div>" for r in rows) + "</div>"


def sidebar_html():
    out = f'<div class="brand"><img src="/favicon.png" width="160" height="160" alt=""><b>{UI["brand"]}</b></div><ul class="folders">'
    for name, active in FOLDERS:
        out += f'<li class="active">{name} <span>{len(EMAILS):02d}</span></li>' if active else f"<li>{name}</li>"
    return f'<aside class="sidebar">{out}</ul>{activity_html()}</aside>'


def peek(body):
    """First couple of lines of a message as one run of text. Hard line
    breaks become spaces, except between two CJK characters."""
    return re.sub(r"(?<=[\u3000-\uffef])\s+(?=[\u3000-\uffef])", "", " ".join(body.split()))[:150]


def relay_html():
    """REG4.COMM.RELAY SYS. - the same regional chart the portal shows."""
    try:
        with open(PORTAL_ASSETS + "ui/region4.svg", encoding="utf-8") as f:
            chart = f.read()
    except OSError:
        return ""
    return (
        '<section class="relay"><div class="bar"><span>REG4.COMM.RELAY SYS.</span></div>'
        f'<div class="field"><img src="/ui/unsc.svg" width="633" height="828" alt="">{chart}</div></section>'
    )


def inbox_html():
    rows, messages, month = "", "", None
    for n, m in enumerate(EMAILS, 1):
        day, _, clock = m["date"].partition(" ")
        if day[:7] != month:
            rows += f'{"</ol>" if month else ""}<h2>{day[:7]}</h2><ol>'
            month = day[:7]
        sender, subject, body = (html.escape(m[k]) for k in ("from", "subject", "body"))
        stamp = f"[{clock.replace(':', '')}] " if clock else ""
        rows += (
            f'<li><a href="#m{n}"><span class="who">{stamp}{sender.split("@")[0]}</span><time>{day[5:]}</time>'
            f'<b>{subject}</b><span class="peek">{peek(body)}</span></a></li>'
        )
        messages += (
            f'<article class="msg" id="m{n}"><header>{avatar(m["from"])}<h2 class="subj">{subject}</h2>'
            f'<dl><div><dt>{UI["label_from"]}</dt> <dd class="from">{sender}</dd></div>'
            f'<div><dt>{UI["label_to"]}</dt> <dd>{html.escape(m["to"])}</dd></div>'
            f'<div><dt>{UI["label_date"]}</dt> <dd class="date">{m["date"]}</dd></div></dl></header>'
            f"<pre>{body}</pre></article>"
        )
    return (
        f'<div class="shell">{sidebar_html()}'
        f'<nav class="incoming" aria-label="{UI["inbox_title"]}"><div class="bar"><h1>{UI["inbox_title"]}</h1><span>REG4.COMM.INT.INCOMING</span></div><div class="rows">{rows}</ol></div></nav>'
        f'<main class="message"><div class="bar"><span>REG4.COMM.INT.MESSAGE</span></div>{messages}{relay_html()}</main></div>'
        '<script type="module" src="/ui/mail.js"></script>'
    )


def login_html(error=""):
    return (
        '<main class="gate"><img class="crest" src="/ui/unsc.svg" width="633" height="828" alt="">'
        f'<section><div class="bar"><span>REG4.COMM.INT.ACCESS</span></div><h1>{UI["login_title"]}</h1>{error}'
        '<form method="POST" action="/login">'
        f'<label>{UI["placeholder_user"]}<input name="user" autocomplete="username" placeholder="{UI["placeholder_user"]}"></label>'
        f'<label>{UI["placeholder_pass"]}<input name="pass" type="password" autocomplete="current-password" placeholder="{UI["placeholder_pass"]}"></label>'
        f'<button type="submit">{UI["login_button"]}</button>'
        "</form></section></main>"
    )


class WebmailHandler(BaseHTTPRequestHandler):
    def do_GET(self):
        parsed = urlparse(self.path)
        if parsed.path == "/" or parsed.path == "/login":
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page(login_html(), "access"))
        elif parsed.path == "/inbox":
            if not has_valid_session(self):
                self.send_response(302)
                self.send_header("Location", "/")
                self.end_headers()
                return
            self.send_response(200)
            self.send_header("Content-Type", "text/html; charset=utf-8")
            self.end_headers()
            self.wfile.write(page(inbox_html()))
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
                denied = f"<div class='denied' role='alert'><p>{UI['invalid_creds']} {user}</p><a href='/'>{UI['back_link']}</a></div>"
                self.wfile.write(page(login_html(denied), "access"))


if __name__ == "__main__":
    server = ThreadingHTTPServer(("0.0.0.0", 8025), WebmailHandler)
    print("ROSTER webmail running on port 8025")
    server.serve_forever()
