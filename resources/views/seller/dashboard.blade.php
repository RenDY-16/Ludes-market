@extends('layouts.panel')

@section('title', 'Dashboard Penjual - LUDES-MARKET')

@section('content')
<div class="panel-heading">
    <div>
        <h1>{{ $umkm->nama_umkm }}</h1>
        <p>Dashboard penjual dan ringkasan transaksi toko Anda.</p>
    </div>
    <a href="{{ route('seller.products.create') }}" class="btn btn-artisanal-dark">
        <i class="fa-solid fa-plus me-1"></i> Tambah Produk Baru
    </a>
</div>

<!-- Metric Cards Grid -->
<div class="row g-3 mb-4">
    @foreach([['Omzet Selesai','Rp '.number_format($stats['omzet'],0,',','.'),'fa-sack-dollar'],['Total Produk',$stats['produk'],'fa-box'],['Total Pesanan',$stats['pesanan'],'fa-bag-shopping'],['Menunggu Bayar',$stats['menunggu'],'fa-clock']] as $i => $m)
    <div class="col-6 col-xl-3">
        <div class="metric-card {{ $i % 2 ? 'accent' : '' }}">
            <div class="metric-label">{{ $m[0] }}</div>
            <div class="metric-value">{{ $m[1] }}</div>
            <i class="fa-solid {{ $m[2] }}"></i>
        </div>
    </div>
    @endforeach
</div>

<!-- Status Ring Meter & Profile Overview Row -->
<div class="row g-4 mb-4">
    <div class="col-lg-5">
        <div class="panel-card h-100">
            <div class="panel-card-head d-flex justify-content-between align-items-center">
                <span>Status Pesanan Toko</span>
                <span class="badge bg-dark text-gold rounded-pill px-3">{{ $stats['pesanan'] }} Total</span>
            </div>
            <div class="panel-card-body">
                <div class="row align-items-center">
                    <div class="col-sm-5 text-center mb-3 mb-sm-0">
                        <div class="position-relative d-inline-block" style="width: 130px; height: 130px;">
                            <canvas id="statusChart" width="130" height="130"></canvas>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                <strong class="d-block font-serif fs-3 leading-none text-dark">{{ $stats['pesanan'] }}</strong>
                                <small class="text-muted font-size-10 text-uppercase tracking-wider">Pesanan</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-sm-7">
                        @php
                            $totalP = max(1, $stats['pesanan']);
                            $pctM = round((($statusCounts['Menunggu'] ?? 0) / $totalP) * 100);
                            $pctP = round((($statusCounts['Diproses'] ?? 0) / $totalP) * 100);
                            $pctS = round((($statusCounts['Selesai'] ?? 0) / $totalP) * 100);
                            $pctB = round((($statusCounts['Dibatalkan'] ?? 0) / $totalP) * 100);
                        @endphp
                        <div class="status-progress-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-bold text-dark"><i class="fa-solid fa-circle text-gold me-1 font-size-10"></i>Menunggu</span>
                                <span class="fw-bold">{{ $statusCounts['Menunggu'] ?? 0 }} <small class="text-muted">({{ $pctM }}%)</small></span>
                            </div>
                            <div class="progress progress-artisanal">
                                <div class="progress-bar progress-bar-gold" style="width: {{ $pctM }}%"></div>
                            </div>
                        </div>
                        
                        <div class="status-progress-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-bold text-dark"><i class="fa-solid fa-circle text-primary me-1 font-size-10"></i>Diproses</span>
                                <span class="fw-bold">{{ $statusCounts['Diproses'] ?? 0 }} <small class="text-muted">({{ $pctP }}%)</small></span>
                            </div>
                            <div class="progress progress-artisanal">
                                <div class="progress-bar progress-bar-info" style="width: {{ $pctP }}%"></div>
                            </div>
                        </div>
                        
                        <div class="status-progress-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-bold text-dark"><i class="fa-solid fa-circle text-success me-1 font-size-10"></i>Selesai</span>
                                <span class="fw-bold">{{ $statusCounts['Selesai'] ?? 0 }} <small class="text-muted">({{ $pctS }}%)</small></span>
                            </div>
                            <div class="progress progress-artisanal">
                                <div class="progress-bar progress-bar-success" style="width: {{ $pctS }}%"></div>
                            </div>
                        </div>
                        
                        <div class="status-progress-item">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-bold text-dark"><i class="fa-solid fa-circle text-danger me-1 font-size-10"></i>Dibatalkan</span>
                                <span class="fw-bold">{{ $statusCounts['Dibatalkan'] ?? 0 }} <small class="text-muted">({{ $pctB }}%)</small></span>
                            </div>
                            <div class="progress progress-artisanal">
                                <div class="progress-bar progress-bar-danger" style="width: {{ $pctB }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-7">
        <div class="panel-card h-100">
            <div class="panel-card-head">Informasi Toko UMKM</div>
            <div class="panel-card-body">
                <div class="row g-3 small">
                    <div class="col-4 text-muted">Nama Pemilik</div>
                    <div class="col-8 fw-bold text-dark">{{ $umkm->pemilik }}</div>
                    
                    <div class="col-4 text-muted">No. Kontak / WA</div>
                    <div class="col-8 text-dark">{{ $umkm->no_hp ?: '-' }}</div>
                    
                    <div class="col-4 text-muted">Alamat Usaha</div>
                    <div class="col-8 text-dark">{{ $umkm->alamat ?: '-' }}</div>
                    
                    <div class="col-4 text-muted">Status Akun</div>
                    <div class="col-8">
                        <span class="badge bg-success rounded-pill px-3">{{ ucfirst($umkm->status) }}</span>
                    </div>
                    
                    <div class="col-4 text-muted">Deskripsi Usaha</div>
                    <div class="col-8 text-dark">{{ $umkm->deskripsi ?: '-' }}</div>
                </div>
                
                <a href="{{ route('seller.profile') }}" class="btn btn-outline-food btn-sm mt-4">
                    <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profil Toko
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="panel-card">
    <div class="panel-card-head d-flex justify-content-between align-items-center">
        <span>Pesanan Terbaru Masuk</span>
        <a href="{{ route('seller.orders') }}" class="small text-gold fw-bold">
            Lihat Semua <i class="fa-solid fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $o)
                <tr>
                    <td class="fw-bold">#{{ $o->id }}</td>
                    <td>{{ $o->pembeli->nama_lengkap ?? '-' }}</td>
                    <td>{{ $o->produk->nama_produk ?? '-' }}</td>
                    <td>{{ $o->jumlah }} pcs</td>
                    <td class="fw-bold text-gold">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                    <td>@include('partials.order-status', ['status' => $o->status])</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'],
            datasets: [{
                data: [{{ $statusCounts['Menunggu']??0 }}, {{ $statusCounts['Diproses']??0 }}, {{ $statusCounts['Selesai']??0 }}, {{ $statusCounts['Dibatalkan']??0 }}],
                backgroundColor: ['#c49a45', '#3b82f6', '#2d6a4f', '#d95338'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '76%',
            plugins: {
                legend: { display: false },
                tooltip: { enabled: true }
            }
        }
    });
</script>
@endpush
