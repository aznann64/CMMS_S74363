#!/usr/bin/env bash
set -e

mkdir -p /var/www/html/database /var/www/html/storage/framework/{cache,sessions,views} /var/www/html/bootstrap/cache
touch /var/www/html/database/database.sqlite
chown -R www-data:www-data /var/www/html/database /var/www/html/storage /var/www/html/bootstrap/cache

php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

if [ -z "${APP_KEY:-}" ]; then
  php artisan key:generate --force
fi

php artisan migrate --force
php artisan db:seed --force || true

php artisan config:cache
php artisan route:cache
php artisan view:cache

PORT="${PORT:-8000}"
exec php -S 0.0.0.0:"${PORT}" -t /var/www/html/public
