FROM php:8.3-apache
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker-entrypoint.sh /usr/local/bin/eventora-entrypoint
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpq-dev unzip \
    && docker-php-ext-install pdo_pgsql \
    && a2enmod headers \
    && printf "expose_php=Off\nsession.use_strict_mode=1\n" > /usr/local/etc/php/conf.d/eventora.ini \
    && chmod +x /usr/local/bin/eventora-entrypoint \
    && rm -rf /var/lib/apt/lists/*
COPY apache-vhost.conf /etc/apache2/sites-available/000-default.conf
WORKDIR /var/www/html
COPY . .
RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader
CMD ["eventora-entrypoint"]
