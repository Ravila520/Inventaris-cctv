#!/bin/bash
set -e

# Cache config, routes, and views if APP_KEY is set
if [ -n "$APP_KEY" ]; then
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

# Run migrations automatically if RUN_MIGRATIONS=true
if [ "$RUN_MIGRATIONS" = "true" ]; then
    php artisan migrate --force
fi

# Create storage symlink if not exists
php artisan storage:link || true

exec apache2-foreground
