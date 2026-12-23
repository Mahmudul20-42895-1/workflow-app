#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Raise Apache header limits in both global config and VirtualHost, and auto-expire old bloated workflow_session cookie
cat <<'EOF' > /etc/apache2/conf-enabled/wf-limits.conf
LimitRequestFieldSize 262140
LimitRequestLine 65536
LimitRequestFields 200
Header always add Set-Cookie "workflow_session=; Path=/; Max-Age=0; Expires=Thu, 01 Jan 1970 00:00:00 GMT; Secure; HttpOnly; SameSite=Lax"
EOF
sed -ri '/<VirtualHost/a \    LimitRequestFieldSize 262140\n    LimitRequestLine 65536\n    LimitRequestFields 200' /etc/apache2/sites-available/000-default.conf

# Use database sessions (stored permanently in Neon Postgres, tiny 40-byte cookie, survives Render restarts/spin-downs)
export SESSION_DRIVER=database
export SESSION_COOKIE=wf_sid
export SESSION_SECURE_COOKIE=true

mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/logs

# Ensure APP_KEY is a valid, DETERMINISTIC Laravel base64 32-byte key (never changes across Render restarts!)
if [[ -z "${APP_KEY:-}" ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("DB_URL") ?: "workflow-default-key", true));')"
elif [[ "${APP_KEY}" != base64:* ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
fi

php artisan storage:link || true
php artisan config:clear || true

# Use Neon direct endpoint (strip -pooler so native PostgreSQL prepared statements & transactions work reliably)
if [[ -n "${DB_URL:-}" ]]; then
    export DB_URL="${DB_URL//-pooler/}"
fi
php artisan migrate --force || echo "WARNING: migrate --force failed"

php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

exec apache2-foreground
