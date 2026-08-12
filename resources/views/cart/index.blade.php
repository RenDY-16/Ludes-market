@extends('layouts.app')
@section('title','Keranjang - LUDES-MARKET')
@section('content')
<section class="section-pad pt-5"><div class="container"><span class="section-eyebrow">Belanja</span><h1 class="section-title">Keranjang Anda</h1>
@if(empty($cart))
<div class="text-center py-5 border"><i class="fa-solid fa-basket-shopping fa-4x text-muted mb-3"></i><h5 class="fw-bold">Keranjang masih kosong</h5><p class="text-muted">Jelajahi produk lokal LUDES-MARKET.</p><a href="{{ route('katalog') }}" class="btn btn-food">Lihat katalog</a></div>
@else
<div class="row g-4"><div class="col-lg-8"><div class="card-clean bg-white"><form method="POST" action="{{ route('cart.update') }}">@csrf @method('PATCH')<div class="table-responsive"><table class="table mb-0"><thead><tr><th>Produk</th><th>Harga</th><th width="120">Jumlah</th><th>Subtotal</th><th></th></tr></thead><tbody>
@foreach($cart as $id=>$item)<tr><td><div class="d-flex align-items-center gap-3"><img src="{{ asset($item['foto'] ?: 'images/placeholder-product.png') }}" width="62" height="62" style="object-fit:cover"><div><strong>{{ $item['nama_produk'] }}</strong><div class="small text-muted">{{ $item['nama_umkm'] }}</div></div></div></td><td>Rp {{ number_format($item['harga'],0,',','.') }}</td><td><input type="number" class="form-control form-control-sm" min="1" name="jumlah_cart[{{ $id }}]" value="{{ $item['jumlah'] }}"></td><td class="fw-bold">Rp {{ number_format($item['harga']*$item['jumlah'],0,',','.') }}</td><td><button form="remove-{{ $id }}" class="btn btn-sm btn-outline-danger rounded-0" type="submit"><i class="fa-solid fa-trash"></i></button></td></tr>@endforeach
</tbody></table></div><div class="p-3 border-top d-flex justify-content-end"><button class="btn btn-outline-food btn-sm" type="submit"><i class="fa-solid fa-rotate me-1"></i>Update jumlah</button></div></form>
@foreach($cart as $id=>$item)<form id="remove-{{ $id }}" method="POST" action="{{ route('cart.remove',$id) }}">@csrf @method('DELETE')</form>@endforeach
</div></div>
<div class="col-lg-4"><div class="card-clean bg-white p-4"><h5 class="fw-bold">Ringkasan</h5><div class="d-flex justify-content-between small py-3 border-bottom"><span class="text-muted">Total item</span><strong>{{ collect($cart)->sum('jumlah') }} barang</strong></div><div class="d-flex justify-content-between align-items-center py-4"><span class="fw-bold">Total</span><span class="price">Rp {{ number_format($grandTotal,0,',','.') }}</span></div>@auth @if(auth()->user()->role==='pembeli')<a href="{{ route('checkout') }}" class="btn btn-food w-100">Lanjut checkout</a>@else<div class="alert alert-warning rounded-0 small">Checkout hanya tersedia untuk akun pembeli.</div>@endif @else<a href="{{ route('login') }}" class="btn btn-food w-100">Login untuk checkout</a>@endauth<form method="POST" action="{{ route('cart.clear') }}" class="mt-2">@csrf @method('DELETE')<button class="btn btn-link text-danger w-100 small" type="submit">Kosongkan keranjang</button></form></div></div></div>
@endif
</div></section>
@endsection
