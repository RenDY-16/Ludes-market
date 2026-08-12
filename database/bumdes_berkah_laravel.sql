-- =========================================================
-- DATABASE DUMP - BUMDes Berkah Laravel Edition
-- Database: db_bumdes_berkah
-- Demo password seluruh akun: password123
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_bumdes_berkah CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_bumdes_berkah;
SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS log_aktivitas;
DROP TABLE IF EXISTS ulasan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS umkm;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) DEFAULT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    role ENUM('admin','penjual','pembeli') NOT NULL DEFAULT 'pembeli',
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    remember_token VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE umkm (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    nama_umkm VARCHAR(150) NOT NULL,
    pemilik VARCHAR(100) NOT NULL,
    alamat VARCHAR(255) DEFAULT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    deskripsi TEXT,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_umkm_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE produk (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    umkm_id BIGINT UNSIGNED NOT NULL,
    kategori_id BIGINT UNSIGNED NOT NULL,
    nama_produk VARCHAR(150) NOT NULL,
    harga DECIMAL(10,2) NOT NULL DEFAULT 0,
    stok_status ENUM('Ready','Pre-Order','Habis') NOT NULL DEFAULT 'Ready',
    stok_jumlah INT UNSIGNED NOT NULL DEFAULT 10,
    deskripsi TEXT,
    foto VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_produk_umkm FOREIGN KEY (umkm_id) REFERENCES umkm(id) ON DELETE CASCADE,
    CONSTRAINT fk_produk_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id)
) ENGINE=InnoDB;

CREATE TABLE pesanan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pembeli_id BIGINT UNSIGNED NOT NULL,
    produk_id BIGINT UNSIGNED NOT NULL,
    jumlah INT UNSIGNED NOT NULL DEFAULT 1,
    total_harga DECIMAL(10,2) NOT NULL DEFAULT 0,
    metode_pembayaran ENUM('COD','Transfer','QRIS','Savala') NOT NULL DEFAULT 'COD',
    bukti_pembayaran VARCHAR(255) DEFAULT NULL,
    alamat_pengiriman VARCHAR(255) DEFAULT NULL,
    no_hp_pembeli VARCHAR(20) DEFAULT NULL,
    status ENUM('Menunggu','Diproses','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
    catatan VARCHAR(255) DEFAULT NULL,
    tanggal_pesan TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_pesanan_pembeli FOREIGN KEY (pembeli_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_pesanan_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE ulasan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pesanan_id BIGINT UNSIGNED NOT NULL UNIQUE,
    produk_id BIGINT UNSIGNED NOT NULL,
    pembeli_id BIGINT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL DEFAULT 5,
    komentar TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_ulasan_pesanan FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    CONSTRAINT fk_ulasan_produk FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    CONSTRAINT fk_ulasan_pembeli FOREIGN KEY (pembeli_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE log_aktivitas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED DEFAULT NULL,
    aktivitas VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_log_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO users (id,username,password,nama_lengkap,email,no_hp,role,status) VALUES
(1,'admin','$2y$10$QlBk6K6dbivaUD6Woik12.UvfuxLTz0JCmIhAERQhTYlGNa2h11A2','Ketua BUMDes Berkah','admin@bumdesberkah.id','081234500001','admin','aktif'),
(2,'umkm_jalangkote','$2y$10$QlBk6K6dbivaUD6Woik12.UvfuxLTz0JCmIhAERQhTYlGNa2h11A2','Ibu Sari','sari.jalangkote@gmail.com','081234500002','penjual','aktif'),
(3,'umkm_pisangepe','$2y$10$QlBk6K6dbivaUD6Woik12.UvfuxLTz0JCmIhAERQhTYlGNa2h11A2','Pak Baso','baso.pisangepe@gmail.com','081234500003','penjual','aktif'),
(4,'umkm_kripik','$2y$10$QlBk6K6dbivaUD6Woik12.UvfuxLTz0JCmIhAERQhTYlGNa2h11A2','Ibu Nur','nur.kripik@gmail.com','081234500004','penjual','aktif'),
(5,'umkm_anyaman','$2y$10$QlBk6K6dbivaUD6Woik12.UvfuxLTz0JCmIhAERQhTYlGNa2h11A2','Pak Dg. Tola','tola.anyaman@gmail.com','081234500005','penjual','aktif'),
(6,'budi_pembeli','$2y$10$QlBk6K6dbivaUD6Woik12.UvfuxLTz0JCmIhAERQhTYlGNa2h11A2','Budi Santoso','budi@gmail.com','081234500006','pembeli','aktif');

INSERT INTO kategori (id,nama_kategori) VALUES
(1,'Kuliner Basah'),(2,'Produk Kering / Oleh-oleh'),(3,'Kerajinan / Kreatif');

INSERT INTO umkm (id,user_id,nama_umkm,pemilik,alamat,no_hp,deskripsi,status) VALUES
(1,2,'Jalangkote Bu Sari','Ibu Sari','Kawasan Kuliner Savana Lappara (Savala), Moncongloe Lappara','081234500002','Menjual jalangkote isi sayur dan telur khas Savala, selalu hangat dan renyah.','aktif'),
(2,3,'Pisang Epe & Bakso Bakar Pak Baso','Pak Baso','Kawasan Kuliner Savana Lappara (Savala), Moncongloe Lappara','081234500003','Menyediakan pisang epe dengan saus gula merah dan bakso bakar khas kawasan Savala.','aktif'),
(3,4,'Kripik Moncongloe Bu Nur','Ibu Nur','Dusun Moncongloe Lappara','081234500004','Produsen kripik pisang dan kripik singkong kemasan khas Moncongloe serta kue tradisional.','aktif'),
(4,5,'Anyaman Kreatif Dg. Tola','Pak Dg. Tola','Dusun Moncongloe Lappara','081234500005','Kerajinan tangan anyaman bambu dan suvenir khas desa wisata Moncongloe Lappara.','aktif');

INSERT INTO produk (id,umkm_id,kategori_id,nama_produk,harga,stok_status,stok_jumlah,deskripsi,foto) VALUES
(1,1,1,'Jalangkote Isi Sayur',5000,'Ready',20,'Jalangkote renyah isi sayur wortel dan kentang, cocok untuk camilan sore.','images/products/jalangkote.png'),
(2,1,1,'Jalangkote Isi Telur',6000,'Ready',18,'Jalangkote dengan isian telur, disajikan hangat dengan cabai rawit.','images/products/jalangkote.png'),
(3,2,1,'Pisang Epe Coklat Keju',15000,'Ready',15,'Pisang epe bakar disiram saus gula merah, coklat, dan keju parut.','images/products/pisang_epe.png'),
(4,2,1,'Bakso Bakar',12000,'Ready',16,'Bakso bakar bumbu kacang khas kawasan kuliner Savala, isi 10 tusuk.','images/products/pisang_epe.png'),
(5,2,1,'Jus Buah Segar',10000,'Ready',12,'Jus buah segar pilihan mangga, alpukat, atau jeruk tanpa pengawet.','images/products/pisang_epe.png'),
(6,3,2,'Kripik Pisang Original',15000,'Ready',25,'Kripik pisang gurih kemasan 250 gram, tanpa bahan pengawet.','images/products/kripik_pisang.png'),
(7,3,2,'Kripik Singkong Moncongloe',13000,'Ready',22,'Kripik singkong renyah khas Moncongloe, tersedia rasa original dan pedas.','images/products/kripik_pisang.png'),
(8,3,2,'Kue Tradisional Campur',20000,'Pre-Order',10,'Paket kue tradisional dibuat sesuai pesanan.','images/products/kripik_pisang.png'),
(9,4,3,'Anyaman Tas Bambu',45000,'Ready',8,'Tas anyaman bambu buatan tangan, cocok untuk suvenir maupun penggunaan harian.',NULL),
(10,4,3,'Suvenir Miniatur Desa Wisata',25000,'Pre-Order',6,'Suvenir miniatur khas desa wisata Moncongloe Lappara, dibuat sesuai pesanan.',NULL);

INSERT INTO pesanan (id,pembeli_id,produk_id,jumlah,total_harga,metode_pembayaran,alamat_pengiriman,no_hp_pembeli,status,catatan) VALUES
(1,6,3,2,30000,'COD','Moncongloe Lappara','081234500006','Diproses','Tolong dibungkus terpisah'),
(2,6,6,1,15000,'Transfer','Moncongloe Lappara','081234500006','Menunggu',NULL);

SET FOREIGN_KEY_CHECKS=1;
