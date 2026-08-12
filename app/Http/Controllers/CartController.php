<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $grandTotal = collect($cart)->sum(fn ($item) => $item['harga'] * $item['jumlah']);

        return view('cart.index', compact('cart', 'grandTotal'));
    }

    public function add(Request $request, Produk $produk)
    {
        $data = $request->validate(['jumlah' => ['nullable', 'integer', 'min:1']]);
        $qty = (int) ($data['jumlah'] ?? 1);

        if ($produk->stok_status === 'Habis' || $produk->stok_jumlah < 1) {
            return back()->withErrors(['cart' => 'Produk sedang habis.']);
        }

        $qty = min($qty, $produk->stok_jumlah);
        $cart = $request->session()->get('cart', []);
        $existingQty = $cart[$produk->id]['jumlah'] ?? 0;
        $newQty = min($existingQty + $qty, $produk->stok_jumlah);

        $produk->load('umkm');
        $cart[$produk->id] = [
            'id' => $produk->id,
            'nama_produk' => $produk->nama_produk,
            'harga' => (float) $produk->harga,
            'foto' => $produk->foto,
            'nama_umkm' => $produk->umkm->nama_umkm,
            'jumlah' => $newQty,
        ];
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'jumlah_cart' => ['required', 'array'],
            'jumlah_cart.*' => ['required', 'integer', 'min:1'],
        ]);

        $cart = $request->session()->get('cart', []);
        $products = Produk::whereIn('id', array_keys($data['jumlah_cart']))->get()->keyBy('id');

        foreach ($data['jumlah_cart'] as $id => $qty) {
            if (!isset($cart[$id]) || !isset($products[$id])) {
                continue;
            }
            $max = max(1, (int) $products[$id]->stok_jumlah);
            $cart[$id]['jumlah'] = min((int) $qty, $max);
        }

        $request->session()->put('cart', $cart);
        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function remove(Request $request, Produk $produk)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$produk->id]);
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
