FROM black-archive-base:latest

ARG LANG=en

RUN apt-get update && apt-get install -y --no-install-recommends \
    samba \
    python3 \
    python3-pip \
    python3-jinja2 \
    && rm -rf /var/lib/apt/lists/*

COPY smb/smb.conf /etc/samba/smb.conf
RUN chown root:root /etc/samba/smb.conf && chmod 644 /etc/samba/smb.conf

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

RUN (echo "microfilm"; echo "microfilm") | smbpasswd -a -s sysadmin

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
RUN chown -R root:root /opt/admin \
    && find /opt/admin -type d -exec chmod 755 {} \; \
    && find /opt/admin -type f -exec chmod 644 {} \; \
    && chown root:www-data /opt/admin \
    && chmod 1775 /opt/admin

COPY root/cairn_disposition_review.txt /root/cairn_disposition_review.txt
COPY root-zh/cairn_disposition_review.txt /root/cairn_disposition_review_zh.txt
RUN if [ "${LANG}" = "zh" ]; then mv /root/cairn_disposition_review_zh.txt /root/cairn_disposition_review.txt; \
    else rm -f /root/cairn_disposition_review_zh.txt; fi \
    && chmod 600 /root/cairn_disposition_review.txt

RUN mkdir -p /var/backups/cairn \
    && chown root:root /var/backups/cairn \
    && chmod 755 /var/backups/cairn \
    && printf '%s\n' \
       '# CAIRN records export (SYS-4431) - sysadmin runs the nightly share snapshot' \
       'sysadmin ALL=(root) NOPASSWD: /usr/bin/tar -czf /var/backups/cairn/records-*.tgz /srv/share/*' \
       > /etc/sudoers.d/cairn-export \
    && chmod 440 /etc/sudoers.d/cairn-export \
    && visudo -cf /etc/sudoers.d/cairn-export

COPY config/supervisord.conf /etc/supervisor/conf.d/archive.conf
RUN chown root:root /etc/supervisor/conf.d/archive.conf && chmod 644 /etc/supervisor/conf.d/archive.conf

EXPOSE 139 445 8080

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
