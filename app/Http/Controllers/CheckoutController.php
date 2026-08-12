<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function show(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        if (!$cart) {
            return redirect()->route('katalog')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $grandTotal = collect($cart)->sum(fn ($item) => $item['harga'] * $item['jumlah']);
        return view('checkout.index', compact('cart', 'grandTotal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_hp_pembeli' => ['required', 'string', 'max:20'],
            'alamat_pengiriman' => ['required', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:255'],
            'metode_pembayaran' => ['required', Rule::in(['COD', 'Transfer', 'QRIS', 'Savala'])],
        ]);

        $cart = $request->session()->get('cart', []);
        if (!$cart) {
            return redirect()->route('katalog')->withErrors(['cart' => 'Keranjang masih kosong.']);
        }

        $orderIds = DB::transaction(function () use ($cart, $validated, $request) {
            $ids = [];
            foreach ($cart as $productId => $item) {
                $produk = Produk::query()->lockForUpdate()->findOrFail((int) $productId);
                $qty = (int) $item['jumlah'];

                if ($produk->stok_status === 'Habis' || $produk->stok_jumlah < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$produk->nama_produk} tidak mencukupi. Stok tersedia: {$produk->stok_jumlah}.",
                    ]);
                }

                $order = Pesanan::create([
                    'pembeli_id' => $request->user()->id,
                    'produk_id' => $produk->id,
                    'jumlah' => $qty,
                    'total_harga' => (float) $produk->harga * $qty,
                    'metode_pembayaran' => $validated['metode_pembayaran'],
                    'alamat_pengiriman' => $validated['alamat_pengiriman'],
                    'no_hp_pembeli' => $validated['no_hp_pembeli'],
                    'status' => 'Menunggu',
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                $produk->stok_jumlah -= $qty;
                $produk->save();
                $ids[] = $order->id;
            }

            return $ids;
        });

        $request->session()->forget('cart');
        ActivityLogger::write('Pemesanan baru dibuat (Invoice #'.implode(', #', $orderIds).')');

        return redirect()->route('buyer.dashboard')->with('success', 'Pesanan berhasil dibuat.');
    }
}
