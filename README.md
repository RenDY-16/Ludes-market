# BUMDes Berkah - Laravel Edition

Konversi penuh aplikasi **Sistem Informasi Pemasaran Produk Lokal BUMDes Berkah Desa Moncongloe Lappara** dari PHP Native + PDO ke **Laravel 12**.

Tema antarmuka publik dirombak mengikuti referensi visual restoran yang diberikan: navbar hitam minimalis, menu putih aktif, hero fotografi berbentuk mosaic, tipografi display besar, tombol hitam-putih, dan katalog berbasis kartu foto. Identitas merek tetap BUMDes Berkah dan seluruh gambar hero menggunakan aset produk dari project awal.

## Fitur yang dipertahankan dari project awal

### Publik
- Landing page profil BUMDes, statistik singkat, visi/tujuan, lokasi Google Maps.
- Katalog produk dengan pencarian, filter kategori, dan sorting harga.
- Detail produk, stok, UMKM produsen, rating, dan ulasan.
- Keranjang belanja berbasis session.
- Registrasi sebagai pembeli atau mitra UMKM.

### Pembeli
- Checkout multi-item.
- Metode pembayaran: COD, Transfer, QRIS, dan Ambil Mandiri di Savala.
- Stok berkurang secara transaksional saat checkout.
- Riwayat pesanan dan status transaksi.
- Pembatalan pesanan selama status masih `Menunggu`.
- Upload bukti pembayaran Transfer/QRIS.
- Cetak nota pesanan.
- Rating 1-5 dan ulasan setelah pesanan selesai.

### Penjual / Mitra UMKM
- Dashboard omzet, produk, jumlah pesanan, dan pesanan menunggu.
- Grafik status pesanan.
- Kelola profil UMKM.
- CRUD produk milik sendiri.
- Pencarian dan filter produk sendiri.
- Kelola status pesanan khusus produk milik sendiri.
- Laporan penjualan per rentang tanggal.
- Export laporan CSV.

### Admin
- Dashboard total omzet, produk, UMKM, pesanan, dan pesanan menunggu.
- Grafik status pesanan dan Top 5 omzet UMKM.
- CRUD UMKM serta pembuatan akun penjual otomatis.
- CRUD seluruh produk.
- Kelola status seluruh pesanan.
- Laporan penjualan berdasarkan tanggal dan export CSV.
- Manajemen pengguna aktif/nonaktif.
- Audit log aktivitas sistem.

## Struktur utama

```text
app/
  Http/Controllers/       Controller publik, auth, cart, checkout, pembeli, admin, penjual
  Http/Middleware/        Middleware role
  Models/                 Model Eloquent
  Services/               Activity logger

database/
  migrations/             Struktur database Laravel
  seeders/                Data demo
  dumps/                   SQL dump siap import
public/
  css/app.css              Tema baru
  images/                  Aset produk project awal
resources/views/           Blade templates
routes/web.php             Seluruh route aplikasi
```

## Persyaratan

- PHP 8.2 atau lebih baru
- Composer
- MySQL / MariaDB
- Ekstensi PHP umum Laravel seperti OpenSSL, PDO, Mbstring, Tokenizer, XML, Ctype, JSON, dan Fileinfo

## Instalasi dengan migration + seeder

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Buat database kosong bernama `db_bumdes_berkah`, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_bumdes_berkah
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Alternatif instalasi memakai SQL dump

Import file berikut melalui phpMyAdmin atau MySQL client:

```text
database/dumps/db_bumdes_berkah_laravel.sql
```

Setelah import:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan serve
```

Jangan menjalankan `migrate --seed` lagi jika database sudah diisi melalui dump.

## Akun demo

Password semua akun: `password123`

| Role | Username |
|---|---|
| Admin | `admin` |
| Penjual | `umkm_jalangkote` |
| Penjual | `umkm_pisangepe` |
| Penjual | `umkm_kripik` |
| Penjual | `umkm_anyaman` |
| Pembeli | `budi_pembeli` |

## Catatan deploy XAMPP / Laragon

Untuk Laravel, document root idealnya mengarah ke folder `public/`, bukan root project. Jika memakai Apache VirtualHost, arahkan `DocumentRoot` ke:

```text
/path/ke/bumdes_berkah_laravel/public
```

Pastikan `mod_rewrite` aktif dan `AllowOverride All` diizinkan agar `public/.htaccess` bekerja.

## Keamanan dan perubahan teknis

- CSRF menggunakan middleware Laravel pada seluruh form mutasi.
- Password memakai hashing Laravel.
- Validasi file gambar maksimum 2 MB untuk JPG, PNG, dan WEBP.
- Kontrol akses memakai middleware role `admin`, `penjual`, dan `pembeli`.
- Penjual hanya dapat memodifikasi produk dan pesanan yang terkait dengan UMKM miliknya.
- Checkout memakai transaction dan row lock untuk mengurangi risiko overselling stok.
- Audit log tetap dipertahankan.

Dokumen README dari source PHP Native disimpan pada `docs/README_SOURCE_NATIVE.md` untuk referensi perbandingan.
