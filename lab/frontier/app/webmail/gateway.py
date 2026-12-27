#!/usr/bin/env python3
"""OCPA Region 4 mail gateway. Takes mail over SMTP on the loopback address,
queues it, and delivers it to the mailboxes on this host or returns it."""
import email
import email.policy
import os
import pwd
import re
import socketserver
import threading
import time

import store
from content import UI

DOMAIN = "ocpa.unsc.mil"
DAEMON = f"mailer-daemon@{DOMAIN}"
# Mailboxes that belong to a desk, not to a person.
DESKS = {"cafeteria", "facilities", "hr", "mailroom", "payroll", "records", "security", "systems", "travel"}
STAFF_LIST = "all-staff"
DUTY = "sysadmin"
SIZE = 256 * 1024
ADDRESS = re.compile(r"<([A-Za-z0-9._+-]{1,64}@[A-Za-z0-9.-]{1,190})?>")


def log(text):
    print(time.strftime("%b %d %H:%M:%S"), text, flush=True)


def route(sender, recipient):
    """Where a message goes: (mailbox, None), or (None, reason)."""
    name, _, domain = recipient.lower().partition("@")
    writer = sender.lower().partition("@")[0]
    if domain != DOMAIN:
        return None, "550 5.7.1 shared accounts cannot send outside the network"
    if name == STAFF_LIST:
        # Staff mail shows up on the duty desk like everywhere else.
        return (DUTY, None) if writer in DESKS else (None, "550 5.7.1 not permitted to post to this list")
    if name in DESKS or name == DUTY:
        return name, None
    # The same answer for every name, in use or not.
    return None, "550 5.7.1 personal mailboxes do not accept mail from shared accounts"


def deliver(item):
    mailbox, reason = route(item["sender"], item["recipient"])
    if mailbox and store.put(mailbox, "inbox", item["sender"], item["recipients"], item["subject"], item["body"]) is None:
        mailbox, reason = None, "552 5.2.2 mailbox full"
    log(f"q{item['id']}: from=<{item['sender']}> to=<{item['recipient']}> status={'sent' if mailbox else 'bounced'} ({reason or 'delivered'})")
    back = item["sender"].partition("@")[0]
    if reason and item["sender"] != DAEMON and back in DESKS | {DUTY}:
        store.put(back, "inbox", DAEMON, item["sender"], UI["bounce_subject"] % (item["subject"] or UI["no_subject"]),
                  UI["bounce_body"] % (item["recipient"], reason))


def run_queue():
    while True:
        time.sleep(3)
        try:
            with store.db() as c:
                waiting = [dict(row) for row in c.execute("SELECT * FROM queue ORDER BY id")]
            for item in waiting:
                deliver(item)
                with store.db() as c:
                    c.execute("DELETE FROM queue WHERE id = ?", (item["id"],))
        except Exception as error:  # keep the queue for the next run
            log(f"queue: {error}")


def enqueue(sender, recipients, raw):
    message = email.message_from_bytes(raw, policy=email.policy.default)
    part = message.get_body(("plain",))
    text = part.get_content().replace("\r\n", "\n").rstrip("\n") if part else ""
    with store.db() as c:
        for recipient in recipients:
            c.execute("INSERT INTO queue (sender, recipient, recipients, subject, body) VALUES (?, ?, ?, ?, ?)",
                      (sender, recipient, str(message["To"] or recipient)[:600], str(message["Subject"] or "")[:200], text))


class Session(socketserver.StreamRequestHandler):
    timeout = 60

    def say(self, text):
        self.wfile.write(f"{text}\r\n".encode())

    def handle(self):
        try:
            self.talk()
        except (OSError, UnicodeError):
            pass

    def talk(self):
        self.say(f"220 frontier.{DOMAIN} ESMTP")
        sender, recipients = None, []
        while line := self.rfile.readline(1024):
            command = line.decode("ascii", "replace").strip()
            verb = command[:4].upper()
            found = ADDRESS.search(command)
            if verb in ("HELO", "EHLO"):
                self.say(f"250-frontier.{DOMAIN}\r\n250 SIZE {SIZE}" if verb == "EHLO" else f"250 frontier.{DOMAIN}")
            elif verb == "MAIL" and found:
                sender, recipients = found[1] or DAEMON, []
                self.say("250 2.1.0 Ok")
            elif verb == "RCPT" and sender is None:
                self.say("503 5.5.1 need MAIL command")
            elif verb == "RCPT" and found and found[1]:
                if len(recipients) >= 10:
                    self.say("452 4.5.3 too many recipients")
                    continue
                recipients.append(found[1])
                self.say("250 2.1.5 Ok")
            elif verb == "DATA" and recipients:
                self.say("354 End data with <CR><LF>.<CR><LF>")
                raw = self.data()
                if raw is None:
                    self.say("552 5.3.4 message too big")
                else:
                    try:
                        enqueue(sender, recipients, raw)
                        self.say("250 2.0.0 Ok: queued")
                    except Exception as error:
                        log(f"rejected: {error}")
                        self.say("451 4.3.0 message not accepted")
                sender, recipients = None, []
            elif verb == "RSET":
                sender, recipients = None, []
                self.say("250 2.0.0 Ok")
            elif verb == "NOOP":
                self.say("250 2.0.0 Ok")
            elif verb == "VRFY":
                self.say("252 2.0.0 cannot verify user")
            elif verb == "QUIT":
                self.say("221 2.0.0 Bye")
                return
            elif verb in ("MAIL", "RCPT", "DATA"):
                self.say("501 5.5.4 syntax or sequence error")
            else:
                self.say("502 5.5.2 command not recognized")

    def data(self):
        """The message, or None if it is over the limit. Always reads to the
        closing dot."""
        lines, size = [], 0
        while line := self.rfile.readline(SIZE):
            if line in (b".\r\n", b".\n"):
                return b"".join(lines) if size <= SIZE else None
            size += len(line)
            if size <= SIZE:
                lines.append(line[1:] if line.startswith(b"..") else line)
        raise OSError("connection closed inside a message")


class Server(socketserver.ThreadingTCPServer):
    allow_reuse_address = True
    daemon_threads = True


if __name__ == "__main__":
    server = Server(("127.0.0.1", 25), Session)
    # Port 25 needs root, nothing after it does.
    account = pwd.getpwnam("www-data")
    os.setgroups([])
    os.setgid(account.pw_gid)
    os.setuid(account.pw_uid)
    store.setup()
    threading.Thread(target=run_queue, daemon=True).start()
    log("mail gateway listening on 127.0.0.1:25")
    server.serve_forever()
