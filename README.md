# KertasKu

KertasKu adalah aplikasi web untuk mengelola setoran kertas bekas.
Pengguna dapat menyetorkan kertas, melihat saldo hasil setoran,
dan mengajukan penarikan saldo. Admin bertugas memverifikasi setoran
dan mengelola data pengguna.

## Fitur

- Registrasi dan login pengguna
- Dashboard pengguna dan admin
- Setoran kertas berdasarkan jenis kertas
- Verifikasi setoran oleh admin
- Saldo dan riwayat mutasi saldo
- Pengajuan penarikan saldo
- Laporan dan ekspor laporan oleh admin
- Pengelolaan jenis kertas dan pengguna

## Teknologi

- Laravel (PHP)
- Blade
- MySQL

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Lalu buka http://127.0.0.1:8000 di browser.

## Tim Pengembang

- Vennesa (vennesaoutlano06)
- Anjas (anjas-ux)
