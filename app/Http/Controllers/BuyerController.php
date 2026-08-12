<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BuyerController extends Controller
{
    public function dashboard(Request $request)
    {
        $pesanan = Pesanan::with(['produk.umkm', 'ulasan'])
            ->where('pembeli_id', $request->user()->id)
            ->latest('tanggal_pesan')
            ->get();

        return view('buyer.dashboard', compact('pesanan'));
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        return view('buyer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->nama_lengkap = $validated['nama_lengkap'];
        $user->email = $validated['email'] ?? null;
        $user->no_hp = $validated['no_hp'] ?? null;
        $user->alamat = $validated['alamat'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        ActivityLogger::write("Pembeli memperbarui profil akun #{$user->id}");

        return redirect()->route('buyer.dashboard')->with('success', 'Profil akun berhasil diperbarui.');
    }

    public function cancel(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->pembeli_id === $request->user()->id, 403);
        abort_unless($pesanan->status === 'Menunggu', 422, 'Pesanan hanya dapat dibatalkan ketika masih menunggu.');

        $pesanan->load('produk');
        $pesanan->status = 'Dibatalkan';
        $pesanan->save();

        if ($pesanan->produk) {
            $pesanan->produk->stok_jumlah += $pesanan->jumlah;
            $pesanan->produk->save();
        }

        ActivityLogger::write("Membatalkan pesanan #{$pesanan->id}");
        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function uploadProof(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->pembeli_id === $request->user()->id, 403);
        abort_unless(in_array($pesanan->metode_pembayaran, ['Transfer', 'QRIS'], true), 422);
        abort_if($pesanan->status === 'Dibatalkan', 422, 'Pesanan sudah dibatalkan.');

        $validated = $request->validate([
            'bukti_pembayaran' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($pesanan->bukti_pembayaran && str_starts_with($pesanan->bukti_pembayaran, 'storage/')) {
            Storage::disk('public')->delete(substr($pesanan->bukti_pembayaran, 8));
        }

        $path = $validated['bukti_pembayaran']->store('bukti', 'public');
        $pesanan->bukti_pembayaran = 'storage/'.$path;
        $pesanan->save();

        ActivityLogger::write("Mengunggah bukti pembayaran untuk pesanan #{$pesanan->id}");
        return back()->with('success', 'Bukti pembayaran berhasil diunggah.');
    }

    public function review(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->pembeli_id === $request->user()->id, 403);
        abort_unless($pesanan->status === 'Selesai', 422, 'Ulasan hanya dapat diberikan untuk pesanan selesai.');
        abort_if($pesanan->ulasan()->exists(), 422, 'Pesanan ini sudah diulas.');

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'komentar' => ['required', 'string', 'max:2000'],
        ]);

        Ulasan::create([
            'pesanan_id' => $pesanan->id,
            'produk_id' => $pesanan->produk_id,
            'pembeli_id' => $request->user()->id,
            'rating' => $validated['rating'],
            'komentar' => $validated['komentar'],
        ]);

        ActivityLogger::write("Memberikan ulasan bintang {$validated['rating']} pada pesanan #{$pesanan->id}");
        return back()->with('success', 'Ulasan berhasil dikirim.');
    }

    public function invoice(Request $request, Pesanan $pesanan)
    {
        abort_unless($pesanan->pembeli_id === $request->user()->id || $request->user()->role === 'admin' || ($request->user()->role === 'penjual' && optional($pesanan->produk->umkm)->user_id === $request->user()->id), 403);
        $pesanan->load(['pembeli', 'produk.umkm']);

        return view('buyer.invoice', compact('pesanan'));
    }
}
