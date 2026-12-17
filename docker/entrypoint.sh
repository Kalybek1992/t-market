#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/logs \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/app/public \
    bootstrap/cache

if [ ! -f .env ]; then
    cp .env.example .env
fi

echo "Waiting for database ${DB_HOST}:${DB_PORT}..."

until php -r '
    try {
        $dsn = "mysql:host=" . getenv("DB_HOST") . ";port=" . getenv("DB_PORT") . ";dbname=" . getenv("DB_DATABASE");
        new PDO($dsn, getenv("DB_USERNAME"), getenv("DB_PASSWORD"));
        exit(0);
    } catch (Throwable $e) {
        exit(1);
    }
'; do
    sleep 2
done

echo "Database is ready."

php artisan config:clear || true
php artisan migrate --force
php artisan db:seed --force

php artisan storage:link >/dev/null 2>&1 || true

chown -R www-data:www-data storage bootstrap/cache || true

exec apache2-foreground
