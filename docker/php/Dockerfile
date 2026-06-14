FROM php:8.3-fpm-alpine

# System-Abhängigkeiten
RUN apk add --no-cache \
    postgresql-dev \
    icu-dev \
    libzip-dev \
    unzip \
    git

# PHP Extensions
RUN docker-php-ext-install \
    pdo_pgsql \
    intl \
    zip \
    opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/backend

# Composer-Abhängigkeiten zuerst (besseres Layer-Caching)
COPY composer.json composer.lock ./
RUN composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --prefer-dist

# Restlicher Code
COPY . .
RUN composer dump-autoload --optimize

# JWT-Schlüssel generieren falls nicht vorhanden
RUN mkdir -p config/jwt

COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]
