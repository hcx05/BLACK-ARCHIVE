FROM black-archive-base:latest

# Selects which language content pack gets built into this image. The app
# code never branches on language at runtime - each language is a separate
# built image (see docker-compose.zh.yml), picked at build time here.
ARG LANG=en

RUN apt-get update && apt-get install -y --no-install-recommends \
    samba \
    python3 \
    python3-pip \
    python3-jinja2 \
    && rm -rf /var/lib/apt/lists/*

COPY smb/smb.conf /etc/samba/smb.conf
RUN chown root:root /etc/samba/smb.conf && chmod 644 /etc/samba/smb.conf

# Restricted disposition-hold shares
RUN mkdir -p /srv/share/public /srv/share/confidential /srv/share/backups \
    && chmod 777 /srv/share/public \
    && chmod 755 /srv/share/confidential \
    && chmod 777 /srv/share/backups
COPY shares/public/ /srv/share/public/
COPY shares/confidential/ /srv/share/confidential/
COPY shares/backups/ /srv/share/backups/
COPY shares-zh/public/ /srv/share-zh/public/
COPY shares-zh/confidential/ /srv/share-zh/confidential/
COPY shares-zh/backups/ /srv/share-zh/backups/
RUN if [ "${LANG}" = "zh" ]; then \
      cp /srv/share-zh/public/* /srv/share/public/ 2>/dev/null || true; \
      cp /srv/share-zh/confidential/* /srv/share/confidential/ 2>/dev/null || true; \
      cp /srv/share-zh/backups/* /srv/share/backups/ 2>/dev/null || true; \
    fi \
    && rm -rf /srv/share-zh \
    && chmod 644 /srv/share/confidential/* /srv/share/backups/*

# Samba password for the sysadmin (base) account. Per-host since SYS-4419:
# not the webmail one, not the gateway one. The only copy outside this
# host is the NT hash in relay's service_accounts table (crack it, or pass
# the hash - NTLM auth is still on for the legacy SMBv1 clients).
RUN (echo "microfilm"; echo "microfilm") | smbpasswd -a -s sysadmin

# This node was hardened past the base image's password-auth default:
# shell access requires the backup/restore key, not any password. The SMB
# password above does not work for SSH either. The key on the confidential
# share is encrypted; its passphrase is only in the sealed record 106.
RUN sed -i 's/^PasswordAuthentication.*/PasswordAuthentication no/' /etc/ssh/sshd_config \
    && mkdir -p /home/sysadmin/.ssh \
    && chmod 700 /home/sysadmin/.ssh
COPY ssh/authorized_keys /home/sysadmin/.ssh/authorized_keys
RUN chmod 600 /home/sysadmin/.ssh/authorized_keys \
    && chown -R sysadmin:sysadmin /home/sysadmin/.ssh

COPY app/admin/admin_panel.py /opt/admin/app.py
COPY app/admin/content_en.py app/admin/content_zh.py /opt/admin/
COPY app/admin/assets/ /opt/admin/assets/
COPY app/admin/templates/ /opt/admin/templates/
RUN cp /opt/admin/content_${LANG}.py /opt/admin/content.py \
    && rm -f /opt/admin/content_en.py /opt/admin/content_zh.py
# app.py/content.py/assets stay root-owned and read-only; the directory
# itself is group-writable (sticky bit set) only so the app - running as
# www-data, see supervisord.conf - can create its own admin.db at first
# startup without being able to delete or replace the protected files above.
RUN chown -R root:root /opt/admin \
    && find /opt/admin -type d -exec chmod 755 {} \; \
    && find /opt/admin -type f -exec chmod 644 {} \; \
    && chown root:www-data /opt/admin \
    && chmod 1775 /opt/admin

# Access log of the terminal and the shares. The terminal appends to it, the
# share audit (root) does too; sysadmin can read it.
COPY audit/smb_audit.py /opt/audit/smb_audit.py
RUN chown -R root:root /opt/audit && chmod 700 /opt/audit \
    && install -d -m 755 /var/log/cairn \
    && install -o www-data -g sysadmin -m 640 /dev/null /var/log/cairn/access.log

# Final root-gated disposition summary
COPY root/cairn_disposition_review.txt /root/cairn_disposition_review.txt
COPY root-zh/cairn_disposition_review.txt /root/cairn_disposition_review_zh.txt
RUN if [ "${LANG}" = "zh" ]; then mv /root/cairn_disposition_review_zh.txt /root/cairn_disposition_review.txt; \
    else rm -f /root/cairn_disposition_review_zh.txt; fi \
    && chmod 600 /root/cairn_disposition_review.txt

# Local privesc: a sudo rule for the records export that was meant to be
# narrow. The operator who wrote it pinned the binary, the flags and the
# paths, but used sudoers globs for the archive name and the source - and a
# sudoers "*" in the argument list matches anything, spaces included. So
# extra tar options (e.g. --checkpoint-action, see GTFOBins "tar") ride
# along after /srv/share/... and run as root. No cron, no writable
# directory on root's PATH - the old /opt/staging + healthcheck.sh cron
# path was removed.
RUN mkdir -p /var/backups/cairn \
    && chown root:root /var/backups/cairn \
    && chmod 755 /var/backups/cairn \
    && printf '%s\n' \
       '# CAIRN records export (SYS-4431) - sysadmin runs the nightly share snapshot' \
       'sysadmin ALL=(root) NOPASSWD: /usr/bin/tar -czf /var/backups/cairn/records-*.tgz /srv/share/*' \
       > /etc/sudoers.d/cairn-export \
    && chmod 440 /etc/sudoers.d/cairn-export \
    && visudo -cf /etc/sudoers.d/cairn-export

# What the restore login sees first, and the nightly monitor copy that
# record 106 mentions.
COPY home/ /opt/home-en/
COPY home-zh/ /opt/home-zh/
COPY monitor/ /opt/monitor-en/
COPY monitor-zh/ /opt/monitor-zh/
RUN rm -f /etc/update-motd.d/* /etc/legal \
    && install -m 644 /opt/home-${LANG}/motd /etc/motd \
    && install -o sysadmin -g sysadmin -m 644 /opt/home-${LANG}/vault_notes.txt /home/sysadmin/vault_notes.txt \
    && install -d -m 755 /var/backups/cairn/07-B \
    && install -m 644 /opt/monitor-${LANG}/07-B_monitor.log /var/backups/cairn/07-B/ \
    && rm -rf /opt/home-en /opt/home-zh /opt/monitor-en /opt/monitor-zh

COPY config/supervisord.conf /etc/supervisor/conf.d/archive.conf
RUN chown root:root /etc/supervisor/conf.d/archive.conf && chmod 644 /etc/supervisor/conf.d/archive.conf

EXPOSE 139 445 8080

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
