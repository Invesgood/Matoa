# syntax=docker/dockerfile:1

# Nexa production image: PHP 8.5 + Apache serving public/, with CSS/JS built in.
# Secrets are NOT baked in: .env is excluded (.dockerignore) and given at run time (env_file).

# 1) PHP dependencies (without dev packages).
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs

# 2) CSS/JS and fonts (Vite). Tailwind also scans vendor views, so vendor is copied in.
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
COPY --from=vendor /app/vendor ./vendor
RUN npm run build

# 3) The application.
FROM php:8.5-apache AS app

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

# OPcache is built into PHP 8.5; only the MySQL driver needs installing.
RUN docker-php-ext-install pdo_mysql \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && a2enmod rewrite headers

# "zz-" so it loads after Debian's security.conf and its ServerTokens setting wins.
COPY docker/apache.conf /etc/apache2/conf-enabled/zz-nexa.conf
COPY docker/php.ini "$PHP_INI_DIR/conf.d/nexa.ini"
COPY docker/entrypoint.sh /usr/local/bin/nexa-entrypoint
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --no-dev --optimize --classmap-authoritative --no-interaction \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod +x /usr/local/bin/nexa-entrypoint

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=20s --retries=3 \
    CMD php -r "exit(@file_get_contents('http://127.0.0.1/up') === false ? 1 : 0);"

ENTRYPOINT ["nexa-entrypoint"]
CMD ["apache2-foreground"]
