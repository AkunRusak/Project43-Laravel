# Sistem Informasi Penjualan & Pembelian Kelapa Kopyor (AHM)

Ini adalah kumpulan file **source code aplikasi** (migrations, models, controllers, routes,
views) yang dibuat berdasarkan struktur database dan kebutuhan pada dokumen proposal TA
"Sistem Informasi Penjualan dan Pembelian Kelapa Kopyor dengan Pembayaran Tunai dan Tempo
pada Pengepul Abdul Haris Mimbar (AHM)".

> **Catatan penting:** Folder ini **bukan** instalasi Laravel yang lengkap (tidak ada folder
> `vendor/`, `bootstrap/`, dsb.), karena environment yang saya pakai untuk membuatnya tidak
> punya PHP/Composer dan tidak bisa mengakses Packagist. Jadi langkah pertama di komputer
> kamu adalah membuat instalasi Laravel baru, lalu menimpa/menyalin file-file di folder ini
> ke dalamnya. Ini hanya butuh 5-10 menit.

## Fitur yang sudah dibuat

- Login sederhana (tabel `users`, level `admin`/`karyawan`)
- Dashboard ringkas (total produk, pelanggan, pemasok, transaksi, piutang, hutang)
- CRUD Produk, Pelanggan, Pemasok
- Transaksi Penjualan (multi item, otomatis kurangi stok, hitung total)
- Transaksi Pembelian (multi item, otomatis tambah stok, hitung total)
- Pencatatan Pembayaran Tempo (piutang & hutang), status transaksi otomatis jadi "lunas" saat sisa 0
- Tampilan sederhana pakai Bootstrap 5 (CDN, tidak perlu build asset/npm)

## Struktur Database (9 tabel)

`users`, `pelanggan`, `pemasok`, `produk`, `transaksi_penjualan`, `detail_penjualan`,
`transaksi_pembelian`, `detail_pembelian`, `pembayaran` — persis sesuai rancangan tabel di
Bab III proposal.

## Cara Menjalankan di Komputer Kamu

### 1. Buat project Laravel baru

```bash
composer create-project laravel/laravel sistem-ahm
cd sistem-ahm
```

(Jika Laravel 13 sudah dirilis di Packagist saat kamu membaca ini, perintah di atas otomatis
memakai versi tersebut. Kalau belum, jalankan `composer create-project laravel/laravel sistem-ahm "^11.0"`
sebagai gantinya — struktur kode di sini kompatibel dengan Laravel 11/12/13 karena semuanya
memakai struktur folder modern yang sama.)

### 2. Salin file dari paket ini ke project barumu

Salin dan **timpa (overwrite)** folder/file berikut ke dalam project Laravel yang baru dibuat:

```
app/Models/*.php            -> app/Models/
app/Http/Controllers/*.php  -> app/Http/Controllers/
database/migrations/*.php   -> database/migrations/  (hapus migration users/cache/jobs bawaan Laravel dulu)
database/seeders/*.php      -> database/seeders/
routes/web.php              -> routes/  (timpa file bawaan)
resources/views/*           -> resources/views/  (timpa folder auth bawaan jika ada)
.env.example                -> gabungkan isinya ke .env kamu (DB_* dan APP_NAME)
```

Perintah cepat (jalankan dari dalam folder `sistem-ahm` hasil `composer create-project`,
dan `sumber` adalah path ke folder paket ini yang saya berikan):

```bash
rm database/migrations/*_create_users_table.php \
   database/migrations/*_create_cache_table.php \
   database/migrations/*_create_jobs_table.php

cp -r sumber/app/Models/*.php app/Models/
cp -r sumber/app/Http/Controllers/*.php app/Http/Controllers/
cp -r sumber/database/migrations/*.php database/migrations/
cp -r sumber/database/seeders/*.php database/seeders/
cp -r sumber/routes/web.php routes/web.php
rm -rf resources/views/auth
cp -r sumber/resources/views/* resources/views/
```

### 3. Buat database

Buat database kosong bernama `sistem_ahm` di MySQL/MariaDB (via phpMyAdmin atau `mysql -u root -p`):

```sql
CREATE DATABASE sistem_ahm;
```

### 4. Atur file `.env`

Sesuaikan bagian berikut di `.env` (lihat juga `.env.example` yang saya sertakan):

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_ahm
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

### 5. Generate key, migrate, dan seed

```bash
`php artisan key:generate`
php artisan migrate
php artisan db:seed
```

Ini akan otomatis membuat 9 tabel dan mengisi 2 akun default:

| Username | Password    | Level    |
|----------|-------------|----------|
| admin    | admin123    | admin    |
| karyawan | karyawan123 | karyawan |

> Alternatif: kalau kamu tidak mau pakai `php artisan migrate`, kamu juga bisa langsung
> import file `database/schema.sql` ke phpMyAdmin (tapi tetap perlu `php artisan db:seed`
> atau insert user manual dengan password ter-hash lewat `php artisan tinker`).

### 6. Jalankan server

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`, login pakai akun di atas.

## Alur Pemakaian Singkat

1. Login sebagai admin.
2. Tambahkan data **Produk** (nama, harga satuan, stok).
3. Tambahkan data **Pelanggan** dan **Pemasok**.
4. Buat transaksi di menu **Penjualan** / **Pembelian** — pilih beberapa produk sekaligus,
   stok otomatis berubah dan total otomatis dihitung.
5. Kalau jenis pembayaran "tempo", transaksi berstatus "belum lunas". Catat pelunasannya di
   menu **Pembayaran** — status transaksi otomatis berubah jadi "lunas" saat sisa mencapai 0.
6. Ringkasan piutang/hutang bisa dilihat di **Dashboard**.

Selamat mengerjakan Tugas Akhir-nya! Kalau nanti butuh ditambahkan laporan (misalnya cetak
PDF/Excel penjualan), export laporan, atau grafik penjualan bulanan untuk melengkapi bab
implementasi, tinggal bilang saja.
