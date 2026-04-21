FROM php:8.3-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libonig-dev \
    libxml2-dev

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Match host user UID/GID
RUN usermod -u 1000 www-data && groupmod -g 1000 www-data

WORKDIR /var/www

# Don't COPY or composer install here — volume mount handles the files

CMD bash -c "composer install --no-interaction --prefer-dist && \
    chown -R www-data:www-data storage bootstrap/cache && \
    chmod -R 775 storage bootstrap/cache && \
    php artisan serve --host=0.0.0.0 --port=8000"