#!/usr/bin/env bash
# Pasang situs CSIRT (Laravel + MariaDB + Caddy) di Debian 13.
# Jalankan sebagai user biasa (bukan root) yang punya sudo:  bash deploy.sh /tmp/csirt-laravel.zip
set -euo pipefail
ZIP="${1:-/tmp/csirt-laravel.zip}"
BASE=/var/www/csirt
[ -f "$ZIP" ] || { echo "File zip tidak ditemukan: $ZIP"; exit 1; }
[ "$(id -u)" -ne 0 ] || { echo "Jalankan sebagai user biasa, bukan root."; exit 1; }

read -rp  "Email admin   : " ADMIN_EMAIL
read -rsp "Password admin: " ADMIN_PASSWORD; echo
DB_PASS="$(openssl rand -hex 12)"

echo "== 1/7 Memasang paket (PHP, MariaDB, Composer) =="
sudo apt update
sudo apt install -y php-fpm php-cli php-mysql php-mbstring php-xml php-curl php-zip php-bcmath php-intl \
                    mariadb-server composer unzip git openssl
PHPV="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
SOCK="/run/php/php${PHPV}-fpm.sock"
sudo systemctl enable --now mariadb "php${PHPV}-fpm"

echo "== 2/7 Membuat database =="
sudo mariadb <<SQL
CREATE DATABASE IF NOT EXISTS csirt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'csirt'@'localhost' IDENTIFIED BY '${DB_PASS}';
ALTER USER 'csirt'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON csirt.* TO 'csirt'@'localhost';
FLUSH PRIVILEGES;
SQL

echo "== 3/7 Membuat proyek Laravel =="
sudo mkdir -p "$BASE" && sudo chown "$USER":www-data "$BASE"
cd "$BASE"
[ -d app ] && mv app "app.bak.$(date +%s)"
composer create-project laravel/laravel app --prefer-dist --no-interaction
cd app

echo "== 4/7 Menimpa dengan kode CSIRT =="
unzip -oq "$ZIP" -d .
rm -f deploy.sh

echo "== 5/7 Konfigurasi .env =="
setenv() { if grep -qE "^#? ?$1=" .env; then sed -i -E "s|^#? ?$1=.*|$1=$2|" .env; else echo "$1=$2" >> .env; fi; }
setenv APP_NAME '"CSIRT Indonesia"'; setenv APP_ENV production; setenv APP_DEBUG false
setenv APP_URL http://localhost:8080; setenv APP_LOCALE id; setenv APP_FALLBACK_LOCALE id
setenv DB_CONNECTION mysql; setenv DB_HOST 127.0.0.1; setenv DB_PORT 3306
setenv DB_DATABASE csirt; setenv DB_USERNAME csirt; setenv DB_PASSWORD "$DB_PASS"
setenv ADMIN_EMAIL "$ADMIN_EMAIL"; setenv ADMIN_PASSWORD "\"$ADMIN_PASSWORD\""

echo "== 6/7 Migrasi dan isi database =="
php artisan migrate --force --seed
sed -i -E '/^ADMIN_PASSWORD=/d' .env      # password admin tidak perlu tersimpan di .env
sudo chgrp -R www-data storage bootstrap/cache
sudo chmod -R ug+rwX storage bootstrap/cache
mkdir -p public/uploads/team
sudo chgrp -R www-data public/uploads
sudo chmod -R ug+rwX public/uploads
sudo chmod -R o+rX public

echo "== 7/7 Mengatur Caddy =="
sudo usermod -aG www-data caddy
sudo tee /etc/caddy/Caddyfile >/dev/null <<CADDY
:80 {
    root * ${BASE}/app/public
    encode zstd gzip
    header Cache-Control "no-cache"
    php_fastcgi unix/${SOCK}
    file_server
}
CADDY
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl restart caddy "php${PHPV}-fpm"

echo
echo "SELESAI."
echo "Situs : http://localhost:8080  (dari Windows)"
echo "Admin : http://localhost:8080/admin  -> ${ADMIN_EMAIL}"
echo "Password database (tersimpan di .env): ${DB_PASS}"
