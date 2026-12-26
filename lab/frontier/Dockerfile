FROM black-archive-base:latest

ARG LANG=en

RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    php-fpm \
    php-mysql \
    php-xml \
    php-curl \
    python3-jinja2 \
    && rm -rf /var/lib/apt/lists/*

RUN PHP_INI_DIR=$(ls -d /etc/php/*/fpm | head -n1) \
    && sed -i 's|^listen = .*|listen = /run/php/php-fpm.sock|' "$PHP_INI_DIR/pool.d/www.conf" \
    && sed -i 's|^;clear_env = no|clear_env = no|' "$PHP_INI_DIR/pool.d/www.conf" \
    && sed -i 's|^;security.limit_extensions = .*|security.limit_extensions = .php .phtml .phar|' "$PHP_INI_DIR/pool.d/www.conf"

COPY app/portal/ /var/www/html/portal/
COPY app/views/ /opt/roster/views/
COPY app/data/ /opt/roster/data/
COPY app/webmail/ /opt/webmail/
COPY config/nginx.conf /etc/nginx/sites-available/default

COPY private/ /var/backups/roster/
COPY private-zh/ /var/backups/roster-zh/

RUN cp /var/www/html/portal/content_${LANG}.php /var/www/html/portal/content.php \
    && rm -f /var/www/html/portal/content_en.php /var/www/html/portal/content_zh.php \
    && cp /opt/webmail/content_${LANG}.py /opt/webmail/content.py \
    && rm -f /opt/webmail/content_en.py /opt/webmail/content_zh.py \
    && if [ -d "/var/www/html/portal/notes-${LANG}" ]; then \
         rm -rf /var/www/html/portal/notes && mv /var/www/html/portal/notes-${LANG} /var/www/html/portal/notes; \
       fi \
    && rm -rf /var/www/html/portal/notes-en /var/www/html/portal/notes-zh \
    && if [ -d "/var/backups/roster-${LANG}" ]; then \
         rm -rf /var/backups/roster && mv /var/backups/roster-${LANG} /var/backups/roster; \
       fi \
    && rm -rf /var/backups/roster-en /var/backups/roster-zh

RUN chown -R root:root /var/www/html/portal /opt/roster /opt/webmail /var/backups/roster /etc/nginx/sites-available/default \
    && find /var/www/html/portal /opt/roster /opt/webmail /var/backups/roster -type d -exec chmod 755 {} \; \
    && find /var/www/html/portal /opt/roster /opt/webmail /var/backups/roster -type f -exec chmod 644 {} \; \
    && chmod 644 /etc/nginx/sites-available/default

RUN chmod -R 777 /var/www/html/portal/uploads

ENV WEBMAIL_PORT=8025

COPY config/supervisord.conf /etc/supervisor/conf.d/frontier.conf
RUN chown root:root /etc/supervisor/conf.d/frontier.conf && chmod 644 /etc/supervisor/conf.d/frontier.conf

EXPOSE 80 8025

CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/supervisord.conf"]
