<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Umkm;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SellerController extends Controller
{
    public function dashboard(Request $request)
    {
        $umkm = $this->sellerUmkm($request);
        $stats = [
            'omzet' => Pesanan::whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))->where('status', 'Selesai')->sum('total_harga'),
            'produk' => Produk::where('umkm_id', $umkm->id)->count(),
            'pesanan' => Pesanan::whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))->count(),
            'menunggu' => Pesanan::whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))->where('status', 'Menunggu')->count(),
        ];

        $statusCounts = Pesanan::whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))
            ->select('status', DB::raw('COUNT(*) AS jumlah'))->groupBy('status')->pluck('jumlah', 'status');

        $recentOrders = Pesanan::with(['pembeli', 'produk'])
            ->whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))
            ->latest('tanggal_pesan')->limit(6)->get();

        return view('seller.dashboard', compact('umkm', 'stats', 'statusCounts', 'recentOrders'));
    }

    public function profile(Request $request)
    {
        $umkm = Umkm::where('user_id', $request->user()->id)->first();
        return view('seller.profile', compact('umkm'));
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'nama_umkm' => ['required', 'string', 'max:150'],
            'pemilik' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $umkm = Umkm::firstOrNew(['user_id' => $request->user()->id]);
        $umkm->status ??= 'aktif';

        if ($request->file('foto')) {
            $this->deleteStoredFile($umkm->foto);
            $validated['foto'] = 'storage/'.$request->file('foto')->store('umkm', 'public');
        } else {
            unset($validated['foto']);
        }

        $umkm->fill($validated);
        $umkm->save();
        ActivityLogger::write("Penjual memperbarui profil UMKM #{$umkm->id}");

        return redirect()->route('seller.dashboard')->with('success', 'Profil UMKM berhasil disimpan.');
    }

    public function products(Request $request)
    {
        $umkm = $this->sellerUmkm($request);
        $query = Produk::with('kategori')->where('umkm_id', $umkm->id);

        if ($request->filled('q')) {
            $query->where('nama_produk', 'like', '%'.trim((string) $request->q).'%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori_id', (int) $request->kategori);
        }

        $products = $query->latest('created_at')->paginate(12)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('seller.products.index', compact('umkm', 'products', 'kategori'));
    }

    public function productCreate(Request $request)
    {
        $this->sellerUmkm($request);
        return view('seller.products.form', ['produk' => null, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function productStore(Request $request)
    {
        $umkm = $this->sellerUmkm($request);
        $validated = $this->validateProduct($request);
        $validated['umkm_id'] = $umkm->id;
        $validated['foto'] = $request->file('foto') ? 'storage/'.$request->file('foto')->store('produk', 'public') : null;
        $produk = Produk::create($validated);

        ActivityLogger::write("Penjual menambahkan produk {$produk->nama_produk}");
        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function productEdit(Request $request, Produk $produk)
    {
        $umkm = $this->sellerUmkm($request);
        abort_unless($produk->umkm_id === $umkm->id, 403);
        return view('seller.products.form', ['produk' => $produk, 'kategori' => Kategori::orderBy('nama_kategori')->get()]);
    }

    public function productUpdate(Request $request, Produk $produk)
    {
        $umkm = $this->sellerUmkm($request);
        abort_unless($produk->umkm_id === $umkm->id, 403);
        $validated = $this->validateProduct($request);

        if ($request->file('foto')) {
            $this->deleteStoredFile($produk->foto);
            $validated['foto'] = 'storage/'.$request->file('foto')->store('produk', 'public');
        } else {
            unset($validated['foto']);
        }

        $produk->update($validated);
        ActivityLogger::write("Penjual memperbarui produk #{$produk->id}");
        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function productDestroy(Request $request, Produk $produk)
    {
        $umkm = $this->sellerUmkm($request);
        abort_unless($produk->umkm_id === $umkm->id, 403);
        $name = $produk->nama_produk;
        $this->deleteStoredFile($produk->foto);
        $produk->delete();
        ActivityLogger::write("Penjual menghapus produk {$name}");
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function orders(Request $request)
    {
        $umkm = $this->sellerUmkm($request);
        $orders = Pesanan::with(['pembeli', 'produk'])
            ->whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))
            ->latest('tanggal_pesan')->paginate(20);

        return view('seller.orders', compact('umkm', 'orders'));
    }

    public function updateOrder(Request $request, Pesanan $pesanan)
    {
        $umkm = $this->sellerUmkm($request);
        $pesanan->load('produk');
        abort_unless($pesanan->produk && $pesanan->produk->umkm_id === $umkm->id, 403);
        $validated = $request->validate(['status' => ['required', Rule::in(['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'])]]);
        $pesanan->status = $validated['status'];
        $pesanan->save();
        ActivityLogger::write("Penjual mengubah status pesanan #{$pesanan->id} menjadi {$validated['status']}");
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function report(Request $request)
    {
        $umkm = $this->sellerUmkm($request);
        [$start, $end] = $this->dateRange($request);
        $orders = $this->reportQuery($umkm, $start, $end)->get();
        $completed = $orders->where('status', 'Selesai');
        $summary = [
            'omzet' => $completed->sum('total_harga'),
            'transaksi' => $completed->count(),
            'item' => $completed->sum('jumlah'),
        ];

        return view('seller.report', compact('umkm', 'orders', 'summary', 'start', 'end'));
    }

    public function exportReport(Request $request): StreamedResponse
    {
        $umkm = $this->sellerUmkm($request);
        [$start, $end] = $this->dateRange($request);
        $orders = $this->reportQuery($umkm, $start, $end)->get();
        $safeName = preg_replace('/[^A-Za-z0-9_-]+/', '_', $umkm->nama_umkm);
        $filename = "Laporan_Penjualan_{$safeName}_{$start}_sd_{$end}.csv";

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tanggal', 'Pembeli', 'Produk', 'Jumlah', 'Total Harga', 'Metode', 'Status']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->id,
                    optional($order->tanggal_pesan)->format('d/m/Y H:i'),
                    $order->pembeli->nama_lengkap ?? '-',
                    $order->produk->nama_produk ?? '-',
                    $order->jumlah,
                    $order->total_harga,
                    $order->metode_pembayaran,
                    $order->status,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function sellerUmkm(Request $request): Umkm
    {
        $umkm = Umkm::where('user_id', $request->user()->id)->first();
        if (!$umkm) {
            abort(409, 'Profil UMKM belum dibuat. Silakan lengkapi profil terlebih dahulu.');
        }
        return $umkm;
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok_status' => ['required', Rule::in(['Ready', 'Pre-Order', 'Habis'])],
            'stok_jumlah' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function dateRange(Request $request): array
    {
        $validated = $request->validate([
            'tgl_mulai' => ['nullable', 'date'],
            'tgl_selesai' => ['nullable', 'date', 'after_or_equal:tgl_mulai'],
        ]);
        return [
            $validated['tgl_mulai'] ?? now()->startOfMonth()->toDateString(),
            $validated['tgl_selesai'] ?? now()->toDateString(),
        ];
    }

    private function reportQuery(Umkm $umkm, string $start, string $end)
    {
        return Pesanan::with(['pembeli', 'produk'])
            ->whereHas('produk', fn ($q) => $q->where('umkm_id', $umkm->id))
            ->whereBetween(DB::raw('DATE(tanggal_pesan)'), [$start, $end])
            ->latest('tanggal_pesan');
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}
