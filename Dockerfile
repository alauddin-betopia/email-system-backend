FROM php:8.3 AS php

# Set common environment variables
WORKDIR /var/www

# Install dependencies, PHP extensions, and clean up in a single layer
RUN apt-get update && apt-get install -y --no-install-recommends \
    unzip \
    zip \
    libzip-dev \
    libpq-dev \
    libcurl4-gnutls-dev \
    curl \
    libmemcached-dev \
    libz-dev \
    libjpeg-dev \
    libpng-dev \
    libfreetype6-dev \
    libssl-dev \
    libwebp-dev \
    libxpm-dev \
    libmcrypt-dev \
    libonig-dev \
    supervisor \
    && docker-php-ext-configure gd \
        --prefix=/usr \
        --with-jpeg \
        --with-webp \
        --with-xpm \
        --with-freetype \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        pdo_pgsql \
        bcmath \
        zip \
        gd \
    && rm -rf /var/lib/apt/lists/*

# Update PHP configurations
COPY ./Docker/php.ini /usr/local/etc/php/conf.d/app.ini
COPY ./Docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

# Install Composer globally
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# 1. Copy only composer files first
COPY composer.json composer.lock ./

# 2. Install dependencies. This layer is now cached as long as
#    composer.json and composer.lock don't change.
#    Using --no-dev is recommended for production/staging.
RUN composer install --ignore-platform-reqs --no-interaction --no-scripts --no-plugins --optimize-autoloader

# 3. Now, copy the rest of the application code
COPY . .

# Run composer scripts if any (like `post-install-cmd`)
RUN composer run-script post-install-cmd --no-dev || true

# Set appropriate permissions for Laravel/Symfony etc.
# This should run after all code is in place.
RUN chown -R www-data:www-data storage bootstrap/cache


# For staging and production environment
ENV PORT=8005
# Uncomment for production
# ENV PORT=80

COPY ./Docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh
ENTRYPOINT [ "/usr/local/bin/entrypoint.sh" ]
