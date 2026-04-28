#!/bin/bash
cd /var/www/ariba_SOC_admin || exit 1

echo "Pulling latest code..."
git pull origin main

echo "Composer install..."
composer install --no-dev --optimize-autoloader

echo "Node build..."
npm install
npm run build

echo "Laravel optimize..."
php artisan migrate --force
php artisan optimize:clear
php artisan optimize

echo "Fix permission..."
chown -R nginx:nginx storage bootstrap/cache

echo "DONE"
