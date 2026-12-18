#!/bin/sh
# Container start script for Railway.
# Runs every time the service starts (the Railway volume is only mounted at runtime, so the
# database has to be prepared here and not at build time).
set -e
cd /app

PORT="${PORT:-8080}"
DB_PATH="${DB_DATABASE:-/data/database.sqlite}"
DB_DIR="$(dirname "$DB_PATH")"

# Refuse to start on the container's temporary disk: the data would vanish on the next deploy.
if [ ! -d "$DB_DIR" ]; then
    echo "ERROR: $DB_DIR does not exist. Attach a Railway volume with mount path $DB_DIR (see DB_DATABASE)." >&2
    exit 1
fi

[ -f "$DB_PATH" ] || touch "$DB_PATH"

php artisan package:discover --ansi
php artisan migrate --force

# Seed the demo data once (marker file lives on the volume).
if [ ! -f "$DB_DIR/.seeded" ]; then
    php artisan db:seed --force
    touch "$DB_DIR/.seeded"
fi

export PHP_CLI_SERVER_WORKERS="${PHP_CLI_SERVER_WORKERS:-2}"
echo "CareEase listening on 0.0.0.0:$PORT (workers: $PHP_CLI_SERVER_WORKERS, db: $DB_PATH)"

# Same router file `php artisan serve` uses, started directly so every Railway variable is passed through.
cd public
exec php -S "0.0.0.0:$PORT" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
