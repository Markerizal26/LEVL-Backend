#!/bin/sh

set -eu

php artisan migrate --force

seed_marker=/app/storage/app/public/.demo-seeded
if [ ! -f "$seed_marker" ]; then
    php artisan db:seed --force
    touch "$seed_marker"
fi

exec php artisan octane:frankenphp \
    --host=0.0.0.0 \
    --port=8000 \
    --workers="${OCTANE_WORKERS:-2}" \
    --max-requests="${OCTANE_MAX_REQUESTS:-1000}" \
    --log-level=warn
