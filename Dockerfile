FROM php:8.4-apache
RUN apt-get update && apt-get install -y --no-install-recommends libpq-dev libpng-dev libjpeg-dev libwebp-dev && docker-php-ext-configure gd --with-jpeg --with-webp && docker-php-ext-install pdo_pgsql gd && rm -rf /var/lib/apt/lists/*
COPY php/ /opt/site/
RUN for f in /opt/site/*.php; do php -l "$f" || exit 1; done && printf '%s\n' '<?php require "/opt/site/index.php";' > /var/www/html/index.php && printf '%s\n' '<Directory /var/www/html>' 'FallbackResource /index.php' '<FilesMatch "\\.php$">' 'SetHandler application/x-httpd-php' '</FilesMatch>' '</Directory>' > /etc/apache2/conf-available/site-router.conf && a2enconf site-router && apache2ctl configtest && apache2ctl -M | grep -q php_module && sed -i 's/Listen 80/Listen 8000/' /etc/apache2/ports.conf && sed -i 's/\*:80/*:8000/' /etc/apache2/sites-available/000-default.conf
RUN printf '%s\n' 'upload_max_filesize=8M' 'post_max_size=10M' 'display_errors=Off' > /usr/local/etc/php/conf.d/site.ini
EXPOSE 8000
HEALTHCHECK --interval=30s --timeout=5s --start-period=30s CMD php -r 'exit(@file_get_contents("http://127.0.0.1:8000/health/") === false ? 1 : 0);'
