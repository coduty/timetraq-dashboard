# syntax=docker/dockerfile:1.6
# =============================================================
# TimeTraq Dashboard — PHP-FPM Image
# =============================================================
# Multi-stage build:
#   1. vendor  : install Composer dependencies (root + application)
#   2. runtime : php:8.0-fpm-alpine + extensions + entrypoint sync
#
# Final image only exposes PHP-FPM on TCP :9000 — Nginx (host or
# internal LB) handles HTTP. Image bundles full source tree at
# /opt/app-source; entrypoint syncs that into /public on every
# container start so the named volume `web-public` stays in sync
# with new image versions on deploy.
# =============================================================

# -------------------------------------------------------------
# Stage 1: Composer dependencies
# -------------------------------------------------------------
FROM composer:2.7 AS vendor

WORKDIR /app

# Install root composer deps (vlucas/phpdotenv, phpoffice/phpspreadsheet,
# dompdf/dompdf, maennchen/zipstream-php).
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --no-interaction \
        --prefer-dist \
        --ignore-platform-reqs

# Install application/ composer deps if any (vlucas/phpdotenv v5 stub).
COPY application/composer.json application/composer.lock ./application/
RUN composer install \
        --working-dir=application \
        --no-dev \
        --no-scripts \
        --no-autoloader \
        --no-interaction \
        --prefer-dist \
        --ignore-platform-reqs

# Bring in the rest of the source so dump-autoload sees all files.
COPY . .

# Generate optimised autoloaders.
RUN composer dump-autoload --no-dev --optimize --classmap-authoritative \
 && composer dump-autoload --working-dir=application --no-dev --optimize --classmap-authoritative \
 && rm -rf .git .github docker deploy

# -------------------------------------------------------------
# Stage 2: Runtime
# -------------------------------------------------------------
FROM php:8.0-fpm-alpine3.16 AS runtime

ENV APP_HOME=/public \
    APP_SOURCE=/opt/app-source \
    PHP_OPCACHE_VALIDATE_TIMESTAMPS=0

# Build deps installed temporarily; runtime libs kept (postgresql-libs etc.).
RUN set -eux; \
    apk add --no-cache \
        bash \
        rsync \
        tini \
        fcgi \
        icu-libs \
        oniguruma \
        libpng \
        libjpeg-turbo \
        freetype \
        libzip \
        postgresql-libs; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        autoconf \
        icu-dev \
        oniguruma-dev \
        libpng-dev \
        libjpeg-turbo-dev \
        freetype-dev \
        libzip-dev \
        postgresql-dev \
        linux-headers; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        gd \
        intl \
        mbstring \
        opcache \
        pdo_pgsql \
        pgsql \
        zip; \
    pecl install redis-5.3.7; \
    docker-php-ext-enable redis; \
    apk del --no-network .build-deps; \
    rm -rf /tmp/* /var/cache/apk/*

# PHP / FPM configuration overlays.
COPY docker/php/php.ini      /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/php/opcache.ini  /usr/local/etc/php/conf.d/zz-opcache.ini
COPY docker/php/www.conf     /usr/local/etc/php-fpm.d/zz-www.conf

# Bake source into the image (pristine baseline).
COPY --from=vendor --chown=www-data:www-data /app ${APP_SOURCE}

# Pre-create the volume mount-point. Compose mounts `web-public` here.
RUN mkdir -p ${APP_HOME} \
 && chown -R www-data:www-data ${APP_HOME}

# Entrypoint syncs ${APP_SOURCE} -> ${APP_HOME} on every container start.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR ${APP_HOME}
EXPOSE 9000

# tini reaps zombie processes properly; php-fpm runs in foreground.
ENTRYPOINT ["/sbin/tini", "--", "/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm", "-F"]
