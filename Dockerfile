# Stage 1: Build aset frontend (Vite)
FROM node:22-alpine AS assets
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

# Stage 2: Runtime FrankenPHP + Laravel
FROM dunglas/frankenphp:1-php8.4

# Pasang ekstensi PHP untuk Laravel & PostgreSQL Supabase
RUN install-php-extensions \
    pdo_pgsql \
    pgsql \
    intl \
    zip \
    bcmath \
    gd \
    opcache

# Pakai konfigurasi produksi & longgarkan batas unggah gambar
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf "variables_order=EGPCS\nupload_max_filesize=10M\npost_max_size=12M\nmemory_limit=256M\n" > "$PHP_INI_DIR/conf.d/custom.ini"

# Pasang Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Instal dependensi PHP produksi
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-autoloader

# Salin kode aplikasi & hasil build Vite
COPY . .
COPY --from=assets /app/public/build ./public/build

# Buat autoload optimal & daftarkan package Laravel (tanpa config:cache saat build time)
RUN composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi

# Pastikan folder writable tersedia & memiliki izin yang sesuai
RUN mkdir -p storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Salin Caddyfile & jalankan FrankenPHP
COPY Caddyfile /etc/frankenphp/Caddyfile

ENV PORT=8080
EXPOSE 8080

CMD ["frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]