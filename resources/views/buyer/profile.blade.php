@extends('layouts.app')

@section('title', 'Edit Profil Akun - LUDES-MARKET')

@section('content')
<section class="section-pad pt-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- Header Card -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                    <div>
                        <span class="section-eyebrow">Pengaturan Akun</span>
                        <h1 class="section-title mb-0">Edit Profil <span class="font-serif text-gold fst-italic">Pembeli</span></h1>
                    </div>
                    <a href="{{ route('buyer.dashboard') }}" class="btn btn-artisanal-outline btn-sm">
                        <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Dashboard
                    </a>
                </div>

                <!-- Form Card -->
                <div class="panel-card bg-paper shadow-md rounded-4 p-4 p-md-5">
                    <form method="POST" action="{{ route('buyer.profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            <!-- Info Dasar Akun -->
                            <div class="col-12 border-bottom pb-3">
                                <h5 class="font-serif fw-bold text-dark mb-1">
                                    <i class="fa-solid fa-id-card me-2 text-gold"></i>Informasi Akun
                                </h5>
                                <p class="small text-muted mb-0">Perbarui data diri dan kontak utama Anda untuk memudahkan pengiriman pesanan.</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Username</label>
                                <input type="text" class="form-control form-control-artisanal bg-light text-muted" value="{{ $user->username }}" readonly disabled>
                                <small class="text-muted font-size-11">Username tidak dapat diubah.</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Role Akun</label>
                                <div>
                                    <span class="role-badge-gold">{{ ucfirst($user->role) }}</span>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_lengkap" class="form-control form-control-artisanal @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required placeholder="Masukkan nama lengkap Anda">
                                @error('nama_lengkap')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Alamat Email</label>
                                <input type="email" name="email" class="form-control form-control-artisanal @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="contoh@email.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Nomor HP / WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control form-control-artisanal @error('no_hp') is-invalid @enderror" value="{{ old('no_hp', $user->no_hp) }}" placeholder="08xxxxxxxxxx">
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Alamat Lengkap Pengiriman</label>
                                <textarea name="alamat" rows="3" class="form-control form-control-artisanal @error('alamat') is-invalid @enderror" placeholder="Masukkan alamat lengkap (Nama Jalan, No. Rumah, RT/RW, Dusun/Desa, Kecamatan, dsb)">{{ old('alamat', $user->alamat) }}</textarea>
                                <small class="text-muted font-size-11">Alamat ini akan otomatis terisi saat Anda melakukan checkout pesanan.</small>
                                @error('alamat')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Keamanan & Password -->
                            <div class="col-12 border-bottom pb-3 mt-5">
                                <h5 class="font-serif fw-bold text-dark mb-1">
                                    <i class="fa-solid fa-lock me-2 text-gold"></i>Ubah Password
                                </h5>
                                <p class="small text-muted mb-0">Biarkan kosong jika Anda tidak ingin mengubah password akun saat ini.</p>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Password Baru</label>
                                <input type="password" name="password" class="form-control form-control-artisanal @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark text-uppercase tracking-wider">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-artisanal" placeholder="Ulangi password baru">
                            </div>

                            <div class="col-12 pt-3">
                                <div class="d-flex gap-3 justify-content-end">
                                    <a href="{{ route('buyer.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 font-size-13 fw-bold">
                                        Batal
                                    </a>
                                    <button type="submit" class="btn btn-artisanal-dark px-5">
                                        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
