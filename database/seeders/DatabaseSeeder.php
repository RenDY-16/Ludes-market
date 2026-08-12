<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $hash = Hash::make('password123');

            $users = [
                ['username' => 'admin', 'password' => $hash, 'nama_lengkap' => 'Ketua BUMDes Berkah', 'email' => 'admin@bumdesberkah.id', 'no_hp' => '081234500001', 'role' => 'admin', 'status' => 'aktif'],
                ['username' => 'umkm_jalangkote', 'password' => $hash, 'nama_lengkap' => 'Ibu Sari', 'email' => 'sari.jalangkote@gmail.com', 'no_hp' => '081234500002', 'role' => 'penjual', 'status' => 'aktif'],
                ['username' => 'umkm_pisangepe', 'password' => $hash, 'nama_lengkap' => 'Pak Baso', 'email' => 'baso.pisangepe@gmail.com', 'no_hp' => '081234500003', 'role' => 'penjual', 'status' => 'aktif'],
                ['username' => 'umkm_kripik', 'password' => $hash, 'nama_lengkap' => 'Ibu Nur', 'email' => 'nur.kripik@gmail.com', 'no_hp' => '081234500004', 'role' => 'penjual', 'status' => 'aktif'],
                ['username' => 'umkm_anyaman', 'password' => $hash, 'nama_lengkap' => 'Pak Dg. Tola', 'email' => 'tola.anyaman@gmail.com', 'no_hp' => '081234500005', 'role' => 'penjual', 'status' => 'aktif'],
                ['username' => 'budi_pembeli', 'password' => $hash, 'nama_lengkap' => 'Budi Santoso', 'email' => 'budi@gmail.com', 'no_hp' => '081234500006', 'role' => 'pembeli', 'status' => 'aktif'],
            ];
            foreach ($users as $data) User::create($data);

            foreach (['Kuliner Basah', 'Produk Kering / Oleh-oleh', 'Kerajinan / Kreatif'] as $name) {
                Kategori::create(['nama_kategori' => $name]);
            }

            $umkmData = [
                [2, 'Jalangkote Bu Sari', 'Ibu Sari', 'Kawasan Kuliner Savana Lappara (Savala), Moncongloe Lappara', '081234500002', 'Menjual jalangkote isi sayur dan telur khas Savala, selalu hangat dan renyah.'],
                [3, 'Pisang Epe & Bakso Bakar Pak Baso', 'Pak Baso', 'Kawasan Kuliner Savana Lappara (Savala), Moncongloe Lappara', '081234500003', 'Menyediakan pisang epe dengan saus gula merah dan bakso bakar khas kawasan Savala.'],
                [4, 'Kripik Moncongloe Bu Nur', 'Ibu Nur', 'Dusun Moncongloe Lappara', '081234500004', 'Produsen kripik pisang dan kripik singkong kemasan khas Moncongloe serta kue tradisional.'],
                [5, 'Anyaman Kreatif Dg. Tola', 'Pak Dg. Tola', 'Dusun Moncongloe Lappara', '081234500005', 'Kerajinan tangan anyaman bambu dan suvenir khas desa wisata Moncongloe Lappara.'],
            ];
            foreach ($umkmData as [$userId, $nama, $pemilik, $alamat, $hp, $desc]) {
                Umkm::create(['user_id' => $userId, 'nama_umkm' => $nama, 'pemilik' => $pemilik, 'alamat' => $alamat, 'no_hp' => $hp, 'deskripsi' => $desc, 'status' => 'aktif']);
            }

            $products = [
                [1,1,'Jalangkote Isi Sayur',5000,'Ready',20,'Jalangkote renyah isi sayur wortel dan kentang, cocok untuk camilan sore.','images/products/jalangkote.png'],
                [1,1,'Jalangkote Isi Telur',6000,'Ready',18,'Jalangkote dengan isian telur, disajikan hangat dengan cabai rawit.','images/products/jalangkote.png'],
                [2,1,'Pisang Epe Coklat Keju',15000,'Ready',15,'Pisang epe bakar disiram saus gula merah, coklat, dan keju parut.','images/products/pisang_epe.png'],
                [2,1,'Bakso Bakar',12000,'Ready',16,'Bakso bakar bumbu kacang khas kawasan kuliner Savala, isi 10 tusuk.','images/products/pisang_epe.png'],
                [2,1,'Jus Buah Segar',10000,'Ready',12,'Jus buah segar pilihan mangga, alpukat, atau jeruk tanpa pengawet.','images/products/pisang_epe.png'],
                [3,2,'Kripik Pisang Original',15000,'Ready',25,'Kripik pisang gurih kemasan 250 gram, tanpa bahan pengawet.','images/products/kripik_pisang.png'],
                [3,2,'Kripik Singkong Moncongloe',13000,'Ready',22,'Kripik singkong renyah khas Moncongloe, tersedia rasa original dan pedas.','images/products/kripik_pisang.png'],
                [3,2,'Kue Tradisional Campur',20000,'Pre-Order',10,'Paket kue tradisional dibuat sesuai pesanan.','images/products/kripik_pisang.png'],
                [4,3,'Anyaman Tas Bambu',45000,'Ready',8,'Tas anyaman bambu buatan tangan, cocok untuk suvenir maupun penggunaan harian.',null],
                [4,3,'Suvenir Miniatur Desa Wisata',25000,'Pre-Order',6,'Suvenir miniatur khas desa wisata Moncongloe Lappara, dibuat sesuai pesanan.',null],
            ];
            foreach ($products as [$umkmId,$katId,$nama,$harga,$status,$stok,$desc,$foto]) {
                Produk::create(['umkm_id'=>$umkmId,'kategori_id'=>$katId,'nama_produk'=>$nama,'harga'=>$harga,'stok_status'=>$status,'stok_jumlah'=>$stok,'deskripsi'=>$desc,'foto'=>$foto]);
            }

            Pesanan::create(['pembeli_id'=>6,'produk_id'=>3,'jumlah'=>2,'total_harga'=>30000,'metode_pembayaran'=>'COD','alamat_pengiriman'=>'Moncongloe Lappara','no_hp_pembeli'=>'081234500006','status'=>'Diproses','catatan'=>'Tolong dibungkus terpisah']);
            Pesanan::create(['pembeli_id'=>6,'produk_id'=>6,'jumlah'=>1,'total_harga'=>15000,'metode_pembayaran'=>'Transfer','alamat_pengiriman'=>'Moncongloe Lappara','no_hp_pembeli'=>'081234500006','status'=>'Menunggu']);
        });
    }
}
