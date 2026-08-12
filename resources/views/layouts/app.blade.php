<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'LUDES-MARKET - Moncongloe Lappara')</title>
    <meta name="description" content="Platform Pemasaran Digital Produk Lokal BUMDes untuk Memperluas Akses Pasar dan Mendorong Kemandirian Ekonomi Desa Moncongloe Lappara">
    
    <!-- Google Fonts: Playfair Display, Outfit, Montserrat -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 & FontAwesome Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Custom Col'Cacchio Inspired Styles -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

<!-- Glassmorphic Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-food fixed-top">
    <div class="container-fluid px-lg-5">
        <a class="navbar-brand brand-lockup" href="{{ route('home') }}">
            <span class="brand-mark">LM</span>
            <span>
                <span class="brand-name d-block">LUDES-MARKET</span>
                <span class="brand-sub d-block"><i class="fa-solid fa-location-dot me-1"></i>Moncongloe Lappara</span>
            </span>
        </a>
        
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa-solid fa-bars text-gold font-size-20"></i>
        </button>
        
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('katalog','produk.show') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog Produk</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#umkm">Mitra UMKM</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#tentang">Tentang Moncongloe</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kontak">Kontak</a></li>
                
                <!-- Floating Cart Pill -->
                <li class="nav-item ms-lg-3 my-2 my-lg-0">
                    @php
                        $cartCount = collect(session('cart', []))->sum('jumlah');
                    @endphp
                    <a class="nav-cart-pill" href="{{ route('cart.index') }}" title="Lihat Keranjang Belanja">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <span>Keranjang</span>
                        @if($cartCount > 0)
                            <span class="cart-badge-count">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                
                <!-- User Auth Dropdown -->
                @guest
                    <li class="nav-item ms-lg-2"><a class="nav-link text-white fw-bold" href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket me-1"></i>Masuk</a></li>
                    <li class="nav-item"><a class="btn btn-artisanal btn-sm px-3 py-2 text-dark ms-lg-1" href="{{ route('register') }}">Daftar</a></li>
                @else
                    @php
                        $dash = auth()->user()->role === 'admin' ? route('admin.dashboard') : (auth()->user()->role === 'penjual' ? route('seller.dashboard') : route('buyer.dashboard'));
                    @endphp
                    <li class="nav-item dropdown ms-lg-2">
                        <a class="nav-link dropdown-toggle text-gold d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-circle-user fa-lg"></i>
                            <span class="d-none d-lg-inline">{{ auth()->user()->nama_lengkap }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <div class="px-3 py-2">
                                    <strong class="d-block text-gold">{{ auth()->user()->nama_lengkap }}</strong>
                                    <span class="role-badge-gold">{{ ucfirst(auth()->user()->role) }}</span>
                                </div>
                            </li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item" href="{{ $dash }}"><i class="fa-solid fa-gauge me-2 text-gold"></i>Dashboard</a></li>
                            @if(auth()->user()->role === 'pembeli')
                                <li><a class="dropdown-item" href="{{ route('buyer.profile') }}"><i class="fa-solid fa-user-pen me-2 text-gold"></i>Edit Profil</a></li>
                            @elseif(auth()->user()->role === 'penjual')
                                <li><a class="dropdown-item" href="{{ route('seller.profile') }}"><i class="fa-solid fa-user-pen me-2 text-gold"></i>Edit Profil UMKM</a></li>
                            @endif
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">
                                        <i class="fa-solid fa-right-from-bracket me-2"></i>Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- System Flash Alerts -->
@include('partials.flash')

<!-- Main Page Body Content -->
<main>
    @yield('content')
</main>

<!-- Add to Cart Quantity Popup Modal -->
<div class="modal fade" id="addToCartModal" tabindex="-1" aria-labelledby="addToCartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark-theme border-secondary rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-secondary pb-3">
                <h5 class="modal-title font-serif text-gold fw-bold" id="addToCartModalLabel">
                    <i class="fa-solid fa-basket-shopping me-2"></i>Tambah ke Keranjang
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="addToCartModalForm" method="POST" action="">
                @csrf
                <div class="modal-body p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <img id="modalProductFoto" src="" alt="Produk" class="rounded-3 object-fit-cover" style="width:80px;height:80px;border:1px solid rgba(196,154,69,0.4);">
                        <div>
                            <span id="modalProductUmkm" class="small text-gold text-uppercase fw-bold tracking-wider d-block">UMKM</span>
                            <h6 id="modalProductNama" class="font-serif fw-bold text-white mb-1 fs-5">Nama Produk</h6>
                            <span id="modalProductHargaText" class="text-white-50 font-size-14 fw-semibold">Rp 0</span>
                        </div>
                    </div>
                    
                    <div class="bg-dark-surface p-3 rounded-3 border border-secondary mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-white-50">Stok Tersedia:</span>
                            <span id="modalProductStokBadge" class="badge bg-gold text-dark fw-bold">Tersedia</span>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-white">Jumlah Pesanan:</span>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-outline-warning btn-sm rounded-circle" style="width:36px;height:36px;padding:0;" onclick="adjustModalQty(-1)">
                                    <i class="fa-solid fa-minus"></i>
                                </button>
                                <input type="number" name="jumlah" id="modalQtyInput" class="form-control form-control-artisanal text-center fw-bold text-gold" style="width:70px;" value="1" min="1" onchange="validateModalQty()">
                                <button type="button" class="btn btn-outline-warning btn-sm rounded-circle" style="width:36px;height:36px;padding:0;" onclick="adjustModalQty(1)">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary">
                        <span class="text-white-50 font-size-14">Subtotal Produk:</span>
                        <strong id="modalSubtotalText" class="text-gold fs-4 font-serif">Rp 0</strong>
                    </div>
                </div>
                
                <div class="modal-footer border-secondary pt-3 px-4 pb-4">
                    <button type="button" class="btn btn-artisanal-outline btn-sm px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-artisanal btn-sm px-4">
                        <i class="fa-solid fa-cart-plus me-1"></i> Konfirmasi Pesan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Artisanal Footer -->
<footer class="footer-artisanal" id="kontak">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="brand-mark" style="width:48px;height:48px;font-size:20px;">LM</span>
                    <div>
                        <h5 class="footer-brand-title mb-0">LUDES-MARKET</h5>
                        <small class="text-gold text-uppercase tracking-widest fw-bold">Moncongloe Lappara</small>
                    </div>
                </div>
                <p class="small leading-relaxed mb-4 text-white-50">
                    Platform Pemasaran Digital Produk Lokal BUMDes untuk Memperluas Akses Pasar dan Mendorong Kemandirian Ekonomi Desa Moncongloe Lappara.
                </p>
                <div class="d-flex gap-3 text-gold fs-5">
                    <a href="#" class="text-gold"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" class="text-gold"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" class="text-gold"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="#" class="text-gold"><i class="fa-solid fa-envelope"></i></a>
                </div>
            </div>
            
            <div class="col-6 col-lg-2">
                <h6 class="footer-col-title">Navigasi</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('katalog') }}">Katalog Produk</a></li>
                    <li><a href="{{ route('home') }}#umkm">Mitra UMKM</a></li>
                    <li><a href="{{ route('home') }}#tentang">Tentang Moncongloe</a></li>
                    <li><a href="{{ route('cart.index') }}">Keranjang Belanja</a></li>
                </ul>
            </div>
            
            <div class="col-6 col-lg-3">
                <h6 class="footer-col-title">Kawasan Moncongloe</h6>
                <p class="small text-white-50 mb-2">
                    <i class="fa-solid fa-location-dot text-gold me-2"></i>Kawasan Kuliner Moncongloe Lappara
                </p>
                <p class="small text-white-50 mb-3">
                    Desa Moncongloe Lappara, Kec. Moncongloe, Kab. Maros, Sulawesi Selatan.
                </p>
                <p class="small text-gold mb-0">
                    <i class="fa-solid fa-clock me-2"></i>Buka Setiap Hari: 08.00 - 22.00 WITA
                </p>
            </div>
            
            <div class="col-lg-3">
                <h6 class="footer-col-title">Hubungi Kami</h6>
                <p class="small text-white-50 mb-2">
                    <i class="fa-solid fa-phone text-gold me-2"></i>0812-3450-0001
                </p>
                <p class="small text-white-50 mb-3">
                    <i class="fa-solid fa-envelope text-gold me-2"></i>admin@bumdesberkah.id
                </p>
                <a href="{{ route('katalog') }}" class="btn btn-artisanal btn-sm w-100 mt-2">
                    <i class="fa-solid fa-utensils me-2"></i>Pesan Sekarang
                </a>
            </div>
        </div>
        
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="mb-0 text-white-50">© {{ date('Y') }} LUDES-MARKET Moncongloe Lappara. All rights reserved.</p>
            <p class="mb-0 text-gold small"><i class="fa-solid fa-heart text-danger me-1"></i>Bangga Buatan Desa Moncongloe Lappara</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
let currentProductPrice = 0;
let currentMaxStock = 1;

function openAddToCartModal(actionUrl, nama, foto, harga, umkm, maxStok) {
    currentProductPrice = parseFloat(harga) || 0;
    currentMaxStock = parseInt(maxStok) || 1;
    
    document.getElementById('addToCartModalForm').action = actionUrl;
    document.getElementById('modalProductNama').textContent = nama;
    document.getElementById('modalProductFoto').src = foto;
    document.getElementById('modalProductUmkm').textContent = umkm;
    document.getElementById('modalProductHargaText').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(harga);
    
    const stokBadge = document.getElementById('modalProductStokBadge');
    stokBadge.textContent = maxStok + ' Pcs Tersedia';
    
    const qtyInput = document.getElementById('modalQtyInput');
    qtyInput.value = 1;
    qtyInput.max = currentMaxStock;
    
    updateModalSubtotal();
    
    const modalEl = document.getElementById('addToCartModal');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}

function adjustModalQty(delta) {
    const qtyInput = document.getElementById('modalQtyInput');
    let currentVal = parseInt(qtyInput.value) || 1;
    let newVal = currentVal + delta;
    
    if (newVal < 1) newVal = 1;
    if (newVal > currentMaxStock) newVal = currentMaxStock;
    
    qtyInput.value = newVal;
    updateModalSubtotal();
}

function validateModalQty() {
    const qtyInput = document.getElementById('modalQtyInput');
    let val = parseInt(qtyInput.value) || 1;
    if (val < 1) val = 1;
    if (val > currentMaxStock) val = currentMaxStock;
    qtyInput.value = val;
    updateModalSubtotal();
}

function updateModalSubtotal() {
    const qtyInput = document.getElementById('modalQtyInput');
    let qty = parseInt(qtyInput.value) || 1;
    let total = currentProductPrice * qty;
    document.getElementById('modalSubtotalText').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
}
</script>

@stack('scripts')
</body>
</html>
