#!/usr/bin/env python3
"""Copies file access on the shares from the Samba logs into the access log of
the records terminal, so that both ways to a document leave the same trace."""
import glob
import os
import re
import time

LOGS = "/var/log/samba/*.log"
OUT = "/var/log/cairn/access.log"
DATE = "2555-03-20"
OPENED = re.compile(r"^  (.+?) opened file (.+) read=(Yes|No) write=(Yes|No) \(numopen=\d+\)$")


def clean(text, width):
    return "".join(c if c.isprintable() else "?" for c in text)[:width]


def entries(path, start):
    """(position, [(user, action, file), ...]) for what was added since start."""
    found = []
    with open(path, "rb") as f:
        if os.fstat(f.fileno()).st_size < start:
            start = 0  # rotated
        f.seek(start)
        data = f.read(1 << 20)
    data = data[:data.rfind(b"\n") + 1]
    for line in data.decode("utf-8", "replace").split("\n"):
        hit = OPENED.match(line)
        if hit and "Yes" in hit.group(3, 4):
            user = "guest" if hit[1] == "nobody" else hit[1]
            found.append((user, "FILE_WRITE" if hit[4] == "Yes" else "FILE_READ", hit[2]))
    return start + len(data), found


if __name__ == "__main__":
    at = {path: os.path.getsize(path) for path in glob.glob(LOGS)}
    recent = {}
    while True:
        for path in glob.glob(LOGS):
            try:
                at[path], found = entries(path, at.get(path, 0))
            except OSError:
                continue
            source = os.path.basename(path)[:-4]
            for entry in found:
                # Some clients open a file several times to copy it once.
                now = time.monotonic()
                if now - recent.get((source, entry), -9) > 3:
                    user, action, name = entry
                    with open(OUT, "a") as out:
                        out.write(f"{DATE} {time.strftime('%H:%M:%S')}  {clean(user, 20):<20}  {clean(source, 39):<15}  {action:<14}  {clean(name, 120)}\n")
                recent[source, entry] = now
        recent = {key: when for key, when in recent.items() if time.monotonic() - when < 10}
        time.sleep(1)
