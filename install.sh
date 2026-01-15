chmod -R 777 storage/*
chmod -R 777 bootstrap/cache
php artisan cache:clear
php artisan config:clear
php artisan key:generate
php artisan migrate:refresh --seed
