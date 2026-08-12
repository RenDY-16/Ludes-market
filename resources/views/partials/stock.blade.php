@php
    $out = $produk->stok_status === 'Habis' || $produk->stok_jumlah <= 0;
    $class = $out ? 'stock-out' : ($produk->stok_status === 'Pre-Order' ? 'stock-pre' : 'stock-ready');
    $label = $out ? 'Habis' : $produk->stok_status;
@endphp
<span class="badge-stock {{ $class }}">{{ $label }}</span>
