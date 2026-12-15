#!/bin/sh
set -e

# File SQLite harus ada sebelum migrate (mis. di volume Fly.io).
if [ "${DB_CONNECTION}" = "sqlite" ] && [ -n "${DB_DATABASE}" ]; then
    mkdir -p "$(dirname "${DB_DATABASE}")"
    touch "${DB_DATABASE}"
fi

# Foto upload disimpan di volume persisten, lalu di-link ke public/storage.
PUBLIC_ROOT="${PUBLIC_DISK_ROOT:-storage/app/public}"
mkdir -p "${PUBLIC_ROOT}"
rm -rf public/storage
ln -sfn "$(cd "${PUBLIC_ROOT}" && pwd)" public/storage

php artisan migrate --force

# Seed akun kasir hanya saat belum ada user (seeder memakai updateOrCreate,
# jadi menjalankannya tiap boot akan mereset password).
if [ "$(php artisan tinker --execute='echo \App\Models\User::count();' | tail -n1 | tr -d '[:space:]')" = "0" ]; then
    php artisan db:seed --class=KasirSeeder --force
fi

# Data demo (kategori, barang, transaksi contoh) diisi hanya jika belum ada barang,
# jadi data yang sudah diubah tidak ditimpa.
php artisan db:seed --class=DemoSeeder --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
