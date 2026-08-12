<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('username', 50)->unique();
            $table->string('password');
            $table->string('nama_lengkap', 100);
            $table->string('email', 100)->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->enum('role', ['admin', 'penjual', 'pembeli'])->default('pembeli');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->rememberToken();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100);
        });

        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_umkm', 150);
            $table->string('pemilik', 100);
            $table->string('alamat')->nullable();
            $table->string('no_hp', 20)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori');
            $table->string('nama_produk', 150);
            $table->decimal('harga', 10, 2)->default(0);
            $table->enum('stok_status', ['Ready', 'Pre-Order', 'Habis'])->default('Ready');
            $table->unsignedInteger('stok_jumlah')->default(10);
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembeli_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->unsignedInteger('jumlah')->default(1);
            $table->decimal('total_harga', 10, 2)->default(0);
            $table->enum('metode_pembayaran', ['COD', 'Transfer', 'QRIS', 'Savala'])->default('COD');
            $table->string('bukti_pembayaran')->nullable();
            $table->string('alamat_pengiriman')->nullable();
            $table->string('no_hp_pembeli', 20)->nullable();
            $table->enum('status', ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'])->default('Menunggu');
            $table->string('catatan')->nullable();
            $table->timestamp('tanggal_pesan')->useCurrent();
        });

        Schema::create('ulasan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique()->constrained('pesanan')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->foreignId('pembeli_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->text('komentar')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('aktivitas');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
        Schema::dropIfExists('ulasan');
        Schema::dropIfExists('pesanan');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('umkm');
        Schema::dropIfExists('kategori');
        Schema::dropIfExists('users');
    }
};
