FROM black-archive-base:latest

# Selects which language content pack gets built into this image. The app
# code never branches on language at runtime - each language is a separate
# built image (see docker-compose.zh.yml), picked at build time here.
ARG LANG=en

RUN apt-get update && apt-get install -y --no-install-recommends \
    socat \
    iptables \
    proxychains4 \
    mariadb-server \
    nodejs \
    npm \
    procps \
    && rm -rf /var/lib/apt/lists/*

# This node is dual-homed (DMZ + Internal) - LEDGER gateway + case API + DB
# socat installed for pivoting exercises

# Gateway maintenance account, specific to this host's own story (its
# credentials live in the service_accounts table, a discovery path
# independent of the notes-based sysadmin one) - not something every
# host needs, so it's created here rather than in the base image. Ubuntu
# ships a system "backup" account with no shell/home; remove it first so
# our login-capable version can take the name.
RUN userdel -r backup 2>/dev/null; \
    useradd -m -s /bin/bash backup && echo "backup:bkp_9Vq2-Lr7Tz" | chpasswd

# This host's own duty login. Different from the webmail password on
# frontier and from the SMB password on archive - the only place it is
# written down is the SYS-4419 mail in frontier's webmail inbox.
RUN echo "sysadmin:Ldgr-Duty#4471" | chpasswd

COPY app/api/ /opt/relay/api/
COPY sql/ /opt/relay/sql/
COPY scripts/ /opt/relay/scripts/

# Select the content pack for this build's LANG and drop the other one -
# server.js just requires ./content.js, it has no idea which language it is.
RUN cp /opt/relay/api/content_${LANG}.js /opt/relay/api/content.js \
    && rm -f /opt/relay/api/content_en.js /opt/relay/api/content_zh.js \
    && mv /opt/relay/sql/init_${LANG}.sql /opt/relay/sql/init.sql \
    && rm -f /opt/relay/sql/init_*.sql

# COPY preserves whatever mode these had in the build context (depends on
# the build host's umask) - lock down to sane defaults before re-marking
# the one script that actually needs +x.
RUN chown -R root:root /opt/relay \
    && find /opt/relay -type d -exec chmod 755 {} \; \
    && find /opt/relay -type f -exec chmod 644 {} \; \
    && chmod +x /opt/relay/scripts/run-mariadb.sh \
    && cd /opt/relay/api && npm install --production --no-audit --no-fund

# The account of the sync job. Only it can read the job's settings and the
# script that uses them; the way to the login is the running check itself.
RUN useradd -r -M -s /usr/sbin/nologin ledger-sync \
    && chown root:ledger-sync /opt/relay/scripts/check-share.sh \
    && chmod 750 /opt/relay/scripts/check-share.sh \
    && install -d -o ledger-sync -g ledger-sync -m 755 /run/ledger

RUN mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld

# ledger-cairn-sync service config (backs the account referenced in the
# API's system record and by the sync service itself, not a bare DB dump)
RUN mkdir -p /etc/ledger
COPY etc-ledger/ /etc/ledger/
COPY etc-ledger-zh/ /etc/ledger-zh/
RUN if [ "${LANG}" = "zh" ]; then cp /etc/ledger-zh/* /etc/ledger/; fi \
    && rm -rf /etc/ledger-zh \
    && chmod 644 /etc/ledger/audit_note.txt \
    && chown root:ledger-sync /etc/ledger/sync.conf \
    && chmod 640 /etc/ledger/sync.conf

# What the duty login sees first: a line at sign-in that points to the log.
COPY home/ /opt/home-en/
COPY home-zh/ /opt/home-zh/
RUN rm -f /etc/update-motd.d/* /etc/legal \
    && install -m 644 /opt/home-${LANG}/motd /etc/motd \
    && install -o sysadmin -g sysadmin -m 644 /opt/home-${LANG}/duty_log.txt /home/sysadmin/duty_log.txt \
    && rm -rf /opt/home-en /opt/home-zh

COPY config/supervisord.conf /etc/supervisor/conf.d/relay.conf
RUN chown root:root /etc/supervisor/conf.d/relay.conf && chmod 644 /etc/supervisor/conf.d/relay.conf

EXPOSE 22

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
