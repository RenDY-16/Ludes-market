@php
    $isAdmin = auth()->user()->role === 'admin';
@endphp
<aside class="panel-sidebar">
    <div class="panel-title">{{ $isAdmin ? 'Panel Admin' : 'Panel Penjual' }}</div>
    @if($isAdmin)
        <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a class="{{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}" href="{{ route('admin.umkm.index') }}"><i class="fa-solid fa-store"></i> Data UMKM</a>
        <a class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="fa-solid fa-box"></i> Katalog Produk</a>
        <a class="{{ request()->routeIs('admin.orders*') ? 'active' : '' }}" href="{{ route('admin.orders') }}"><i class="fa-solid fa-bag-shopping"></i> Semua Pesanan</a>
        <a class="{{ request()->routeIs('admin.report*') ? 'active' : '' }}" href="{{ route('admin.report') }}"><i class="fa-solid fa-chart-line"></i> Laporan</a>
        <a class="{{ request()->routeIs('admin.logs*') ? 'active' : '' }}" href="{{ route('admin.logs') }}"><i class="fa-solid fa-clock-rotate-left"></i> Log Aktivitas</a>
        <a class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="fa-solid fa-users"></i> Pengguna</a>
    @else
        <a class="{{ request()->routeIs('seller.dashboard') ? 'active' : '' }}" href="{{ route('seller.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a class="{{ request()->routeIs('seller.products*') ? 'active' : '' }}" href="{{ route('seller.products') }}"><i class="fa-solid fa-box"></i> Produk Saya</a>
        <a class="{{ request()->routeIs('seller.orders*') ? 'active' : '' }}" href="{{ route('seller.orders') }}"><i class="fa-solid fa-bag-shopping"></i> Pesanan Masuk</a>
        <a class="{{ request()->routeIs('seller.report*') ? 'active' : '' }}" href="{{ route('seller.report') }}"><i class="fa-solid fa-chart-line"></i> Laporan Saya</a>
        <a class="{{ request()->routeIs('seller.profile*') ? 'active' : '' }}" href="{{ route('seller.profile') }}"><i class="fa-solid fa-id-card"></i> Profil UMKM</a>
    @endif
    <div class="panel-title mt-3">Website</div><a href="{{ route('home') }}"><i class="fa-solid fa-arrow-left"></i> Kembali ke Website</a>
</aside>
<div class="mobile-panel-nav">
    @if($isAdmin)
        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.dashboard') }}">Dashboard</a><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.umkm.index') }}">UMKM</a><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.products.index') }}">Produk</a><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.orders') }}">Pesanan</a><a class="btn btn-sm btn-outline-dark" href="{{ route('admin.report') }}">Laporan</a>
    @else
        <a class="btn btn-sm btn-outline-dark" href="{{ route('seller.dashboard') }}">Dashboard</a><a class="btn btn-sm btn-outline-dark" href="{{ route('seller.products') }}">Produk</a><a class="btn btn-sm btn-outline-dark" href="{{ route('seller.orders') }}">Pesanan</a><a class="btn btn-sm btn-outline-dark" href="{{ route('seller.report') }}">Laporan</a><a class="btn btn-sm btn-outline-dark" href="{{ route('seller.profile') }}">Profil</a>
    @endif
</div>
