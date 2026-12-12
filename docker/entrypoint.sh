#!/bin/sh
set -e

PORT="${PORT:-10000}"

# Update Apache listening port to match Render's injected $PORT
sed -ri "s/Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:([0-9]+)>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/*.conf

# Ensure storage directories & permissions exist
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/public bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Ensure public/storage symlink points to storage/app/public
rm -rf public/storage
php artisan storage:link --force || true

# Run migrations if enabled (recommended when connected to production DB)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

# Optionally seed sample data once when users table is empty
if [ "${RUN_SEED_ON_EMPTY:-false}" = "true" ]; then
    USER_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();' 2>/dev/null || echo "1")
    if [ "$USER_COUNT" = "0" ]; then
        php artisan db:seed --force
    fi
fi

# Refresh config, route, and view caches with live Render env vars
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
