@extends('layouts.app')

@section('title', 'LUDES-MARKET - Platform Pemasaran Digital Produk Lokal BUMDes Moncongloe Lappara')

@section('content')
<!-- Col'Cacchio Inspired Artisanal Hero Section -->
<section class="hero-artisanal">
    <div class="hero-bg-overlay"></div>
    <div class="hero-mosaic-grid">
        <div class="hero-mosaic-item"><img src="{{ asset('images/products/pisang_epe.png') }}" alt="Kuliner Khas Moncongloe"></div>
        <div class="hero-mosaic-item"><img src="{{ asset('images/products/jalangkote.png') }}" alt="Jalangkote Moncongloe"></div>
        <div class="hero-mosaic-item"><img src="{{ asset('images/products/kripik_pisang.png') }}" alt="Oleh-oleh Desa"></div>
    </div>
    
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="hero-eyebrow">
                    <i class="fa-solid fa-crown text-gold me-1"></i> Moncongloe Lappara
                </span>
                <h1 class="hero-title">
                    Cita Rasa & Karya <br>
                    <span class="italic-accent">Artisanal</span> Lokal Desa
                </h1>
                <p class="hero-description">
                    Menghadirkan kelezatan kuliner khas Moncongloe dan produk unggulan UMKM Moncongloe Lappara dengan bahan segar alami, resep otentik, serta pemberdayaan pengrajin lokal.
                </p>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    <a href="{{ route('katalog') }}" class="btn btn-artisanal">
                        <i class="fa-solid fa-utensils"></i> Jelajahi Katalog
                    </a>
                    <a href="#tentang" class="btn btn-artisanal-outline">
                        Tentang Kami
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Badge Highlight -->
    <div class="feature-badge-floating">
        <div class="feature-badge-icon">
            <i class="fa-solid fa-award"></i>
        </div>
        <div>
            <h6 class="text-white mb-0 font-serif font-size-16">100% Produk Asli Desa</h6>
            <small class="text-gold">Langsung dari Mitra UMKM Moncongloe</small>
        </div>
    </div>
</section>

@include('partials.flash')

<!-- Stats Counter Strip -->
<section class="stats-strip py-4">
    <div class="container">
        <div class="row text-center align-items-center">
            <div class="col-6 col-md-4 stat-item">
                <div class="stat-number">{{ $totalProduk }}+</div>
                <div class="stat-label">Produk Terdaftar</div>
            </div>
            <div class="col-6 col-md-4 stat-item">
                <div class="stat-number">{{ $totalUmkm }}+</div>
                <div class="stat-label">Mitra UMKM Aktif</div>
            </div>
            <div class="col-12 col-md-4 stat-item">
                <div class="stat-number">1</div>
                <div class="stat-label">Kawasan Moncongloe Lappara</div>
            </div>
        </div>
    </div>
</section>

<!-- About Section (Col'Cacchio Editorial Showcase) -->
<section class="section-pad" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <span class="section-eyebrow">Warisan & Kualitas Lokal</span>
                <h2 class="section-title">Produk Otentik Desa, Bebas Pengawet, Penuh Kehangatan</h2>
                <div class="border-start border-3 border-warning ps-3 my-3">
                    <p class="fst-italic text-muted mb-0">"Menyatukan cita rasa kuliner tradisional Moncongloe dengan kemudahan pemesanan digital bagi seluruh masyarakat."</p>
                </div>
            </div>
            <div class="col-lg-7">
                <p class="section-subtitle mb-4">
                    LUDES-MARKET hadir sebagai platform pemasaran digital produk lokal BUMDes untuk memperluas akses pasar dan mendorong kemandirian ekonomi Desa Moncongloe Lappara.
                </p>
                
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="feature-badge-icon" style="width:40px;height:40px;font-size:16px;">
                                <i class="fa-solid fa-leaf"></i>
                            </div>
                            <div>
                                <h6 class="font-serif fw-bold mb-1">Bahan Segar Pilihan</h6>
                                <p class="small text-muted mb-0">Diproduksi secara higienis menggunakan bahan lokal berkualitas tinggi.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="feature-badge-icon" style="width:40px;height:40px;font-size:16px;">
                                <i class="fa-solid fa-handshake-angle"></i>
                            </div>
                            <div>
                                <h6 class="font-serif fw-bold mb-1">Pemberdayaan Desa</h6>
                                <p class="small text-muted mb-0">Setiap pembelian Anda berkontribusi langsung pada ekonomi UMKM desa.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section-pad bg-cream-theme" id="umkm">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5 gap-3">
            <div>
                <span class="section-eyebrow">Pilihan Terbaik Minggu Ini</span>
                <h2 class="section-title mb-0">Produk Unggulan <span class="text-gold font-serif fst-italic">Moncongloe</span></h2>
            </div>
            <a href="{{ route('katalog') }}" class="btn btn-artisanal-dark">
                Lihat Seluruh Katalog <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
        
        <div class="row g-4">
            @foreach($produkUnggulan as $p)
            <div class="col-sm-6 col-lg-4">
                <article class="product-card">
                    <div class="product-photo-wrap">
                        <span class="product-badge-tag">
                            <i class="fa-solid fa-fire me-1"></i>Unggulan
                        </span>
                        <a href="{{ route('produk.show', $p) }}">
                            <img src="{{ $p->foto_url }}" alt="{{ $p->nama_produk }}">
                        </a>
                        <span class="product-seller-tag">
                            <i class="fa-solid fa-store me-1"></i>{{ $p->umkm->nama_umkm }}
                        </span>
                    </div>
                    
                    <div class="product-card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="product-category-label">{{ $p->kategori->nama_kategori }}</span>
                            @include('partials.stock', ['produk' => $p])
                        </div>
                        
                        <h5 class="product-title">
                            <a href="{{ route('produk.show', $p) }}">{{ $p->nama_produk }}</a>
                        </h5>
                        
                        <p class="product-description">
                            {{ $p->deskripsi ?? 'Produk makanan dan karya lokal otentik berkualitas dari UMKM Desa Moncongloe Lappara.' }}
                        </p>
                        
                        <div class="product-card-footer">
                            <div>
                                <small class="text-muted d-block font-size-11">Harga</small>
                                <span class="product-price">Rp {{ number_format($p->harga, 0, ',', '.') }}</span>
                            </div>
                            
                            <button class="btn-add-cart" type="button" title="Tambah ke Keranjang" 
                                    onclick="openAddToCartModal('{{ route('cart.add', $p) }}', '{{ addslashes($p->nama_produk) }}', '{{ $p->foto_url }}', {{ $p->harga }}, '{{ addslashes($p->umkm->nama_umkm) }}', {{ $p->stok_jumlah }})" 
                                    @disabled($p->stok_status==='Habis' || $p->stok_jumlah<=0)>
                                <i class="fa-solid fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </article>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How to Order Steps (Col'Cacchio 3-Step Strip) -->
<section class="section-pad bg-dark-theme">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Kemudahan Belanja</span>
            <h2 class="section-title light">Cara Pemesanan Praktis</h2>
            <p class="section-subtitle light mx-auto">Nikmati sajian khas dan produk UMKM Moncongloe Lappara dalam 3 langkah mudah.</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-dark-card border border-secondary border-opacity-25 h-100 text-center">
                    <span class="text-gold font-serif display-4 fw-bold mb-2 d-block">01</span>
                    <h5 class="font-serif fw-bold text-white mb-2">Pilih Produk</h5>
                    <p class="small text-muted leading-relaxed mb-0">Temukan produk kuliner atau kerajinan khas favorit Anda melalui katalog digital kami.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-dark-card border border-secondary border-opacity-25 h-100 text-center">
                    <span class="text-gold font-serif display-4 fw-bold mb-2 d-block">02</span>
                    <h5 class="font-serif fw-bold text-white mb-2">Checkout & Bayar</h5>
                    <p class="small text-muted leading-relaxed mb-0">Masukkan ke keranjang belanja, isi alamat pengiriman, dan selesaikan pembayaran aman.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-4 rounded-4 bg-dark-card border border-secondary border-opacity-25 h-100 text-center">
                    <span class="text-gold font-serif display-4 fw-bold mb-2 d-block">03</span>
                    <h5 class="font-serif fw-bold text-white mb-2">Terima & Nikmati</h5>
                    <p class="small text-muted leading-relaxed mb-0">Pesanan disiapkan langsung oleh UMKM dan siap diantar atau diambil di Kawasan Moncongloe.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Location & Map Section -->
<section class="section-pad" id="lokasi">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <span class="section-eyebrow">Kunjungi Kami</span>
                <h2 class="section-title">Kawasan Kuliner Moncongloe Lappara</h2>
                <p class="section-subtitle">
                    Pusat jajanan kuliner dan pameran produk UMKM lokal Moncongloe Lappara. Nikmati suasana alam yang asri sambil mencicipi hidangan otentik desa kami.
                </p>
                
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="feature-badge-icon" style="width:44px;height:44px;">
                        <i class="fa-solid fa-map-location-dot"></i>
                    </div>
                    <div>
                        <strong class="d-block font-serif">Alamat Lengkap</strong>
                        <small class="text-muted">Desa Moncongloe Lappara, Kec. Moncongloe, Kab. Maros</small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="rounded-4 overflow-hidden shadow-lg border border-2 border-warning">
                    <iframe title="Peta Moncongloe Lappara" src="https://www.google.com/maps?q=Moncongloe%20Lappara%20Sulawesi%20Selatan&output=embed" width="100%" height="380" style="border:0" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
