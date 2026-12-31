#!/usr/bin/env bash
# T-MARKET production deploy (HostKey VPS).
# Запускается на сервере в /var/www/tmarket.kg после push в GitHub main.
set -euo pipefail

APP_DIR="/var/www/tmarket.kg"
cd "$APP_DIR"

echo "==> Git pull origin main"
git config --global --add safe.directory "$APP_DIR" >/dev/null 2>&1 || true
git fetch --prune origin main
git pull --ff-only origin main

echo "==> Composer install"
COMPOSER_ALLOW_SUPERUSER=1 COMPOSER_NO_SECURITY_BLOCKING=1 composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

echo "==> Storage link"
if [ ! -L "$APP_DIR/public/storage" ]; then
    php artisan storage:link >/dev/null
fi

echo "==> Permissions"
chown -R www-data:www-data "$APP_DIR"

echo "==> Migrations"
sudo -u www-data php artisan migrate --force

echo "==> Blade cache"
sudo -u www-data php artisan view:clear
sudo -u www-data php artisan view:cache

echo "==> Services"
if systemctl list-unit-files | grep -q '^tmarket-ws\.service'; then
    systemctl restart tmarket-ws
fi
systemctl reload php8.3-fpm || systemctl restart php8.3-fpm

echo "==> Deploy complete: $(git rev-parse --short HEAD)"
