@extends('layouts.app')
@section('title','Pesanan Saya - LUDES-MARKET')
@section('content')
<section class="section-pad pt-5">
<div class="container">
    <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
        <div><span class="section-eyebrow">Akun pembeli</span><h1 class="section-title mb-0">Pesanan Saya</h1></div>
        <div class="d-flex gap-2">
            <a href="{{ route('buyer.profile') }}" class="btn btn-artisanal-dark btn-sm px-3"><i class="fa-solid fa-user-pen me-1"></i> Edit Profil</a>
            <a href="{{ route('katalog') }}" class="btn btn-artisanal btn-sm px-3"><i class="fa-solid fa-basket-shopping me-1"></i> Belanja Lagi</a>
        </div>
    </div>

    <div class="card-clean bg-white">
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>#</th><th>Produk</th><th>UMKM</th><th>Pembayaran</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse($pesanan as $p)
                    <tr>
                        <td>#{{ $p->id }}</td>
                        <td><div class="d-flex gap-2 align-items-center"><img src="{{ $p->produk->foto_url }}" width="48" height="48" style="object-fit:cover"><div><strong>{{ $p->produk->nama_produk }}</strong><div class="small text-muted">{{ $p->jumlah }} pcs</div></div></div></td>
                        <td>{{ $p->produk->umkm->nama_umkm }}</td>
                        <td><span class="badge text-bg-light border rounded-0">{{ $p->metode_pembayaran }}</span>@if($p->bukti_pembayaran)<a href="{{ asset($p->bukti_pembayaran) }}" target="_blank" class="d-block small mt-1">Lihat bukti</a>@endif</td>
                        <td class="fw-bold">Rp {{ number_format($p->total_harga,0,',','.') }}</td>
                        <td>@include('partials.order-status',['status'=>$p->status])</td>
                        <td class="text-muted small">{{ optional($p->tanggal_pesan)->format('d/m/Y H:i') }}</td>
                        <td><div class="d-flex flex-wrap gap-1">
                            <a href="{{ route('order.invoice',$p) }}" class="btn btn-sm btn-outline-dark rounded-0" target="_blank"><i class="fa-solid fa-print"></i></a>
                            @if($p->status==='Menunggu')<form method="POST" action="{{ route('buyer.order.cancel',$p) }}">@csrf<button class="btn btn-sm btn-outline-danger rounded-0" type="submit">Batalkan</button></form>@endif
                            @if(in_array($p->metode_pembayaran,['Transfer','QRIS']) && !$p->bukti_pembayaran && $p->status!=='Dibatalkan')<button class="btn btn-sm btn-outline-dark rounded-0" type="button" data-bs-toggle="modal" data-bs-target="#proof{{ $p->id }}">Bukti</button>@endif
                            @if($p->status==='Selesai' && !$p->ulasan)<button class="btn btn-sm btn-accent" type="button" data-bs-toggle="modal" data-bs-target="#review{{ $p->id }}">Ulas</button>@endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center py-5 text-muted">Belum ada pesanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach($pesanan as $p)
        @if(in_array($p->metode_pembayaran,['Transfer','QRIS']) && !$p->bukti_pembayaran && $p->status!=='Dibatalkan')
        <div class="modal fade" id="proof{{ $p->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-0"><form method="POST" enctype="multipart/form-data" action="{{ route('buyer.order.proof',$p) }}">@csrf<div class="modal-header"><h5 class="modal-title">Upload bukti #{{ $p->id }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="file" name="bukti_pembayaran" class="form-control" accept="image/*" required><div class="small text-muted mt-2">JPG, PNG, atau WEBP. Maksimum 2 MB.</div></div><div class="modal-footer"><button class="btn btn-food" type="submit">Simpan</button></div></form></div></div></div>
        @endif
        @if($p->status==='Selesai' && !$p->ulasan)
        <div class="modal fade" id="review{{ $p->id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content rounded-0"><form method="POST" action="{{ route('buyer.order.review',$p) }}">@csrf<div class="modal-header"><h5 class="modal-title">Ulas {{ $p->produk->nama_produk }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><label class="form-label small fw-bold">Rating</label><select name="rating" class="form-select mb-3">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} bintang</option>@endfor</select><label class="form-label small fw-bold">Komentar</label><textarea name="komentar" class="form-control" rows="4" required></textarea></div><div class="modal-footer"><button class="btn btn-accent" type="submit">Kirim ulasan</button></div></form></div></div></div>
        @endif
    @endforeach
</div>
</section>
@endsection
