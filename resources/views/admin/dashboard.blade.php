@extends('layouts.panel')

@section('title', 'Dashboard Admin - LUDES-MARKET')

@section('content')
<div class="panel-heading">
    <div>
        <h1>Dashboard Administrator</h1>
        <p>Ringkasan operasional dan statistik LUDES-MARKET Moncongloe Lappara.</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-artisanal-dark">
        <i class="fa-solid fa-plus me-1"></i> Tambah Produk
    </a>
</div>

<!-- Metric Cards Grid -->
<div class="row g-3 mb-4">
    @foreach([['Omzet Selesai','Rp '.number_format($stats['omzet'],0,',','.'),'fa-sack-dollar'],['Total Produk',$stats['produk'],'fa-box'],['UMKM Aktif',$stats['umkm'],'fa-store'],['Total Pesanan',$stats['pesanan'],'fa-bag-shopping'],['Menunggu Bayar',$stats['menunggu'],'fa-clock']] as $i => $m)
    <div class="col-6 col-xl">
        <div class="metric-card {{ $i % 2 ? 'accent' : '' }}">
            <div class="metric-label">{{ $m[0] }}</div>
            <div class="metric-value">{{ $m[1] }}</div>
            <i class="fa-solid {{ $m[2] }}"></i>
        </div>
    </div>
    @endforeach
</div>

<!-- Visual Dashboard Section: Status Breakdown & UMKM Leaderboard -->
<div class="row g-4 mb-4">
    <!-- Status Pesanan Ring Meter & Breakdown -->
    <div class="col-lg-5">
        <div class="panel-card h-100">
            <div class="panel-card-head d-flex justify-content-between align-items-center">
                <span>Status Pesanan</span>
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

    <!-- Top 5 Penjualan UMKM Leaderboard -->
    <div class="col-lg-7">
        <div class="panel-card h-100">
            <div class="panel-card-head d-flex justify-content-between align-items-center">
                <span>Top 5 Penjualan UMKM</span>
                <span class="small text-muted font-size-12"><i class="fa-solid fa-trophy text-gold me-1"></i>Peringkat Omzet</span>
            </div>
            <div class="panel-card-body">
                @php
                    $maxOmzet = max(1, (float) $topUmkm->max('omzet'));
                @endphp
                @forelse($topUmkm as $index => $u)
                    @php
                        $omzetVal = (float) $u->omzet;
                        $pct = $maxOmzet > 0 ? round(($omzetVal / $maxOmzet) * 100) : 0;
                    @endphp
                    <div class="leaderboard-item">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rank-badge {{ $index === 0 ? 'top-1' : '' }}">
                                #{{ $index + 1 }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="font-serif text-dark font-size-14">{{ $u->nama_umkm }}</strong>
                                    <span class="fw-bold text-gold font-size-14">Rp {{ number_format($omzetVal, 0, ',', '.') }}</span>
                                </div>
                                <div class="progress progress-artisanal">
                                    <div class="progress-bar progress-bar-gold" style="width: {{ max(6, $pct) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-store fa-2x mb-2 d-block text-gold"></i>
                        Belum ada data penjualan UMKM.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="panel-card">
    <div class="panel-card-head d-flex justify-content-between align-items-center">
        <span>Pesanan Terbaru</span>
        <a href="{{ route('admin.orders') }}" class="small text-gold fw-bold">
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
                    <th>Tanggal</th>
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
                    <td class="text-muted small">{{ optional($o->tanggal_pesan)->format('d/m/Y H:i') }}</td>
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
