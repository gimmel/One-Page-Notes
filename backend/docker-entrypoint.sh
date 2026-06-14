#!/bin/sh
set -e

# JWT Keys generieren falls nicht vorhanden
if [ ! -f config/jwt/private.pem ]; then
		echo "Generating JWT keys..."
		php bin/console lexik:jwt:generate-keypair --skip-if-exists
fi

# Datenbank-Migrationen
echo "Running migrations..."
php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration

# Übergebene Commands ausführen (php-fpm oder anderes)
exec "$@"
