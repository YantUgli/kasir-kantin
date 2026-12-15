#!/bin/sh
set -e

php artisan migrate --force

# Seed akun kasir hanya saat belum ada user (seeder memakai updateOrCreate,
# jadi menjalankannya tiap boot akan mereset password).
if [ "$(php artisan tinker --execute='echo \App\Models\User::count();' | tail -n1 | tr -d '[:space:]')" = "0" ]; then
    php artisan db:seed --class=KasirSeeder --force
fi

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
