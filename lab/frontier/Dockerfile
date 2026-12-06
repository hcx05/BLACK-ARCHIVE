FROM composer:2 AS composer

FROM black-archive-base:latest

# Selects which language content pack gets built into this image. The app
# code never branches on language at runtime - each language is a separate
# built image (see docker-compose.zh.yml), picked at build time here.
ARG LANG=en

# ROSTER v3 runs on Symfony 6.4 LTS, which supports the PHP 8.1 that ships
# with this Ubuntu LTS - no third-party PHP repository needed. Webmail is a
# Flask app served by gunicorn from its own virtualenv.
RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates \
    nginx \
    php8.1-fpm \
    php8.1-cli \
    php8.1-mbstring \
    php8.1-xml \
    php8.1-intl \
    php8.1-curl \
    php8.1-mysql \
    unzip \
    python3-venv \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer /usr/bin/composer /usr/local/bin/composer

# Normalize the fpm socket path so nginx.conf doesn't hardcode a
# version-specific socket name. Also disable clear_env - php-fpm strips the
# container's environment from workers by default, which would silently
# break the WEBMAIL_PORT lookup behind the dashboard's webmail quicklink.
RUN PHP_INI_DIR=$(ls -d /etc/php/*/fpm | head -n1) \
    && sed -i 's|^listen = .*|listen = /run/php/php-fpm.sock|' "$PHP_INI_DIR/pool.d/www.conf" \
    && sed -i 's|^;clear_env = no|clear_env = no|' "$PHP_INI_DIR/pool.d/www.conf" \
    && sed -i 's|^expose_php = .*|expose_php = Off|' "$PHP_INI_DIR/php.ini"

# --- ROSTER terminal (Symfony) -------------------------------------------
COPY app/roster/ /var/www/roster/
WORKDIR /var/www/roster

# Select this build's content pack and support-ticket set, drop the rest.
RUN cp content/${LANG}.php config/roster_content.php \
    && if [ -d "notes-${LANG}" ]; then mv "notes-${LANG}" public/notes; else mv notes public/notes; fi \
    && rm -rf content notes notes-zh

# Production install: no dev dependencies, real per-image APP_SECRET,
# compiled env and a warmed cache so nothing is generated on first request.
RUN printf 'APP_ENV=prod\nAPP_DEBUG=0\nAPP_SECRET=%s\n' "$(python3 -c 'import secrets; print(secrets.token_hex(16))')" > .env.local \
    && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --classmap-authoritative --no-interaction --no-progress \
    && COMPOSER_ALLOW_SUPERUSER=1 composer dump-env prod \
    && rm -f .env.local \
    && php bin/console cache:warmup

# --- Webmail (Flask + gunicorn) ------------------------------------------
COPY app/webmail/ /opt/webmail/
RUN cp /opt/webmail/content_${LANG}.py /opt/webmail/content.py \
    && rm -f /opt/webmail/content_en.py /opt/webmail/content_zh.py \
    && cp /var/www/roster/public/assets/ocpa_seal.png /opt/webmail/static/favicon.png \
    && python3 -m venv /opt/webmail/.venv \
    && /opt/webmail/.venv/bin/pip install --no-cache-dir --disable-pip-version-check -r /opt/webmail/requirements.txt

# A stray personal note, left on a backups mount that was never web-served
# and isn't reachable through the tickets page's basename()-restricted
# lookup either - only readable once a foothold gives real file access,
# not through anything exposed over HTTP.
COPY private/ /var/backups/roster/
COPY private-zh/ /var/backups/roster-zh/
RUN if [ -d "/var/backups/roster-${LANG}" ]; then \
         rm -rf /var/backups/roster && mv /var/backups/roster-${LANG} /var/backups/roster; \
       fi \
    && rm -rf /var/backups/roster-en /var/backups/roster-zh

COPY config/nginx.conf /etc/nginx/sites-available/default

# COPY preserves whatever mode these files had in the build context, which
# depends on the umask of whoever ran the build - not something to rely on
# for security. Lock everything down to sane defaults regardless, then
# re-loosen only the specific paths that are supposed to be loose below.
RUN chown -R root:root /var/www/roster /opt/webmail /var/backups/roster /etc/nginx/sites-available/default \
    && find /var/www/roster /opt/webmail /var/backups/roster -path /opt/webmail/.venv -prune -o -type d -exec chmod 755 {} \; \
    && find /var/www/roster /opt/webmail /var/backups/roster -path /opt/webmail/.venv -prune -o -path /var/www/roster/vendor -prune -o -type f -exec chmod 644 {} \; \
    && chmod 755 /var/www/roster/bin/console \
    && chmod 644 /etc/nginx/sites-available/default \
    && chown -R www-data:www-data /var/www/roster/var

# Intentional misconfiguration (carried over from legacy ROSTER deployment):
# uploads/ has to stay writable by www-data for the intake endpoint to work
# at all, there's no extension allowlist/rename on top of that, and the
# nginx config still hands any *.php under the docroot to php-fpm (see
# config/nginx.conf) - that's the one deliberate foothold this host has.
# No local-root privesc lives here: root on this box wouldn't unlock
# anything past what the foothold already gives, so there isn't one to find.
RUN chmod -R 777 /var/www/roster/public/uploads

# Host-published webmail port, so the dashboard's "Webmail" quicklink
# points somewhere that actually resolves - the container only knows its
# own internal port (8025), not which host port a given compose file
# publishes it as. Override per-deployment in docker-compose*.yml.
ENV WEBMAIL_PORT=8025

COPY config/supervisord.conf /etc/supervisor/conf.d/frontier.conf
RUN chown root:root /etc/supervisor/conf.d/frontier.conf && chmod 644 /etc/supervisor/conf.d/frontier.conf

WORKDIR /
EXPOSE 80 8025

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
