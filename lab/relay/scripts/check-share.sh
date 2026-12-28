#!/bin/sh
# Asks CAIRN how its file share is doing and leaves the answer where the API
# picks it up for /api/health. Uses the sync job's login.
#
# The status page it asks for went away with an old release of the terminal, so
# every round is retried for about 20 seconds and then ends in "degraded".
# While it waits, the login is in the process list for anyone on this host.
CONF=/etc/ledger/sync.conf
OUT=/run/ledger/share-status

setting() { sed -n "s/^$1 = //p" "$CONF"; }

while :; do
    if curl -fs -o /dev/null -m 5 --retry 4 --retry-delay 5 --retry-all-errors \
        -G -d "username=$(setting sync_user)" -d "password=$(setting sync_pass)" \
        "http://$(setting sync_target_host):$(setting sync_target_port)/shares/status"
    then state=ok; else state=degraded; fi
    printf '%s %s\n' "$state" "$(date +%H:%M:%S)" > "$OUT"
    sleep 160
done
