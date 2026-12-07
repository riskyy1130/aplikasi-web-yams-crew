# ---------- Stage 1: dependency PHP ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# ---------- Stage 2: build asset Vite ----------
FROM node:22-bookworm-slim AS assets
WORKDIR /app
COPY package.json package-lock.json .npmrc ./
RUN npm ci --no-audit --no-fund
COPY vite.config.js ./
COPY resources ./resources
COPY public ./public
COPY --from=vendor /app/vendor/laravel/framework/src/Illuminate/Pagination/resources/views ./vendor/laravel/framework/src/Illuminate/Pagination/resources/views
RUN mkdir -p storage/framework/views
ARG VITE_APP_NAME=SIPINJAM
ENV VITE_APP_NAME=${VITE_APP_NAME}
RUN npm run build

# ---------- Stage 3: runtime (nginx + php-fpm) ----------
FROM serversideup/php:8.4-fpm-nginx AS production

USER root
RUN install-php-extensions gd pdo_pgsql

COPY docker/render-entrypoint.sh /usr/local/bin/render-entrypoint.sh
COPY docker/startup-check.php /usr/local/bin/startup-check.php
RUN sed -i 's/\r$//' /usr/local/bin/render-entrypoint.sh /usr/local/bin/startup-check.php \
    && chmod +x /usr/local/bin/render-entrypoint.sh

COPY --chown=www-data:www-data . /var/www/html
COPY --chown=www-data:www-data --from=vendor /app/vendor /var/www/html/vendor
COPY --chown=www-data:www-data --from=assets /app/public/build /var/www/html/public/build

RUN mkdir -p \
        /var/www/html/storage/app/public \
        /var/www/html/storage/app/private \
        /var/www/html/storage/framework/cache/data \
        /var/www/html/storage/framework/sessions \
        /var/www/html/storage/framework/views \
        /var/www/html/storage/logs \
        /var/www/html/bootstrap/cache \
    && chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

USER www-data

RUN php artisan package:discover --ansi

# Disable serversideup's blocking AUTORUN loop (which hides PDO errors and stalls
# Nginx startup for 90s causing Render "No open ports detected"). Startup tasks
# are handled cleanly and non-blockingly by /usr/local/bin/render-entrypoint.sh.
ENV PHP_OPCACHE_ENABLE=1 \
    SSL_MODE=off \
    LOG_CHANNEL=stderr \
    AUTORUN_ENABLED=false

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/render-entrypoint.sh"]
CMD ["/init"]
