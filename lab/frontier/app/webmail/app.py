"""ROSTER Webmail - OCPA Region 4 internal correspondence gateway."""
import hmac
import secrets

from flask import Flask, abort, redirect, render_template, request, session, url_for

from content import EMAILS, UI

app = Flask(__name__)
app.config.update(
    # Fresh signing key every boot: sessions don't survive a restart, and
    # there is no static key anywhere on disk to lift and forge one with.
    SECRET_KEY=secrets.token_hex(32),
    SESSION_COOKIE_NAME="roster_session",
    SESSION_COOKIE_HTTPONLY=True,
    SESSION_COOKIE_SAMESITE="Lax",
)

# Single provisioned mailbox. sysadmin never went through first-login
# rotation, so it still has the provisioning template's default.
USERS = {
    "sysadmin": "admin123",
}

DOMAIN = "ocpa.unsc.mil"

FOLDERS = [
    ("inbox", "folder_inbox"),
    ("sent", "folder_sent"),
    ("drafts", "folder_drafts"),
    ("trash", "folder_trash"),
]

# Messages are numbered newest-first, in the order the mailbox returns them.
MESSAGES = [dict(email, id=i) for i, email in enumerate(EMAILS, start=1)]


def initials(addr):
    name = addr.split("@")[0]
    parts = [p for p in name.replace(".", " ").split(" ") if p]
    return "".join(p[0] for p in parts[:2]).upper() or "?"


def snippet(body, length=90):
    text = " ".join(line.strip() for line in body.splitlines() if line.strip() and not line.startswith(">"))
    return text if len(text) <= length else text[:length].rstrip() + "…"


app.jinja_env.filters["initials"] = initials
app.jinja_env.filters["snippet"] = snippet


@app.context_processor
def inject_shell():
    return {"ui": UI, "folders": FOLDERS, "inbox_count": len(MESSAGES), "user": session.get("user"), "domain": DOMAIN}


def login_required(view):
    from functools import wraps

    @wraps(view)
    def wrapped(*args, **kwargs):
        # /inbox and every message under it only render once /login has
        # actually accepted a password - there is no unauthenticated path.
        if "user" not in session:
            return redirect(url_for("login"))
        return view(*args, **kwargs)

    return wrapped


@app.get("/")
def index():
    return redirect(url_for("inbox") if "user" in session else url_for("login"))


@app.route("/login", methods=["GET", "POST"])
def login():
    error = None
    username = ""
    if request.method == "POST":
        username = request.form.get("user", "")
        password = request.form.get("pass", "")
        expected = USERS.get(username)
        # No rate limiting, no account lockout.
        if expected is not None and hmac.compare_digest(expected, password):
            session.clear()
            session["user"] = username
            return redirect(url_for("inbox"))
        error = f"{UI['invalid_creds']} {username}"
    return render_template("login.html", error=error, username=username)


@app.post("/logout")
def logout():
    session.clear()
    return redirect(url_for("login"))


@app.get("/inbox")
@login_required
def inbox():
    return render_template("mailbox.html", folder="inbox", messages=MESSAGES, current=None)


@app.get("/inbox/<int:msg_id>")
@login_required
def message(msg_id):
    if not 1 <= msg_id <= len(MESSAGES):
        abort(404)
    return render_template("mailbox.html", folder="inbox", messages=MESSAGES, current=MESSAGES[msg_id - 1])


@app.get("/folder/<name>")
@login_required
def folder(name):
    if name == "inbox":
        return redirect(url_for("inbox"))
    if name not in {key for key, _ in FOLDERS}:
        abort(404)
    return render_template("mailbox.html", folder=name, messages=[], current=None)
