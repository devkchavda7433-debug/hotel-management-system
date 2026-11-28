# Render-ready production Dockerfile for the Hotel Management System (Laravel)

FROM php:8.2-fpm

# System dependencies + Node.js (needed for Vite asset builds)
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev \
    libpq-dev libzip-dev libicu-dev gnupg ca-certificates \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd zip intl \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Install PHP dependencies first (better Docker layer caching)
COPY composer.json composer.lock ./
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --optimize-autoloader --no-dev --no-interaction --no-plugins --no-scripts --ignore-platform-req=php

# Install Node dependencies (package files only, for layer caching)
COPY package.json package-lock.json* ./
RUN npm install --ignore-scripts

# Copy application code (excluding vendor/node_modules/.env via .dockerignore)
COPY . /var/www

# Regenerate autoloader with the full application code present
RUN composer dump-autoload --optimize --no-dev --no-interaction --ignore-platform-req=php

# Build frontend assets (vite -> public/build), now that resources/ is present
RUN npm run build

# Provide a base .env (Render dashboard env vars override these at runtime)
RUN cp .env.example .env

EXPOSE 8000

# Startup: migrate, cache config/routes/views from Render's injected env, then serve
CMD sh -c "php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && php artisan serve --host=0.0.0.0 --port=\${PORT:-8000}"
