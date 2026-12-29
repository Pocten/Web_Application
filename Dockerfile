# the rolling tag: always the newest PHP 8
FROM php:8-apache
RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev && rm -rf /var/lib/apt/lists/* \
 && docker-php-ext-install pdo_mysql mbstring \
 && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
 && echo 'date.timezone=Europe/Prague' > "$PHP_INI_DIR/conf.d/timezone.ini" \
 && echo 'ErrorDocument 404 /error.php' > /etc/apache2/conf-enabled/errors.conf
COPY *.php /var/www/html/
COPY ajax /var/www/html/ajax
COPY blocks /var/www/html/blocks
COPY css /var/www/html/css
COPY img /var/www/html/img
