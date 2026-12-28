FROM black-archive-base:latest

# Selects which language content pack gets built into this image. The app
# code never branches on language at runtime - each language is a separate
# built image (see docker-compose.zh.yml), picked at build time here.
ARG LANG=en

RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    php-fpm \
    php-mysql \
    php-sqlite3 \
    php-xml \
    php-curl \
    python3-jinja2 \
    && rm -rf /var/lib/apt/lists/*

# Normalize the fpm socket path across PHP versions so nginx.conf doesn't
# need to hardcode a version-specific socket name. Also disable clear_env -
# php-fpm strips the container's environment from workers by default, which
# would silently break getenv('WEBMAIL_PORT') (used by the portal's own
# webmail quicklink) and any future env-based config. limit_extensions is
# widened to match the legacy handler list in nginx.conf (.php/.phtml/.phar),
# otherwise fpm would refuse the non-.php ones even though nginx routes them.
RUN PHP_INI_DIR=$(ls -d /etc/php/*/fpm | head -n1) \
    && sed -i 's|^listen = .*|listen = /run/php/php-fpm.sock|' "$PHP_INI_DIR/pool.d/www.conf" \
    && sed -i 's|^;clear_env = no|clear_env = no|' "$PHP_INI_DIR/pool.d/www.conf" \
    && sed -i 's|^;security.limit_extensions = .*|security.limit_extensions = .php .phtml .phar|' "$PHP_INI_DIR/pool.d/www.conf"

# ROSTER terminal (public portal) + webmail
# Page templates sit outside the web root: nginx would run any .php under it.
COPY app/portal/ /var/www/html/portal/
COPY app/views/ /opt/roster/views/
COPY app/data/ /opt/roster/data/
COPY app/webmail/ /opt/webmail/
COPY monitor/ /opt/status/
COPY config/nginx.conf /etc/nginx/sites-available/default

# A stray personal note, left on a backups mount that was never web-served
# and isn't reachable through the notes/ page's basename()-restricted
# lookup either - only readable once a foothold gives real file access,
# not through anything exposed over HTTP.
COPY private/ /var/backups/roster/
COPY private-zh/ /var/backups/roster-zh/

# Select the content pack for this build's LANG and drop the other one -
# index.php just requires content.php, it has no idea which language it is.
RUN cp /var/www/html/portal/content_${LANG}.php /var/www/html/portal/content.php \
    && rm -f /var/www/html/portal/content_en.php /var/www/html/portal/content_zh.php \
    && cp /opt/webmail/content_${LANG}.py /opt/webmail/content.py \
    && rm -rf /opt/webmail/content_en.py /opt/webmail/content_zh.py /opt/webmail/__pycache__ \
    && if [ -d "/var/www/html/portal/notes-${LANG}" ]; then \
         rm -rf /var/www/html/portal/notes && mv /var/www/html/portal/notes-${LANG} /var/www/html/portal/notes; \
       fi \
    && rm -rf /var/www/html/portal/notes-en /var/www/html/portal/notes-zh \
    && find /var/www/html/portal/assets/letters -name '*.webp' ! -name "${LANG}-*" -delete \
    && if [ -d "/var/backups/roster-${LANG}" ]; then \
         rm -rf /var/backups/roster && mv /var/backups/roster-${LANG} /var/backups/roster; \
       fi \
    && rm -rf /var/backups/roster-en /var/backups/roster-zh

# COPY preserves whatever mode these files had in the build context, which
# depends on the umask of whoever ran the build - not something to rely on
# for security. Lock everything down to sane defaults regardless, then
# re-loosen only the specific paths that are supposed to be loose below.
RUN chown -R root:root /var/www/html/portal /opt/roster /opt/webmail /var/backups/roster /etc/nginx/sites-available/default \
    && find /var/www/html/portal /opt/roster /opt/webmail /var/backups/roster -type d -exec chmod 755 {} \; \
    && find /var/www/html/portal /opt/roster /opt/webmail /var/backups/roster -type f -exec chmod 644 {} \; \
    && chmod 644 /etc/nginx/sites-available/default

# Intentional misconfiguration (carried over from legacy ROSTER deployment):
# uploads/ has to stay writable by www-data for the intake form to work at
# all, and the only extension check on top of that is a denylist (see
# index.php) that misses .phar - which the legacy nginx/fpm handler list
# still executes. That gap is the one deliberate foothold this host has. No local-root privesc lives
# here: root on this box wouldn't unlock anything past what the foothold
# already gives, so there isn't one to find.
RUN chmod -R 777 /var/www/html/portal/uploads

# What the services on this host keep: tickets (ROSTER), mail (webmail and the
# mail gateway) and the measured service states. None of it is in the web root
# and none of it survives a new container - ./lab.sh reset starts clean.
# statusd.py knows the address of LEDGER, so only its own account can read it;
# the result it writes for the portal has no addresses in it.
# The mail archive (content.py) and the attachments are for the webmail account
# only: the web server's account can read the login code, but not the mail.
RUN useradd -r -M -s /usr/sbin/nologin monitor \
    && useradd -r -M -s /usr/sbin/nologin webmail \
    && install -d -o www-data -g www-data -m 750 /var/lib/roster \
    && install -d -o webmail -g webmail -m 750 /var/lib/webmail \
    && chown -R root:webmail /opt/webmail/content.py /opt/webmail/files \
    && chmod 640 /opt/webmail/content.py /opt/webmail/files/* && chmod 750 /opt/webmail/files \
    && install -d -o monitor -g monitor -m 755 /var/lib/status \
    && chown -R root:monitor /opt/status && chmod 750 /opt/status && chmod 640 /opt/status/statusd.py


# Host-published webmail port, so the portal's own "Webmail" quicklink
# points somewhere that actually resolves - the container only knows its
# own internal port (8025), not which host port a given compose file
# publishes it as. Override per-deployment in docker-compose*.yml.
ENV WEBMAIL_PORT=8025

COPY config/supervisord.conf /etc/supervisor/conf.d/frontier.conf
RUN chown root:root /etc/supervisor/conf.d/frontier.conf && chmod 644 /etc/supervisor/conf.d/frontier.conf

EXPOSE 80 8025

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
