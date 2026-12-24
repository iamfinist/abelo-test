# syntax=docker/dockerfile:1

FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-progress \
    --no-scripts \
    --prefer-dist \
    --optimize-autoloader

FROM php:8.5-fpm-alpine
WORKDIR /app

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && mkdir -p /app/var/cache

COPY --from=vendor /app/vendor ./vendor
COPY public ./public
COPY templates ./templates
COPY src ./src
COPY docker/php/blogy.ini "$PHP_INI_DIR/conf.d/blogy.ini"

RUN chown -R www-data:www-data /app/var

EXPOSE 9000
