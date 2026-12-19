FROM php:8.3.37-cli-bookworm

RUN apt-get update \
    && apt-get upgrade -y \
    && apt-get install -y --no-install-recommends \
    git unzip libzip-dev libonig-dev libicu-dev \
    && docker-php-ext-install pdo_mysql mbstring zip intl \
    && rm -rf /var/lib/apt/lists/*

# Composer dengan versi terkunci
COPY --from=composer:2.11.4 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin dependency manifest
COPY composer.json composer.lock ./

# Mengurangi download paralel untuk mengatasi timeout
ENV COMPOSER_MAX_PARALLEL_HTTP=2

# Install dependencies dengan cache
RUN --mount=type=cache,target=/tmp/composer-cache \
    COMPOSER_CACHE_DIR=/tmp/composer-cache \
    composer install \
    --no-dev \
    --no-interaction \
    --prefer-dist \
    --no-scripts \
    --optimize-autoloader

# Salin source code dengan ownership non-root
COPY --chown=www-data:www-data . .

# Persiapkan direktori Laravel
RUN composer dump-autoload --optimize \
    && mkdir -p \
        storage/framework/cache \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Jalankan aplikasi sebagai non-root
USER www-data

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]