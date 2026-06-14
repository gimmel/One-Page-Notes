#!/bin/sh
set -e

# JWT Keys generieren falls nicht vorhanden
if [ ! -f config/jwt/private.pem ]; then
    echo "Generating JWT keys..."
    php bin/console lexik:jwt:generate-keypair --skip-if-exists
fi

# Datenbank migrieren
echo "Running migrations..."
php bin/console doctrine:migrations:migrate --no-interaction

# Cache warmen
echo "Warming cache..."
php bin/console cache:warmup

exec "$@"
