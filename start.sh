#!/bin/bash
set -e

echo "=== Starting Masajed Application ==="

# Wait for database
echo "Waiting for database..."
TRIES=0
until php -r "
\$pdo = new PDO(
    'mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'),
    getenv('DB_USERNAME'),
    getenv('DB_PASSWORD'),
    getenv('DB_SSL') === 'true' ? [PDO::MYSQL_ATTR_SSL_CA => getenv('DB_SSL_CA')] : []
);
echo 'ok';
" 2>/dev/null | grep -q ok; do
    TRIES=$((TRIES+1))
    if [ $TRIES -ge 30 ]; then
        echo "Database connection failed after 30 attempts"
        exit 1
    fi
    echo "Attempt $TRIES/30..."
    sleep 2
done
echo "Database connected."

# Run migrations
echo "Running migrations..."
php artisan migrate --force

# Seed only if empty
USER_COUNT=$(php artisan tinker --execute="echo \App\Models\User::count();" 2>/dev/null | grep -E '^[0-9]+$' | tail -1)
if [ -z "$USER_COUNT" ] || [ "$USER_COUNT" = "0" ]; then
    echo "Seeding database..."
    php artisan db:seed --force
else
    echo "Database already seeded ($USER_COUNT users), skipping..."
fi

# Cache for production, clear for local
if [ "$APP_ENV" = "production" ]; then
    echo "Caching for production..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
else
    echo "Local environment, clearing cache..."
    php artisan config:clear
    php artisan route:clear
    php artisan view:clear
fi

echo "=== Starting PHP-FPM and Nginx ==="
php-fpm -D
exec nginx -g "daemon off;"
