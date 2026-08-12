@extends('layouts.app')

@section('title', 'Katalog Produk Artisanal - LUDES-MARKET')

@section('content')
<section class="section-pad">
    <div class="container">
        <!-- Header Banner -->
        <div class="text-center mb-5">
            <span class="section-eyebrow">Pilihan Produk Otentik</span>
            <h1 class="section-title">Katalog Produk <span class="font-serif text-gold fst-italic">LUDES-MARKET</span></h1>
            <p class="section-subtitle mx-auto">
                Temukan aneka pilihan kuliner khas Moncongloe, oleh-oleh tradisional, serta kerajinan karya warga Desa Moncongloe Lappara.
            </p>
        </div>
        
        <!-- Filter Bar with Theme Artisanal Dropdowns -->
        <div class="filter-card-artisanal mb-5">
            <form method="GET" action="{{ route('katalog') }}" id="katalogFilterForm">
                <input type="hidden" name="kategori" id="filterKategoriInput" value="{{ request('kategori') }}">
                <input type="hidden" name="sort" id="filterSortInput" value="{{ request('sort') }}">
                
                <div class="row g-3 align-items-center">
                    <div class="col-lg-5">
                        <div class="position-relative">
                            <i class="fa-solid fa-magnifying-glass position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-artisanal ps-5" placeholder="Cari nama produk atau toko UMKM...">
                        </div>
                    </div>
                    
                    <!-- Custom Kategori Dropdown -->
                    <div class="col-sm-6 col-lg-3">
                        @php
                            $activeKategori = $kategori->firstWhere('id', request('kategori'));
                            $labelKategori = $activeKategori ? $activeKategori->nama_kategori : 'Semua Kategori Produk';
                        @endphp
                        <div class="dropdown custom-artisanal-dropdown">
                            <button class="btn btn-artisanal-dropdown w-100 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="text-truncate me-2">{{ $labelKategori }}</span>
                                <i class="fa-solid fa-chevron-down font-size-12 text-gold"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-artisanal w-100 shadow-lg">
                                <li>
                                    <a class="dropdown-item {{ !request('kategori') ? 'active' : '' }}" href="#" onclick="applyKategoriFilter(''); return false;">
                                        Semua Kategori Produk
                                    </a>
                                </li>
                                @foreach($kategori as $k)
                                    <li>
                                        <a class="dropdown-item {{ request('kategori') == $k->id ? 'active' : '' }}" href="#" onclick="applyKategoriFilter('{{ $k->id }}'); return false;">
                                            {{ $k->nama_kategori }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Custom Sort Dropdown -->
                    <div class="col-sm-6 col-lg-2">
                        @php
                            $sortLabels = [
                                'harga_asc' => 'Harga Termurah',
                                'harga_desc' => 'Harga Tertinggi',
                            ];
                            $labelSort = $sortLabels[request('sort')] ?? 'Terbaru';
                        @endphp
                        <div class="dropdown custom-artisanal-dropdown">
                            <button class="btn btn-artisanal-dropdown w-100 d-flex justify-content-between align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="text-truncate me-2">{{ $labelSort }}</span>
                                <i class="fa-solid fa-chevron-down font-size-12 text-gold"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-artisanal w-100 shadow-lg">
                                <li>
                                    <a class="dropdown-item {{ !request('sort') ? 'active' : '' }}" href="#" onclick="applySortFilter(''); return false;">
                                        Terbaru
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request('sort') === 'harga_asc' ? 'active' : '' }}" href="#" onclick="applySortFilter('harga_asc'); return false;">
                                        Harga Termurah
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item {{ request('sort') === 'harga_desc' ? 'active' : '' }}" href="#" onclick="applySortFilter('harga_desc'); return false;">
                                        Harga Tertinggi
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="col-lg-2">
                        <button class="btn btn-artisanal-dark w-100 py-3" type="submit">
                            <i class="fa-solid fa-filter me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Products Grid -->
        <div class="row g-4">
            @forelse($produk as $p)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <article class="product-card">
                    <div class="product-photo-wrap">
                        <span class="product-badge-tag">
                            <i class="fa-solid fa-star me-1 text-warning"></i>{{ number_format((float)($p->ulasan_avg_rating ?? 0), 1) }}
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
                        
                        <h6 class="product-title font-size-18 mb-2">
                            <a href="{{ route('produk.show', $p) }}" class="text-truncate d-block">{{ $p->nama_produk }}</a>
                        </h6>
                        
                        <div class="product-card-footer mt-3 pt-3">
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
            @empty
            <div class="col-12">
                <div class="text-center py-5 bg-paper rounded-4 border border-light shadow-sm">
                    <div class="feature-badge-icon mx-auto mb-3" style="width:64px;height:64px;font-size:28px;">
                        <i class="fa-solid fa-basket-shopping"></i>
                    </div>
                    <h4 class="font-serif fw-bold mb-2">Produk Tidak Ditemukan</h4>
                    <p class="text-muted mb-4">Coba sesuaikan kata kunci atau filter kategori yang Anda gunakan.</p>
                    <a href="{{ route('katalog') }}" class="btn btn-artisanal-dark">
                        <i class="fa-solid fa-rotate-left me-2"></i>Reset Filter
                    </a>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-5">
            {{ $produk->links() }}
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function applyKategoriFilter(val) {
    document.getElementById('filterKategoriInput').value = val;
    document.getElementById('katalogFilterForm').submit();
}
function applySortFilter(val) {
    document.getElementById('filterSortInput').value = val;
    document.getElementById('katalogFilterForm').submit();
}
</script>
@endpush
