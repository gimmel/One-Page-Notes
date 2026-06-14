# backend/Dockerfile
FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
		git curl unzip libpq-dev \
		&& docker-php-ext-install pdo pdo_pgsql

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash \
		&& mv /root/.symfony5/bin/symfony /usr/local/bin/symfony

WORKDIR /app
COPY . .
RUN composer install

EXPOSE 8000

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["php-fpm"]
