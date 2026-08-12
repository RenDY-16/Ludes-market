@extends('layouts.app')

@section('title', 'Masuk Akun - LUDES-MARKET')

@section('content')
<section class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card-artisanal">
                    <div class="auth-header">
                        <span class="brand-mark mx-auto mb-3" style="width:52px;height:52px;font-size:22px;">LM</span>
                        <h2>Selamat Datang Kembali</h2>
                        <p class="small text-muted mb-0">Masuk ke akun LUDES-MARKET Moncongloe Lappara</p>
                    </div>
                    
                    <div class="auth-body">
                        <form method="POST" action="{{ route('login.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Username</label>
                                <input type="text" name="username" class="form-control form-control-artisanal" value="{{ old('username') }}" required autofocus placeholder="Masukkan username anda">
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Password</label>
                                <input type="password" name="password" class="form-control form-control-artisanal" required placeholder="Masukkan kata sandi">
                            </div>
                            
                            <button class="btn btn-artisanal w-100 py-3 mb-3" type="submit">
                                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i> Masuk Sekarang
                            </button>
                        </form>
                        
                        <p class="text-center small text-muted mb-4">
                            Belum memiliki akun? <a href="{{ route('register') }}" class="text-gold fw-bold">Daftar Akun Baru</a>
                        </p>
                        
                        <div class="p-3 rounded-3 bg-dark-card border border-secondary border-opacity-25 small text-muted">
                            <strong class="d-block text-gold mb-1"><i class="fa-solid fa-key me-1"></i> Akun Demo Pengujian:</strong>
                            <div class="row g-1 font-size-12">
                                <div class="col-4">Admin:</div><div class="col-8 text-white"><code>admin</code></div>
                                <div class="col-4">Penjual:</div><div class="col-8 text-white"><code>umkm_jalangkote</code></div>
                                <div class="col-4">Pembeli:</div><div class="col-8 text-white"><code>budi_pembeli</code></div>
                                <div class="col-4">Password:</div><div class="col-8 text-white"><code>password123</code></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
