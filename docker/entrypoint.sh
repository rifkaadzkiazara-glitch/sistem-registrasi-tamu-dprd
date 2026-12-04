#!/bin/sh
set -eu
if [ ! -f docker-env/.env ]; then
    mkdir -p docker-env
    cp .env.example docker-env/.env
fi
ln -sf docker-env/.env .env
if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi
mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
php artisan migrate --force
if [ ! -L public/storage ]; then
    php artisan storage:link
fi
exec "$@"
