FROM black-archive-base:latest

ARG LANG=en

RUN apt-get update && apt-get install -y --no-install-recommends \
    socat \
    iptables \
    proxychains4 \
    mariadb-server \
    nodejs \
    npm \
    && rm -rf /var/lib/apt/lists/*

RUN userdel -r backup 2>/dev/null; \
    useradd -m -s /bin/bash backup && echo "backup:bkp_9Vq2-Lr7Tz" | chpasswd

RUN echo "sysadmin:Ldgr-Duty#4471" | chpasswd

COPY app/api/ /opt/relay/api/
COPY sql/init.sql /opt/relay/sql/init.sql
COPY scripts/run-mariadb.sh /opt/relay/scripts/run-mariadb.sh

RUN cp /opt/relay/api/content_${LANG}.js /opt/relay/api/content.js \
    && rm -f /opt/relay/api/content_en.js /opt/relay/api/content_zh.js

RUN chown -R root:root /opt/relay \
    && find /opt/relay -type d -exec chmod 755 {} \; \
    && find /opt/relay -type f -exec chmod 644 {} \; \
    && chmod +x /opt/relay/scripts/run-mariadb.sh \
    && cd /opt/relay/api && npm install --production --no-audit --no-fund

RUN mkdir -p /run/mysqld && chown mysql:mysql /run/mysqld

RUN mkdir -p /etc/ledger
COPY etc-ledger/ /etc/ledger/
COPY etc-ledger-zh/ /etc/ledger-zh/
RUN if [ "${LANG}" = "zh" ]; then cp /etc/ledger-zh/* /etc/ledger/; fi \
    && rm -rf /etc/ledger-zh \
    && chmod 644 /etc/ledger/sync.conf /etc/ledger/audit_note.txt

COPY config/supervisord.conf /etc/supervisor/conf.d/relay.conf
RUN chown root:root /etc/supervisor/conf.d/relay.conf && chmod 644 /etc/supervisor/conf.d/relay.conf

EXPOSE 22

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
