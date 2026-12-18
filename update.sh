#!/usr/bin/env bash
# Perbarui situs yang SUDAH terpasang.  Pakai:  bash update.sh ~/csirt-laravel.zip
set -euo pipefail
ZIP="${1:-$HOME/csirt-laravel.zip}"; APP=/var/www/csirt/app
[ -f "$ZIP" ] || { echo "Zip tidak ditemukan: $ZIP"; exit 1; }
[ -f "$APP/artisan" ] || { echo "Laravel belum terpasang di $APP. Jalankan deploy.sh dulu."; exit 1; }
cd "$APP"
unzip -oq "$ZIP" -d . -x deploy.sh update.sh
mkdir -p public/uploads/team
php artisan migrate --force
php artisan db:seed --class=TeamSeeder --force
sudo chgrp -R www-data storage bootstrap/cache public/uploads
sudo chmod -R ug+rwX storage bootstrap/cache public/uploads
sudo chmod -R o+rX public
php artisan view:clear
echo "Pembaruan selesai. Muat ulang browser dengan Ctrl+Shift+R."
