# STAGE 1: Composer dependencies
# Use an official PHP image that matches the final stage for consistency.
# This prevents potential issues with platform requirements.
FROM php:8.3-fpm-alpine AS vendor


# Install composer
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

# Install build dependencies required for composer
RUN apk add --no-cache \
    unzip \
    libzip-dev \
    postgresql-dev # Needed if any of your composer packages depend on it

WORKDIR /app

# Copy only dependency manifests to leverage Docker cache
COPY composer.json composer.lock ./

# Install dependencies without running scripts or generating the autoloader.
# This allows for a clean separation of vendor files.
RUN composer install \
    --no-dev \
    --no-interaction \
    --no-scripts \
    --no-autoloader \
    --ignore-platform-reqs

# Copy the rest of the application to generate a proper autoloader for your app's classes
COPY . .
RUN composer dump-autoload --optimize --classmap-authoritative


# STAGE 2: Frontend assets
FROM node:18-alpine AS frontend

WORKDIR /app

# Copy dependency manifests and install, leveraging Docker cache
COPY package.json package-lock.json ./
RUN npm install

# Copy the rest of the app and build the assets
COPY . .
RUN npm run build


# STAGE 3: Final application image
FROM php:8.3-fpm-alpine

# Set timezone. This is often necessary for cron jobs and logging.
ENV TZ="UTC"
RUN ln -snf /usr/share/zoneinfo/$TZ /etc/localtime && echo $TZ > /etc/timezone

# Install runtime system dependencies
RUN apk add --no-cache \
    # Nginx will serve static files, but these can be useful for debugging
    bash curl git \
    # Required libraries for PHP extensions
    libpng libjpeg-turbo freetype oniguruma libxml2 libzip \
    # Required for PostgreSQL connection
    postgresql-libs

# Install build-time dependencies, install extensions, then remove the build deps
# This keeps the final image size smaller.
RUN apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    oniguruma-dev \
    libxml2-dev \
    libzip-dev \
    postgresql-dev \
    && pecl install redis apcu \
    && docker-php-ext-enable redis apcu \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        mbstring \
        zip \
        exif \
        pcntl \
        bcmath \
        gd \
    && apk del .build-deps

# Copy custom PHP configurations if needed
# COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
# COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

WORKDIR /var/www

# Copy Composer binary from the official image
COPY --from=composer:2.5 /usr/bin/composer /usr/bin/composer

# Copy application files, pre-installed vendor dependencies, and pre-built assets
COPY . /var/www
COPY --from=vendor /app/vendor /var/www/vendor
COPY --from=frontend /app/public/build /var/www/public/build

# Set correct permissions for Laravel.
# The web server user (www-data) needs to own the files and have write access
# to the storage and bootstrap/cache directories.
RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Switch to the non-root user for security
USER www-data

# Run Laravel optimizations for production performance
# RUN php artisan config:cache \
#     && php artisan route:cache \
#     && php artisan view:cache

# Expose port 9000 and start php-fpm server
# The base php-fpm image already does this, but it's good practice to be explicit.
EXPOSE 9000
CMD ["php-fpm"]
