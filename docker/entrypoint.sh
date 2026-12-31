#!/bin/sh
# Entrypoint produksi EduMindAI (Nginx + PHP-FPM) untuk Render.
#
# Tugas entrypoint hanya menyiapkan runtime:
# - direktori dan permission storage/bootstrap/cache,
# - symlink public/storage,
# - cache konfigurasi, route, dan view Laravel,
# - menjalankan PHP-FPM lalu Nginx di foreground.
#
# Migrasi dan seeder TIDAK dijalankan di sini. Jalankan lewat release
# command / one-off shell dengan kontrol deployment, misalnya:
#   php artisan migrate --force
#   php artisan db:seed --class=AdminSeeder --force

set -e

cd /var/www/html

# Perintah eksternal (mis. Render Cron Job: `php artisan schedule:run`) cukup
# dijalankan lalu container keluar. Tanpa argumen, entrypoint menjalankan
# Web Service seperti biasa (PHP-FPM + Nginx).
if [ "$#" -gt 0 ]; then
    exec "$@"
fi

PORT="${PORT:-8080}"

# Direktori runtime Laravel (aman bila Persistent Disk dipasang terpisah).
mkdir -p \
    storage/app/public \
    storage/app/private \
    storage/app/avatar-previews \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

# Worker PHP-FPM dan Nginx berjalan sebagai www-data.
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# Symlink public/storage -> storage/app/public agar file upload bisa diakses.
php artisan storage:link --force

# Buat cache produksi dari environment saat ini (tanpa akses database).
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Nginx membaca PORT dari Render melalui template.
sed "s/__PORT__/${PORT}/g" /etc/nginx/templates/default.conf.template > /etc/nginx/conf.d/default.conf

# PHP-FPM sebagai daemon, lalu Nginx di foreground agar container tetap hidup.
php-fpm -D
exec nginx -g 'daemon off;'
