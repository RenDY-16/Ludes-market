@extends('layouts.app')

@section('title', $produk->nama_produk . ' - LUDES-MARKET')

@section('content')
<section class="section-pad">
    <div class="container">
        <!-- Breadcrumb / Back Link -->
        <div class="mb-4">
            <a href="{{ route('katalog') }}" class="text-gold font-size-13 fw-bold text-uppercase tracking-wider">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Katalog
            </a>
        </div>
        
        <div class="row g-5 align-items-start">
            <!-- Product Photo Column -->
            <div class="col-lg-6">
                <div class="position-relative rounded-4 overflow-hidden shadow-lg border border-light">
                    <span class="product-badge-tag">
                        <i class="fa-solid fa-layer-group me-1"></i>{{ $produk->kategori->nama_kategori }}
                    </span>
                    <img src="{{ $produk->foto_url }}" class="product-main-photo" alt="{{ $produk->nama_produk }}">
                </div>
            </div>
            
            <!-- Product Info Column -->
            <div class="col-lg-6">
                <span class="section-eyebrow">{{ $produk->kategori->nama_kategori }}</span>
                <h1 class="section-title mb-3">{{ $produk->nama_produk }}</h1>
                
                <div class="d-flex align-items-center gap-3 mb-4">
                    @include('partials.stock', ['produk' => $produk])
                    <div class="text-warning small fw-bold">
                        <i class="fa-solid fa-star"></i> {{ number_format($averageRating, 1) }}
                        <span class="text-muted fw-normal ms-1">({{ $produk->ulasan->count() }} Ulasan)</span>
                    </div>
                </div>
                
                <div class="mb-4">
                    <small class="text-muted d-block text-uppercase tracking-wider font-size-12">Harga Resmi</small>
                    <span class="product-price fs-1 text-gold">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
                </div>
                
                <p class="text-muted leading-relaxed mb-4">
                    {{ $produk->deskripsi ?? 'Produk unggulan kuliner dan olahan lokal Desa Moncongloe Lappara, dibuat dengan higienis dan bahan-bahan pilihan terbaik.' }}
                </p>
                
                <!-- Seller / UMKM Details Card -->
                <div class="p-3 bg-paper rounded-4 border border-light shadow-sm mb-4">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="feature-badge-icon" style="width:42px;height:42px;font-size:16px;">
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div>
                            <h6 class="font-serif fw-bold mb-0">{{ $produk->umkm->nama_umkm }}</h6>
                            <small class="text-muted"><i class="fa-solid fa-user me-1"></i>Pemilik: {{ $produk->umkm->pemilik }}</small>
                        </div>
                    </div>
                    <div class="row g-2 pt-2 border-top border-light small text-muted">
                        <div class="col-6"><i class="fa-solid fa-cubes me-1"></i>Stok: <strong>{{ $produk->stok_jumlah }} unit</strong></div>
                        <div class="col-6"><i class="fa-solid fa-location-dot me-1"></i>{{ $produk->umkm->alamat ?: 'Moncongloe Lappara' }}</div>
                    </div>
                </div>
                
                <!-- Add to Cart Form -->
                @if($produk->stok_status !== 'Habis' && $produk->stok_jumlah > 0)
                <form method="POST" action="{{ route('cart.add', $produk) }}" class="d-flex gap-3 align-items-center">
                    @csrf
                    <div class="position-relative" style="width: 120px;">
                        <input type="number" name="jumlah" min="1" max="{{ $produk->stok_jumlah }}" value="1" class="form-control form-control-artisanal text-center fw-bold fs-5">
                    </div>
                    <button class="btn btn-artisanal flex-grow-1 py-3" type="submit">
                        <i class="fa-solid fa-basket-shopping me-2"></i>Tambah ke Keranjang
                    </button>
                </form>
                @else
                <div class="alert alert-secondary rounded-4 border-0 p-3 text-center">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>Maaf, stok produk ini sedang tidak tersedia.
                </div>
                @endif
            </div>
        </div>
        
        <!-- Buyer Reviews Section -->
        <div class="mt-5 pt-5 border-top border-light">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <span class="section-eyebrow">Ulasan Pembeli</span>
                    <h3 class="font-serif fw-bold mb-0">Pengalaman Pelanggan</h3>
                </div>
                <div class="text-warning fs-5 fw-bold">
                    <i class="fa-solid fa-star"></i> {{ number_format($averageRating, 1) }} / 5.0
                </div>
            </div>
            
            <div class="row g-3">
                @forelse($produk->ulasan as $review)
                <div class="col-md-6">
                    <div class="p-4 bg-paper rounded-4 border border-light shadow-sm h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong class="font-serif">{{ $review->pembeli->nama_lengkap ?? 'Pembeli BUMDes' }}</strong>
                            <div class="text-warning small">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-muted small mb-0 leading-relaxed">{{ $review->komentar }}</p>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4 text-muted">
                    <i class="fa-regular fa-comment-dots fa-2x mb-2 d-block"></i>
                    Belum ada ulasan untuk produk ini. Jadilah yang pertama memberikan ulasan!
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection
