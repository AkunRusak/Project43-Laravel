<div align="center">

# 🥥 Sistem Informasi Penjualan & Pembelian Kelapa Kopyor

Aplikasi manajemen penjualan dan pembelian kelapa kopyor berbasis web, dengan dukungan metode pembayaran **tunai** dan **tempo**, dibangun menggunakan **Laravel**.


![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-blue.svg?style=flat-square)

</div>

---

## 📖 Tentang Proyek

**Pengepul AHM** masih mengelola pencatatan penjualan dan pembelian kelapa kopyor secara manual,
sehingga rawan kesalahan pencatatan, sulit memantau piutang/hutang, dan lambat dalam pembuatan laporan.

Aplikasi ini dibangun untuk membantu:

- 📦 Mengelola data produk, stok, pelanggan, dan pemasok
- 🧾 Mencatat transaksi penjualan & pembelian secara terstruktur
- 💵 Mendukung dua metode pembayaran: **tunai** dan **tempo**
- 📊 Memantau **piutang** (dari pelanggan) dan **hutang** (ke pemasok) secara real-time
- ✅ Melacak status pelunasan setiap transaksi secara otomatis

---

## ✨ Fitur Utama

| Modul | Deskripsi |
|---|---|
| 🔐 **Autentikasi** | Login dengan dua level akses: `admin` dan `karyawan` |
| 🏠 **Dashboard** | Ringkasan jumlah produk, pelanggan, pemasok, transaksi, total piutang & hutang |
| 🥥 **Produk** | CRUD data produk kelapa kopyor beserta harga satuan & stok |
| 🧑‍🤝‍🧑 **Pelanggan** | CRUD data pelanggan |
| 🚚 **Pemasok** | CRUD data pemasok/tengkulak |
| 🛒 **Penjualan** | Transaksi multi-item, stok otomatis berkurang, total otomatis dihitung |
| 📥 **Pembelian** | Transaksi multi-item, stok otomatis bertambah, total otomatis dihitung |
| 💳 **Pembayaran** | Pencatatan pelunasan piutang/hutang atas transaksi tempo, status otomatis berubah menjadi *lunas* |

---

## 🖼️ Tampilan Aplikasi

<div align="center">

| Login | Dashboard |
|:---:|:---:|
| Image Pending | Image Pending |

| Transaksi Penjualan | Data Produk |
|:---:|:---:|
| Image Pending | Image Pending |

</div>


---

## 🧱 Struktur Basis Data

Basis data terdiri dari **9 tabel** utama:

```
users               → data pengguna sistem (admin/karyawan)
pelanggan           → data pelanggan pembeli kelapa kopyor
pemasok             → data pemasok/tengkulak
produk              → daftar produk & stok
transaksi_penjualan → header transaksi penjualan
detail_penjualan    → rincian item per transaksi penjualan
transaksi_pembelian → header transaksi pembelian
detail_pembelian    → rincian item per transaksi pembelian
pembayaran          → riwayat pelunasan piutang/hutang (tempo)
```

<details>
<summary><b>📋 Lihat detail skema tabel</b></summary>

**users**
| Field | Type | Keterangan |
|---|---|---|
| id_user | INT (PK) | Auto increment |
| nama_user | VARCHAR(100) | Nama lengkap pengguna |
| username | VARCHAR(50) | Unik |
| password | VARCHAR(225) | Terenkripsi (hashed) |
| level | ENUM | `admin` / `karyawan` |

**pelanggan**
| Field | Type | Keterangan |
|---|---|---|
| id_pelanggan | INT (PK) | Auto increment |
| nama_pelanggan | VARCHAR(100) | |
| alamat | TEXT | |
| no_telepon | VARCHAR(20) | |

**pemasok**
| Field | Type | Keterangan |
|---|---|---|
| id_pemasok | INT (PK) | Auto increment |
| nama_pemasok | VARCHAR(100) | |
| alamat | TEXT | |
| no_telepon | VARCHAR(20) | |

**produk**
| Field | Type | Keterangan |
|---|---|---|
| id_produk | INT (PK) | Auto increment |
| nama_produk | VARCHAR(100) | |
| harga_satuan | DECIMAL | Harga per buah |
| stok | INT | Jumlah stok tersedia |

**transaksi_penjualan**
| Field | Type | Keterangan |
|---|---|---|
| id_penjualan | INT (PK) | Auto increment |
| id_user | INT (FK) | → users |
| id_pelanggan | INT (FK) | → pelanggan |
| tanggal_penjualan | DATE | |
| total | DECIMAL | Total nilai transaksi |
| jenis_pembayaran | ENUM | `tunai` / `tempo` |
| status_pembayaran | ENUM | `lunas` / `belum` |

**detail_penjualan**
| Field | Type | Keterangan |
|---|---|---|
| id_detail_penjualan | INT (PK) | Auto increment |
| id_penjualan | INT (FK) | → transaksi_penjualan |
| id_produk | INT (FK) | → produk |
| jumlah | INT | |
| subtotal | DECIMAL | |

**transaksi_pembelian**
| Field | Type | Keterangan |
|---|---|---|
| id_pembelian | INT (PK) | Auto increment |
| id_user | INT (FK) | → users |
| id_pemasok | INT (FK) | → pemasok |
| tanggal_pembelian | DATE | |
| total | DECIMAL | |
| jenis_pembayaran | ENUM | `tunai` / `tempo` |
| status_pembayaran | ENUM | `lunas` / `belum` |

**detail_pembelian**
| Field | Type | Keterangan |
|---|---|---|
| id_detail_pembelian | INT (PK) | Auto increment |
| id_pembelian | INT (FK) | → transaksi_pembelian |
| id_produk | INT (FK) | → produk |
| jumlah | INT | |
| subtotal | DECIMAL | |

**pembayaran**
| Field | Type | Keterangan |
|---|---|---|
| id_pembayaran | INT (PK) | Auto increment |
| id_transaksi | INT | ID transaksi terkait |
| jenis_transaksi | ENUM | `penjualan` / `pembelian` |
| tanggal_pembayaran | DATE | |
| jumlah_bayar | DECIMAL | |
| sisa_pembayaran | DECIMAL | |

</details>

---

## 🛠️ Teknologi yang Digunakan

- **Framework:** Laravel 13
- **Bahasa:** PHP 8.2+
- **Database:** MySQL
- **Frontend:** Blade Template + Bootstrap 5 (CDN)
- **Autentikasi:** Laravel Auth (custom, berbasis `username`)

---

## 🚀 Instalasi & Menjalankan Proyek

### Prasyarat

- PHP >= 8.2
- Composer
- MySQL / MariaDB
- Node.js 

### Langkah-langkah

```bash
# 1. Clone repository
git clone https://github.com/AkunRusak/Project43-Laravel.git
cd Project43-Laravel

# 2. Install dependency
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate application key
php artisan key:generate
```

Buat database terlebih dahulu:

```sql
CREATE DATABASE sistem_ahm;
```

Sesuaikan koneksi database pada file `.env`:

```env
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

Buat tabel session (dibutuhkan karena `SESSION_DRIVER=database`):

```bash
php artisan session:table
```

Jalankan migrasi & seeder:

```bash
php artisan migrate --seed
```

Jalankan server lokal:

```bash
php artisan serve
```

Buka browser ke **http://127.0.0.1:8000** 🎉

---

## 🔑 Akun Default

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Karyawan | `karyawan` | `karyawan123` |

> ⚠️ Jangan lupa ganti password default sebelum digunakan di lingkungan produksi.

---

## 📂 Struktur Direktori (Ringkas)

```
sistem-ahm/
├── app/
│   ├── Http/Controllers/     # Logika bisnis tiap modul
│   └── Models/                # Eloquent model tiap tabel
├── database/
│   ├── migrations/            # Skema database
│   ├── seeders/                # Data awal (user default)
│   └── schema.sql              # Alternatif skema (import manual via phpMyAdmin)
├── resources/views/
│   ├── layouts/                # Layout utama (sidebar + navbar)
│   ├── auth/                   # Halaman login
│   ├── dashboard/
│   ├── produk/
│   ├── pelanggan/
│   ├── pemasok/
│   ├── penjualan/
│   ├── pembelian/
│   └── pembayaran/
└── routes/web.php             # Semua route aplikasi
```

---

## 🗺️ Alur Penggunaan

1. **Login** menggunakan akun admin/karyawan
2. Tambahkan data **Produk**, **Pelanggan**, dan **Pemasok** terlebih dahulu
3. Buat transaksi **Penjualan** atau **Pembelian** — pilih produk & jumlahnya, stok dan total dihitung otomatis
4. Jika metode pembayaran **tempo**, transaksi berstatus *belum lunas*
5. Catat pelunasan melalui menu **Pembayaran** — status transaksi otomatis berubah menjadi *lunas* saat sisa mencapai 0
6. Pantau ringkasan piutang & hutang melalui **Dashboard**

---

## 🧭 Roadmap

- [ ] Export laporan penjualan & pembelian ke Excel/PDF
- [ ] Grafik tren penjualan bulanan
- [ ] Manajemen data user (tambah/ubah/hapus karyawan) untuk admin
- [ ] Notifikasi jatuh tempo pembayaran

---

## 🤝 Kontribusi

Proyek ini dibuat untuk keperluan Tugas Akhir, namun saran dan masukan tetap terbuka.
Silakan buat *issue* atau *pull request* jika ingin berkontribusi.

---

## 📄 Lisensi

Proyek ini dikembangkan untuk keperluan akademik/Tugas Akhir. Bebas digunakan dan dimodifikasi
untuk pembelajaran, dengan tetap mencantumkan atribusi.

---
