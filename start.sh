#!/bin/bash
set -e

echo "==> Resolving mysql hostname..."
MYSQL_IP=$(php -r "echo gethostbyname('mysql');" 2>/dev/null)

if [ "$MYSQL_IP" != "mysql" ] && [ -n "$MYSQL_IP" ]; then
    echo "==> Resolved mysql to $MYSQL_IP"
    sed -i "s/^DB_HOST=.*/DB_HOST=$MYSQL_IP/" .env
else
    echo "==> Could not resolve mysql, using default from .env"
fi

php artisan config:clear 2>/dev/null || true

echo "==> Running migrations..."
php artisan migrate --force

echo "==> Seeding database..."
php artisan db:seed --force

echo "==> Starting php-fpm and nginx..."
php-fpm -D
nginx

echo "==> Server started on port 80"
tail -f /var/log/nginx/access.log /var/log/nginx/error.log
