# ---------- Stage 1: dependency PHP ----------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# ---------- Stage 2: build asset Vite ----------
FROM node:20-alpine AS assets
WORKDIR /app
COPY . .
COPY --from=vendor /app/vendor ./vendor
ARG VITE_APP_NAME=SIPINJAM
ENV VITE_APP_NAME=${VITE_APP_NAME}
RUN npm ci && npm run build

# ---------- Stage 3: runtime (nginx + php-fpm) ----------
FROM serversideup/php:8.4-fpm-nginx AS production

USER root
RUN install-php-extensions gd
USER www-data

ENV PHP_OPCACHE_ENABLE=1 \
    SSL_MODE=off \
    AUTORUN_ENABLED=true \
    AUTORUN_LARAVEL_STORAGE_LINK=false

COPY --chown=www-data:www-data . /var/www/html
COPY --chown=www-data:www-data --from=vendor /app/vendor /var/www/html/vendor
COPY --chown=www-data:www-data --from=assets /app/public/build /var/www/html/public/build