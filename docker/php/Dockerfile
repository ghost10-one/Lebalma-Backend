FROM php:8.2-fpm

# system deps
RUN apt-get update && apt-get install -y \
    git curl unzip libzip-dev libpng-dev libonig-dev libxml2-dev libpq-dev \
 && apt-get clean && rm -rf /var/lib/apt/lists/*

# PHP extensions (Postgres pdo + zip + intl if needed)
RUN docker-php-ext-install pdo pdo_pgsql zip

# Install Composer (copy depuis l'image officielle)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Create app user
RUN useradd -ms /bin/bash symfony
WORKDIR /var/www/html

# Use non-root user for security (composer commands can run as this user)
USER symfony

# Default command — on prod tu utilises php-fpm service + nginx
CMD ["php-fpm"]
