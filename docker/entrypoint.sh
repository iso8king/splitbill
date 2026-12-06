#!/bin/sh
set -e

cd /var/www/html

# Buat file sqlite jika belum ada
touch database/database.sqlite

# Jalankan migrasi otomatis
php artisan migrate --force --graceful

# Link storage
php artisan storage:link || true

# Cache config/route (abaikan error saat dev)
php artisan config:cache || true
php artisan route:cache || true

exec "$@"
