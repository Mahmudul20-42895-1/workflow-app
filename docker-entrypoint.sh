#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/logs

# Ensure APP_KEY is a valid Laravel base64 32-byte key (Render generateValue creates a plain string)
if [[ -z "${APP_KEY:-}" || "${APP_KEY}" != base64:* ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

php artisan storage:link || true
php artisan config:clear || true

# Run migrations against Neon direct endpoint (strip -pooler for DDL reliability)
if [[ -n "${DB_URL:-}" ]]; then
    DB_URL="${DB_URL//-pooler/}" php artisan migrate --force || echo "WARNING: migrate --force failed"
else
    php artisan migrate --force || echo "WARNING: migrate --force failed"
fi

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

exec apache2-foreground
