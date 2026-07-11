#!/bin/bash
set -e

# Resolve mysql IP with retries
echo "==> Waiting for MySQL DNS resolution..."
for i in $(seq 1 10); do
  DB_HOST=$(php -r "echo gethostbyname('mysql');" 2>/dev/null)
  if [ "$DB_HOST" != "mysql" ] && [ -n "$DB_HOST" ]; then
    echo "==> Resolved mysql to $DB_HOST"
    break
  fi
  echo "==> Attempt $i: mysql not yet resolved, waiting..."
  sleep 2
done
export DB_HOST

if [ -z "$DB_HOST" ] || [ "$DB_HOST" = "mysql" ]; then
  echo "==> ERROR: Could not resolve mysql hostname after 10 attempts"
  exit 1
fi

# Run migrations and seeds
php artisan migrate --force
php artisan db:seed --force

# Start php-fpm in background
php-fpm -D

# Start nginx in foreground (keeps container alive)
nginx -g "daemon off;"
