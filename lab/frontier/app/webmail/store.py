"""Mail kept by the gateway: what this mailbox wrote, received, read, starred
or deleted. The archive of older mail is not in here, it ships with the
gateway (content.py) and is only referred to by its number."""
import contextlib
import sqlite3
import time

DB = "/var/lib/webmail/mail.db"
FLAGS = ("read", "star", "trash")
MAILBOX_LIMIT = 300

SCHEMA = """
CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT, owner TEXT, folder TEXT, sender TEXT,
    recipients TEXT, subject TEXT, body TEXT, at INTEGER);
CREATE TABLE IF NOT EXISTS flags (owner TEXT, kind TEXT, ref TEXT, PRIMARY KEY (owner, kind, ref));
CREATE TABLE IF NOT EXISTS queue (
    id INTEGER PRIMARY KEY AUTOINCREMENT, sender TEXT, recipient TEXT,
    recipients TEXT, subject TEXT, body TEXT);
CREATE TABLE IF NOT EXISTS done (what TEXT PRIMARY KEY);
"""


@contextlib.contextmanager
def db():
    conn = sqlite3.connect(DB, timeout=10)
    conn.row_factory = sqlite3.Row
    try:
        with conn:
            yield conn
    finally:
        conn.close()


def setup():
    with db() as c:
        c.executescript(SCHEMA)


def put(owner, folder, sender, recipients, subject, body):
    """File a message. Returns its number, or None if the mailbox is full."""
    with db() as c:
        if c.execute("SELECT count(*) FROM messages WHERE owner = ?", (owner,)).fetchone()[0] >= MAILBOX_LIMIT:
            return None
        return c.execute(
            "INSERT INTO messages (owner, folder, sender, recipients, subject, body, at) VALUES (?, ?, ?, ?, ?, ?, ?)",
            (owner, folder, sender, recipients, subject, body, int(time.time()))).lastrowid


def messages(owner):
    with db() as c:
        return [dict(row) for row in c.execute("SELECT * FROM messages WHERE owner = ? ORDER BY id", (owner,))]


def drop_draft(owner, number):
    with db() as c:
        if c.execute("DELETE FROM messages WHERE owner = ? AND id = ? AND folder = 'drafts'", (owner, number)).rowcount:
            c.execute("DELETE FROM flags WHERE owner = ? AND ref = ?", (owner, f"x{number}"))


def flags(owner):
    found = {kind: [] for kind in FLAGS}
    with db() as c:
        for row in c.execute("SELECT kind, ref FROM flags WHERE owner = ?", (owner,)):
            found[row["kind"]].append(row["ref"])
    return found


def flag(owner, kind, ref, on):
    with db() as c:
        if on:
            c.execute("INSERT OR IGNORE INTO flags VALUES (?, ?, ?)", (owner, kind, ref))
        else:
            c.execute("DELETE FROM flags WHERE owner = ? AND kind = ? AND ref = ?", (owner, kind, ref))


def claim(what):
    """True for the first caller only."""
    with db() as c:
        return c.execute("INSERT OR IGNORE INTO done VALUES (?)", (what,)).rowcount == 1


def release(what):
    with db() as c:
        c.execute("DELETE FROM done WHERE what = ?", (what,))
