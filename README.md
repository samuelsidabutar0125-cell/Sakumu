# Dompet Sakumu

Aplikasi web keuangan pribadi mahasiswa (Laravel 13, PHP 8.3, MySQL).

## Menjalankan di komputer lokal
1. `composer install`
2. Salin `.env.example` menjadi `.env`, lalu `php artisan key:generate` (lewati jika `.env` sudah ada)
3. Buat database `Sakumu` di MySQL
4. `php artisan migrate --seed`
5. `php artisan serve`

Akun demo (hanya dibuat saat `APP_ENV=local`): `demo@sakumu.test` / `Demo@1234`

## Lupa password
Email memakai `MAIL_MAILER=log`, jadi kode tercatat di `storage/logs/laravel.log`.
Saat `APP_ENV=local`, kode juga muncul di layar. **Jika aplikasi di-hosting, wajib**
`APP_ENV=production`, `APP_DEBUG=false`, dan pengirim email SMTP yang asli.

## Test
`php artisan test`

## Struktur
- `app/Http/Controllers` menerima request, `app/Http/Requests` validasi, `app/Services` logika
- `resources/views` tampilan Blade, `public/css|js|assets` frontend asli (tidak diubah)
