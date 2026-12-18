# CSIRT RADNET (Laravel 12)

Situs CSIRT: Beranda, Profil (tim dari database), Log Pengaduan, Peringatan Siber, Edukasi & Media, Hubungi Kami (forum + dokumen SOP), formulir **Lapor insiden**, dan **dashboard admin** di `/admin`.

Berjalan langsung di komputer (Windows, macOS, atau Linux) **tanpa mesin virtual**. Database bawaan adalah SQLite, jadi tidak perlu memasang MySQL.

## Kebutuhan

| Perangkat | Versi |
|---|---|
| PHP | 8.2 atau lebih baru, dengan ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `xml`, `tokenizer`, `ctype` |
| Composer | 2.x |

### Persiapan Windows (cara termudah: Laragon)
1. Unduh **Laragon Full** dari laragon.org dan pasang. Paket ini sudah berisi PHP dan Composer.
2. Pastikan PHP-nya 8.2+ (menu Laragon: *Menu → PHP → Version*; versi baru bisa ditambahkan dari situ).
3. Buka **Laragon → Terminal** (atau PowerShell biasa kalau `php -v` dan `composer -V` sudah berfungsi).

Alternatif tanpa Laragon: pasang PHP dari windows.php.net dan Composer dari getcomposer.org, lalu aktifkan ekstensi di atas di `php.ini`.

## Menjalankan dari GitHub (tanpa virtual machine)

```bash
git clone <url-repo-anda> csirt-laravel
cd csirt-laravel
composer run setup     # pasang paket, buat .env + database SQLite, migrasi, data awal
php artisan serve
```

Buka **http://127.0.0.1:8000**. Tidak perlu VM, Docker, atau web server lain. Folder `vendor/`, file `.env`, dan `database/database.sqlite` sengaja tidak ikut di Git, dan dibuat otomatis oleh `composer run setup`.

## Menjalankan

Masuk ke folder proyek, lalu:

```bash
composer run setup     # pasang paket, buat .env, buat database SQLite, migrasi, isi data awal
php artisan serve      # jalankan server lokal
```

Buka **http://127.0.0.1:8000**. Dashboard admin ada di **http://127.0.0.1:8000/admin**.

Di Windows, dua langkah itu juga bisa dilakukan dengan klik dua kali `setup.bat` (sekali saja), lalu `start.bat`.

Login admin awal diambil dari `.env`:

```
ADMIN_EMAIL=admin@csirt.local
ADMIN_PASSWORD=ganti-password-ini
```

Ganti password itu di `.env` **sebelum** `composer run setup`. Untuk akun yang sudah ada, ubah `ADMIN_PASSWORD` lalu jalankan `php artisan db:seed --class=DatabaseSeeder`.

### Langkah manual (tanpa skrip setup)

```bash
composer install
cp .env.example .env                    # Windows: copy .env.example .env
touch database/database.sqlite          # Windows: type nul > database\database.sqlite
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Mengulang dari data awal: `php artisan migrate:fresh --seed`.

Catatan: tampilan memakai berkas statis di `public/`, jadi **Node.js/Vite tidak diperlukan** (`package.json` bawaan Laravel dibiarkan, tidak dipakai).

## Memakai MySQL/MariaDB (opsional)

Buat database kosong, lalu ubah `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=csirt
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan `php artisan migrate --seed`.

## Pengujian

```bash
php artisan test
```

## Batas unggah PDF SOP

PDF SOP bisa sampai 10 MB, tetapi `php.ini` bawaan sering membatasi 2 MB. Ubah di `php.ini` (Laragon: *Menu → PHP → php.ini*):

```
upload_max_filesize = 12M
post_max_size = 14M
```

lalu mulai ulang server. Untuk PHP-FPM, `public/.user.ini` sudah memuat nilai ini.

## Struktur singkat

| Lokasi | Isi |
|---|---|
| `routes/web.php` | Rute situs publik, `/lapor`, `/forum`, dan `/admin` |
| `app/Http/Controllers` | `PageController`, `SubmissionController`, `Admin/*` |
| `app/Models` | `IncidentReport`, `Alert`, `Article`, `ForumThread`, `TeamMember`, `SopDocument` |
| `config/admin.php` | Definisi kolom, filter, dan isian tiap menu admin |
| `config/csirt.php` | Akun admin awal (dibaca dari `.env`) |
| `database/migrations`, `database/seeders` | Struktur tabel dan data awal |
| `resources/views` | Tampilan Blade (`layouts`, `pages`, `admin`) |
| `public/css`, `public/js`, `public/img`, `public/video` | Aset statis |
| `public/uploads` | Berkas unggahan admin (tidak masuk Git) |
| `tests/Feature` | Pengujian halaman, laporan, dan admin |

## Pasang di server (produksi)

1. Salin proyek, lalu `composer install --no-dev --optimize-autoloader`.
2. `cp .env.example .env`, atur `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, database, dan **`ADMIN_PASSWORD`** yang kuat. Seeder menolak berjalan di production jika password masih bawaan.
3. `php artisan key:generate && php artisan migrate --force --seed`
4. Beri izin tulis ke `storage`, `bootstrap/cache`, dan `public/uploads` untuk user PHP-FPM.
5. Arahkan web server ke folder `public/`. Contoh Caddy ada di `deploy/Caddyfile.example`.
6. Opsional: `php artisan config:cache route:cache view:cache`.
