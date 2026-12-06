"""CAIRN Records Terminal - restricted disposition archive (internal only)."""
import os
import pwd
import secrets
import sqlite3
from functools import wraps

from flask import Flask, abort, redirect, render_template, request, send_from_directory, session, url_for

from content import RECORDS, UI

BASE_DIR = os.path.dirname(os.path.abspath(__file__))
DB_PATH = os.path.join(BASE_DIR, "admin.db")
ASSETS_DIR = os.path.join(BASE_DIR, "assets")

app = Flask(__name__)
app.config.update(
    # Fresh signing key every boot - nothing on disk to lift and forge a
    # session cookie with.
    SECRET_KEY=secrets.token_hex(32),
    SESSION_COOKIE_NAME="cairn_session",
    SESSION_COOKIE_HTTPONLY=True,
    SESSION_COOKIE_SAMESITE="Lax",
)

# Personnel photos attached to the record that quotes/signs them.
RECORD_PHOTOS = {
    101: ("i_petrov.jpg", "Cmdr. I. Petrov"),
    102: ("m_castel.jpg", "Dr. M. Castel"),
    104: ("m_kade.jpg", "CPO M. Kade"),
    105: ("r_achebe.jpg", "Dr. R. Achebe"),
}


def init_db():
    with sqlite3.connect(DB_PATH) as conn:
        conn.execute(
            "CREATE TABLE IF NOT EXISTS admins ("
            "id INTEGER PRIMARY KEY, username TEXT, password TEXT, role TEXT)"
        )
        # A second, weak-password account here (there used to be one:
        # operator/operator123) would be reachable by guessing alone and
        # would grant the exact same session as the legitimate credential,
        # since sessions carry no role check - that bypasses the sync.conf
        # discovery path entirely. One account, one way in.
        conn.execute(
            "INSERT OR IGNORE INTO admins (id, username, password, role) "
            "VALUES (1, 'administrator', 'Records!Access99', 'superadmin')"
        )


def check_credentials(username, password):
    with sqlite3.connect(DB_PATH) as conn:
        row = conn.execute(
            "SELECT id FROM admins WHERE username = ? AND password = ?",
            (username, password),
        ).fetchone()
    return row is not None


def record_by_id(rid):
    for r in RECORDS:
        if r[0] == rid:
            return {"id": r[0], "title": r[1], "body": r[2], "photo": RECORD_PHOTOS.get(r[0])}
    return None


def login_required(view):
    @wraps(view)
    def wrapped(*args, **kwargs):
        # A successful login (legitimate creds, checked via a parameterized
        # query) is the only thing that gates /dashboard and /records/*.
        if not session.get("authenticated"):
            return redirect(url_for("login"))
        return view(*args, **kwargs)

    return wrapped


@app.context_processor
def inject_ui():
    return {"ui": UI}


@app.get("/assets/<path:fname>")
def assets(fname):
    return send_from_directory(ASSETS_DIR, os.path.basename(fname))


@app.route("/", methods=["GET"])
@app.route("/login", methods=["GET", "POST"])
def login():
    denied = False
    if request.method == "POST":
        if check_credentials(request.form.get("username", ""), request.form.get("password", "")):
            session.clear()
            session["authenticated"] = True
            return redirect(url_for("dashboard"))
        denied = True
    if session.get("authenticated") and request.method == "GET":
        return redirect(url_for("dashboard"))
    return render_template("login.html", denied=denied), (401 if denied else 200)


@app.post("/logout")
def logout():
    session.clear()
    return redirect(url_for("login"))


@app.get("/dashboard")
@login_required
def dashboard():
    return render_template(
        "dashboard.html",
        records=[{"id": r[0], "title": r[1]} for r in RECORDS],
        hostname=os.uname().nodename,
        username=pwd.getpwuid(os.getuid()).pw_name,
    )


@app.get("/records/<int:rid>")
@login_required
def record(rid):
    rec = record_by_id(rid)
    if rec is None:
        return render_template("not_found.html"), 404
    return render_template("record.html", record=rec)


@app.errorhandler(404)
def not_found(_):
    return render_template("not_found.html"), 404


init_db()
