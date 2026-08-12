@extends('layouts.app')

@section('title', 'Daftar Akun Baru - LUDES-MARKET')

@section('content')
<section class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-7">
                <div class="auth-card-artisanal">
                    <div class="auth-header">
                        <span class="brand-mark mx-auto mb-3" style="width:52px;height:52px;font-size:22px;">LM</span>
                        <h2>Daftar Akun LUDES-MARKET</h2>
                        <p class="small text-muted mb-0">Bergabung sebagai Pembeli atau Mitra UMKM Moncongloe Lappara</p>
                    </div>
                    
                    <div class="auth-body">
                        <form method="POST" action="{{ route('register.store') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Tipe Akun Pendaftaran</label>
                                <select name="role" id="role" class="form-select form-control-artisanal text-dark fw-bold" required>
                                    <option value="pembeli" @selected(old('role','pembeli')==='pembeli')>Pembeli / Pelanggan Umum</option>
                                    <option value="penjual" @selected(old('role')==='penjual')>Mitra UMKM / Penjual Desa</option>
                                </select>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Nama Lengkap</label>
                                    <input name="nama_lengkap" class="form-control form-control-artisanal" value="{{ old('nama_lengkap') }}" required placeholder="Nama lengkap anda">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Username</label>
                                    <input name="username" class="form-control form-control-artisanal" value="{{ old('username') }}" required placeholder="Username unik">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Email (Opsional)</label>
                                    <input type="email" name="email" class="form-control form-control-artisanal" value="{{ old('email') }}" placeholder="email@contoh.id">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Nomor HP / WA</label>
                                    <input name="no_hp" class="form-control form-control-artisanal" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                            
                            <!-- Fields untuk Mitra Penjual -->
                            <div id="sellerFields" class="mt-4 p-4 rounded-4 bg-dark-card border border-secondary border-opacity-25" style="display: none;">
                                <h6 class="font-serif text-gold fw-bold mb-3"><i class="fa-solid fa-store me-2"></i>Informasi Mitra UMKM</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small text-white-50">Nama Usaha / UMKM</label>
                                        <input name="nama_umkm" class="form-control form-control-artisanal" value="{{ old('nama_umkm') }}" placeholder="Contoh: Moncongloe Snack">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-white-50">Alamat Usaha / Toko</label>
                                        <input name="alamat" class="form-control form-control-artisanal" value="{{ old('alamat') }}" placeholder="Alamat lengkap di desa">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row g-3 mt-1">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Password</label>
                                    <input type="password" name="password" class="form-control form-control-artisanal" required placeholder="Kata sandi">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-gold text-uppercase tracking-wider">Konfirmasi Password</label>
                                    <input type="password" name="password_confirmation" class="form-control form-control-artisanal" required placeholder="Ulangi kata sandi">
                                </div>
                            </div>
                            
                            <button class="btn btn-artisanal w-100 py-3 mt-4" type="submit">
                                <i class="fa-solid fa-user-plus me-2"></i> Selesaikan Pendaftaran
                            </button>
                        </form>
                        
                        <p class="text-center small text-muted mt-4 mb-0">
                            Sudah memiliki akun? <a href="{{ route('login') }}" class="text-gold fw-bold">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const roleSelect = document.getElementById('role');
    const sellerFields = document.getElementById('sellerFields');
    function syncFields() {
        sellerFields.style.display = roleSelect.value === 'penjual' ? 'block' : 'none';
    }
    roleSelect.addEventListener('change', syncFields);
    syncFields();
</script>
@endpush
