#!/bin/sh
set -eu

PORT="${PORT:-10000}"
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/:10000>/:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -n "${APP_KEY:-}" ] && [ "${APP_KEY#base64:}" = "$APP_KEY" ]; then
    export APP_KEY="base64:${APP_KEY}"
fi

if [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"
fi

php artisan migrate --force
php artisan db:seed --class=ProductionAdminSeeder --force
php artisan storage:link --force
php artisan optimize

exec apache2-foreground
