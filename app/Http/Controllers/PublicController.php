<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Umkm;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $totalProduk = Produk::count();
        $totalUmkm = Umkm::where('status', 'aktif')->count();
        $produkUnggulan = Produk::with(['umkm', 'kategori'])
            ->withAvg('ulasan', 'rating')
            ->latest('created_at')
            ->limit(6)
            ->get();

        return view('public.home', compact('totalProduk', 'totalUmkm', 'produkUnggulan'));
    }

    public function katalog(Request $request)
    {
        $query = Produk::with(['umkm', 'kategori'])
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->whereHas('umkm', fn ($q) => $q->where('status', 'aktif'));

        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(function ($q) use ($term) {
                $q->where('nama_produk', 'like', "%{$term}%")
                    ->orWhereHas('umkm', fn ($u) => $u->where('nama_umkm', 'like', "%{$term}%"));
            });
        }

        if ($request->filled('kategori')) {
            $query->where('kategori_id', (int) $request->kategori);
        }

        match ($request->get('sort')) {
            'harga_asc' => $query->orderBy('harga'),
            'harga_desc' => $query->orderByDesc('harga'),
            default => $query->latest('created_at'),
        };

        $produk = $query->paginate(12)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('public.katalog', compact('produk', 'kategori'));
    }

    public function produk(Produk $produk)
    {
        $produk->load(['umkm', 'kategori', 'ulasan.pembeli']);
        $averageRating = round((float) $produk->ulasan->avg('rating'), 1);

        return view('public.produk', compact('produk', 'averageRating'));
    }
}
