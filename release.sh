#!/bin/sh
rm -rf .git*
php artisan optimize:clear
rm storage/installed
rm storage/logs/laravel.log
touch storage/logs/laravel.log
cp /var/www/.env .env
