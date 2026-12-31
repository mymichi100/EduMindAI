# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# Tahap 1: build aset frontend (Vite + Tailwind) memakai Node.js.
# Hasil akhirnya hanya folder public/build yang disalin ke image runtime.
# ---------------------------------------------------------------------------
FROM node:22-bookworm-slim AS assets

WORKDIR /app

# Salin konfigurasi npm dan seluruh source yang dibutuhkan Vite/Tailwind.
COPY package.json package-lock.json .npmrc ./
COPY . .

# Tailwind memindai view pagination Laravel dan view terkompilasi; direktori
# ini tidak ikut tersalin dari .dockerignore, jadi pastikan ada (kosong pun cukup).
RUN mkdir -p vendor/laravel/framework/src/Illuminate/Pagination/resources/views storage/framework/views

RUN npm ci --ignore-scripts \
    && npm run build

# ---------------------------------------------------------------------------
# Tahap 2: runtime produksi Nginx + PHP-FPM (PHP 8.4).
# ---------------------------------------------------------------------------
FROM php:8.4-fpm-bookworm AS runtime

ENV APP_ENV=production \
    COMPOSER_ALLOW_SUPERUSER=1 \
    PORT=8080

# Ekstensi PHP untuk Laravel, PostgreSQL, PDF, gambar, dan antrean.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        nginx \
        libpq-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libwebp-dev \
        libfreetype6-dev \
        libzip-dev \
        libicu-dev \
        libonig-dev \
        libxml2-dev \
        libcurl4-openssl-dev \
        libssl-dev \
        unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        pgsql \
        pdo_mysql \
        gd \
        zip \
        mbstring \
        curl \
        dom \
        xml \
        xmlwriter \
        simplexml \
        bcmath \
        intl \
        opcache \
        pcntl \
    && rm -rf /var/lib/apt/lists/*

# Composer resmi.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Cache layer dependency PHP sebelum menyalin seluruh kode.
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-interaction \
        --no-progress \
        --prefer-dist \
        --no-scripts \
        --no-autoloader

# Salin kode aplikasi (mengikuti aturan .dockerignore).
COPY . .

# Salin hasil build Vite dari tahap aset.
COPY --from=assets /app/public/build ./public/build

# Autoloader produksi + manifest paket Laravel.
RUN mkdir -p bootstrap/cache storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && composer dump-autoload --no-dev --optimize \
    && php artisan package:discover --ansi

# Konfigurasi PHP, PHP-FPM, Nginx, dan entrypoint.
RUN rm -f /usr/local/etc/php-fpm.d/www.conf /usr/local/etc/php-fpm.d/zz-docker.conf
COPY docker/php/zz-app.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/php-fpm/pool.conf /usr/local/etc/php-fpm.d/zz-app.conf
COPY docker/nginx/default.conf.template /etc/nginx/templates/default.conf.template
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh \
    && rm -f /etc/nginx/sites-enabled/default \
    && ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log

EXPOSE 8080

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
