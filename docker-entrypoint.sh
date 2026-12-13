#!/bin/sh
set -e

# Sesuaikan port Apache dengan variabel PORT dari Render jika tersedia
if [ -n "${PORT:-}" ] && [ "$PORT" != "80" ]; then
    sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/*.conf
fi

# Pastikan direktori storage dan bootstrap/cache siap
mkdir -p storage/app/public/products \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Buat symlink public/storage -> storage/app/public
rm -rf public/storage
php artisan storage:link --no-interaction

# Jalankan migrasi database
php artisan migrate --force --no-interaction

# Seed data demo hanya jika tabel users masih kosong
USER_COUNT=$(php -r "
require 'vendor/autoload.php';
\$app = require 'bootstrap/app.php';
\$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo \App\Models\User::count();
")

if [ "$USER_COUNT" = "0" ]; then
    echo "Tabel users kosong, menjalankan php artisan db:seed --force..."
    php artisan db:seed --force --no-interaction
else
    echo "Tabel users sudah memiliki $USER_COUNT data, melewati seeding."
fi

# Pastikan Apache (www-data) memiliki akses tulis ke storage dan cache
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
