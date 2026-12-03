# RuangLapor

Dasbor laporan mahasiswa dengan PHP, PDO, dan FPDF. Cari nama atau NIM, filter berdasarkan program studi dan angkatan, lalu buka atau unduh semua hasil filter sebagai PDF A4.

[Demo](https://pweb-pdf-iota.vercel.app/) · [Blog](https://pweb-pdf-iota.vercel.app/blog) · [HTML siap tempel ke Blogger](docs/blogspot.html)

## Menjalankan secara lokal

Gunakan PHP 8.2 atau lebih baru dan Composer. Aktifkan PDO, pdo_sqlite, iconv, gd, dan zlib.

```sh
composer install
php -S localhost:8000 -t public api/index.php
```

Buka `http://localhost:8000/`. SQLite memuat 48 mahasiswa fiktif di memori setiap kali laporan diakses. Mode ini juga dipakai pada demo publik.

## Menjalankan dengan MySQL

1. Buat basis data kosong dengan karakter `utf8mb4`, misalnya `ruanglapor`.
2. Impor [schema.sql](database/schema.sql) lalu [contoh.sql](database/contoh.sql) ke basis data itu.
3. Aktifkan `pdo_mysql` dan atur variabel lingkungan sebelum menjalankan server PHP. Berikan izin `SELECT` pada akun yang digunakan aplikasi.

```sh
export MYSQL_DSN='mysql:host=127.0.0.1;port=3306;dbname=ruanglapor;charset=utf8mb4'
export MYSQL_USER='nama_pengguna'
export MYSQL_PASSWORD='kata_sandi'
php -S localhost:8000 -t public api/index.php
```

Di PowerShell, tetapkan variabel yang sama dengan sintaks `$env:MYSQL_DSN = '...'`.

## Rute

| Rute | Kegunaan |
| --- | --- |
| `/` | Dasbor, pencarian, filter, dan paginasi |
| `/laporan.pdf` | Membuka PDF dari hasil filter yang sama |
| `/laporan.pdf?unduh=1` | Mengunduh PDF |
| `/blog` | Artikel teknis |

Parameter filter yang didukung adalah `q`, `prodi`, dan `angkatan`. PDF memakai Helvetica bawaan FPDF dengan enkode Windows-1252. Karakter di luar cakupan font ditransliterasi jika tersedia.

## Deployment

Vercel menjalankan aplikasi melalui runtime komunitas `vercel-php`. Paket FPDF dipasang dari `composer.lock`. Jalankan `vercel --prod` dari direktori ini untuk merilis ke proyek Vercel yang terhubung.
