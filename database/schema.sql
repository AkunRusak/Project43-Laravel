-- Skema database Sistem Informasi Penjualan dan Pembelian Kelapa Kopyor (AHM)
-- Bisa diimport langsung ke phpMyAdmin jika tidak ingin memakai `php artisan migrate`.

CREATE DATABASE IF NOT EXISTS sistem_ahm;
USE sistem_ahm;

CREATE TABLE users (
  id_user INT AUTO_INCREMENT PRIMARY KEY,
  nama_user VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(225) NOT NULL,
  level ENUM('admin','karyawan') NOT NULL DEFAULT 'karyawan',
  remember_token VARCHAR(100) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama_pelanggan VARCHAR(100) NOT NULL,
  alamat TEXT NULL,
  no_telepon VARCHAR(20) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE pemasok (
  id_pemasok INT AUTO_INCREMENT PRIMARY KEY,
  nama_pemasok VARCHAR(100) NOT NULL,
  alamat TEXT NULL,
  no_telepon VARCHAR(20) NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE produk (
  id_produk INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(100) NOT NULL,
  harga_satuan DECIMAL(15,2) NOT NULL DEFAULT 0,
  stok INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

CREATE TABLE transaksi_penjualan (
  id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  id_pelanggan INT NOT NULL,
  tanggal_penjualan DATE NOT NULL,
  total DECIMAL(15,2) NOT NULL DEFAULT 0,
  jenis_pembayaran ENUM('tunai','tempo') NOT NULL,
  status_pembayaran ENUM('lunas','belum') NOT NULL DEFAULT 'belum',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (id_user) REFERENCES users(id_user),
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

CREATE TABLE detail_penjualan (
  id_detail_penjualan INT AUTO_INCREMENT PRIMARY KEY,
  id_penjualan INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (id_penjualan) REFERENCES transaksi_penjualan(id_penjualan) ON DELETE CASCADE,
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

CREATE TABLE transaksi_pembelian (
  id_pembelian INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT NOT NULL,
  id_pemasok INT NOT NULL,
  tanggal_pembelian DATE NOT NULL,
  total DECIMAL(15,2) NOT NULL DEFAULT 0,
  jenis_pembayaran ENUM('tunai','tempo') NOT NULL,
  status_pembayaran ENUM('lunas','belum') NOT NULL DEFAULT 'belum',
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (id_user) REFERENCES users(id_user),
  FOREIGN KEY (id_pemasok) REFERENCES pemasok(id_pemasok)
);

CREATE TABLE detail_pembelian (
  id_detail_pembelian INT AUTO_INCREMENT PRIMARY KEY,
  id_pembelian INT NOT NULL,
  id_produk INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal DECIMAL(15,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL,
  FOREIGN KEY (id_pembelian) REFERENCES transaksi_pembelian(id_pembelian) ON DELETE CASCADE,
  FOREIGN KEY (id_produk) REFERENCES produk(id_produk)
);

CREATE TABLE pembayaran (
  id_pembayaran INT AUTO_INCREMENT PRIMARY KEY,
  id_transaksi INT NOT NULL,
  jenis_transaksi ENUM('penjualan','pembelian') NOT NULL,
  tanggal_pembayaran DATE NOT NULL,
  jumlah_bayar DECIMAL(15,2) NOT NULL DEFAULT 0,
  sisa_pembayaran DECIMAL(15,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

-- User default (password akan di-hash otomatis oleh Laravel seeder, ini hanya contoh referensi)
-- admin / admin123
-- karyawan / karyawan123
