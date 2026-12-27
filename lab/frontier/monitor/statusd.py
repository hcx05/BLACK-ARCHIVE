#!/usr/bin/env python3
"""Asks every service on the ROSTER status panel for an answer and records how
long that took. The portal only reads the result: it has no addresses in it."""
import http.client
import json
import os
import smtplib
import time

OUT = "/var/lib/status/status.json"
STEP = 5
KEEP = 40


def http_ok(host, port, path, expect=b""):
    conn = http.client.HTTPConnection(host, port, timeout=3)
    try:
        conn.request("GET", path, headers={"User-Agent": "roster-status/1"})
        reply = conn.getresponse()
        return reply.status == 200 and expect in reply.read()
    finally:
        conn.close()


def webmail():
    with smtplib.SMTP("127.0.0.1", 25, timeout=3) as smtp:
        smtp.noop()
    return http_ok("127.0.0.1", 8025, "/")


CHECKS = {
    "roster": lambda: http_ok("127.0.0.1", 80, "/?page=services"),
    "webmail": webmail,
    "ledger": lambda: http_ok("relay.internal", 3000, "/api/health"),
    "intake": lambda: http_ok("127.0.0.1", 80, "/?page=upload", b'type="file"'),
}


def measure(check):
    """Milliseconds until the answer, or None without a good one."""
    began = time.monotonic()
    try:
        good = check()
    except (OSError, http.client.HTTPException, smtplib.SMTPException):
        good = False
    return round((time.monotonic() - began) * 1000, 1) if good else None


if __name__ == "__main__":
    samples = {name: [] for name in CHECKS}
    while True:
        began = time.monotonic()
        for name, check in CHECKS.items():
            samples[name] = [*samples[name], measure(check)][-KEEP:]
        with open(f"{OUT}.new", "w") as f:
            json.dump({"at": int(time.time()), "ms": samples}, f)
        os.chmod(f"{OUT}.new", 0o644)
        os.replace(f"{OUT}.new", OUT)
        time.sleep(max(1, STEP - (time.monotonic() - began)))
