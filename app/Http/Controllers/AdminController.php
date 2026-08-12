<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Umkm;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'omzet' => Pesanan::where('status', 'Selesai')->sum('total_harga'),
            'produk' => Produk::count(),
            'umkm' => Umkm::where('status', 'aktif')->count(),
            'pesanan' => Pesanan::count(),
            'menunggu' => Pesanan::where('status', 'Menunggu')->count(),
        ];

        $statusCounts = Pesanan::select('status', DB::raw('COUNT(*) AS jumlah'))
            ->groupBy('status')->pluck('jumlah', 'status');

        $topUmkm = Umkm::query()
            ->leftJoin('produk', 'produk.umkm_id', '=', 'umkm.id')
            ->leftJoin('pesanan', function ($join) {
                $join->on('pesanan.produk_id', '=', 'produk.id')->where('pesanan.status', '=', 'Selesai');
            })
            ->select('umkm.id', 'umkm.nama_umkm', DB::raw('COALESCE(SUM(pesanan.total_harga), 0) AS omzet'))
            ->groupBy('umkm.id', 'umkm.nama_umkm')
            ->orderByDesc('omzet')->limit(5)->get();

        $recentOrders = Pesanan::with(['pembeli', 'produk'])->latest('tanggal_pesan')->limit(7)->get();

        return view('admin.dashboard', compact('stats', 'statusCounts', 'topUmkm', 'recentOrders'));
    }

    public function umkmIndex()
    {
        $umkms = Umkm::with('user')->withCount('produk')->latest('created_at')->paginate(15);
        return view('admin.umkm.index', compact('umkms'));
    }

    public function umkmCreate()
    {
        return view('admin.umkm.form', ['umkm' => null]);
    }

    public function umkmStore(Request $request)
    {
        $validated = $request->validate([
            'nama_umkm' => ['required', 'string', 'max:150'],
            'pemilik' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $foto = $request->file('foto') ? 'storage/'.$request->file('foto')->store('umkm', 'public') : null;

        DB::transaction(function () use ($validated, $foto) {
            $user = User::create([
                'username' => $validated['username'],
                'password' => $validated['password'],
                'nama_lengkap' => $validated['pemilik'],
                'no_hp' => $validated['no_hp'] ?? null,
                'role' => 'penjual',
                'status' => 'aktif',
            ]);

            Umkm::create([
                'user_id' => $user->id,
                'nama_umkm' => $validated['nama_umkm'],
                'pemilik' => $validated['pemilik'],
                'alamat' => $validated['alamat'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'deskripsi' => $validated['deskripsi'] ?? null,
                'status' => $validated['status'],
                'foto' => $foto,
            ]);
        });

        ActivityLogger::write("Admin menambahkan UMKM {$validated['nama_umkm']}");
        return redirect()->route('admin.umkm.index')->with('success', 'UMKM dan akun penjual berhasil ditambahkan.');
    }

    public function umkmEdit(Umkm $umkm)
    {
        $umkm->load('user');
        return view('admin.umkm.form', compact('umkm'));
    }

    public function umkmUpdate(Request $request, Umkm $umkm)
    {
        $validated = $request->validate([
            'nama_umkm' => ['required', 'string', 'max:150'],
            'pemilik' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->file('foto')) {
            $this->deleteStoredFile($umkm->foto);
            $validated['foto'] = 'storage/'.$request->file('foto')->store('umkm', 'public');
        } else {
            unset($validated['foto']);
        }

        $umkm->update($validated);
        ActivityLogger::write("Admin memperbarui UMKM #{$umkm->id}");
        return redirect()->route('admin.umkm.index')->with('success', 'Data UMKM diperbarui.');
    }

    public function umkmDestroy(Umkm $umkm)
    {
        $name = $umkm->nama_umkm;
        $this->deleteStoredFile($umkm->foto);
        $umkm->delete();
        ActivityLogger::write("Admin menghapus UMKM {$name}");
        return back()->with('success', 'UMKM berhasil dihapus.');
    }

    public function productIndex()
    {
        $products = Produk::with(['umkm', 'kategori'])->latest('created_at')->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function productCreate()
    {
        return view('admin.products.form', [
            'produk' => null,
            'umkms' => Umkm::where('status', 'aktif')->orderBy('nama_umkm')->get(),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function productStore(Request $request)
    {
        $validated = $this->validateProduct($request);
        $validated['foto'] = $request->file('foto') ? 'storage/'.$request->file('foto')->store('produk', 'public') : null;
        $produk = Produk::create($validated);

        ActivityLogger::write("Admin menambahkan produk {$produk->nama_produk}");
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function productEdit(Produk $produk)
    {
        return view('admin.products.form', [
            'produk' => $produk,
            'umkms' => Umkm::where('status', 'aktif')->orderBy('nama_umkm')->get(),
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
        ]);
    }

    public function productUpdate(Request $request, Produk $produk)
    {
        $validated = $this->validateProduct($request);
        if ($request->file('foto')) {
            $this->deleteStoredFile($produk->foto);
            $validated['foto'] = 'storage/'.$request->file('foto')->store('produk', 'public');
        } else {
            unset($validated['foto']);
        }

        $produk->update($validated);
        ActivityLogger::write("Admin memperbarui produk #{$produk->id}");
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function productDestroy(Produk $produk)
    {
        $name = $produk->nama_produk;
        $this->deleteStoredFile($produk->foto);
        $produk->delete();
        ActivityLogger::write("Admin menghapus produk {$name}");
        return back()->with('success', 'Produk berhasil dihapus.');
    }

    public function orders()
    {
        $orders = Pesanan::with(['pembeli', 'produk.umkm'])->latest('tanggal_pesan')->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function updateOrder(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate(['status' => ['required', Rule::in(['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'])]]);
        $pesanan->status = $validated['status'];
        $pesanan->save();
        ActivityLogger::write("Admin mengubah status pesanan #{$pesanan->id} menjadi {$validated['status']}");
        return back()->with('success', 'Status pesanan diperbarui.');
    }

    public function users()
    {
        $users = User::orderBy('role')->latest('created_at')->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function toggleUser(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Akun admin yang sedang digunakan tidak dapat dinonaktifkan.']);
        }

        $user->status = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->save();
        ActivityLogger::write("Admin mengubah status akun {$user->username} menjadi {$user->status}");
        return back()->with('success', 'Status pengguna diperbarui.');
    }

    public function logs()
    {
        $logs = LogAktivitas::with('user')->latest('created_at')->paginate(40);
        return view('admin.logs', compact('logs'));
    }

    public function clearLogs()
    {
        LogAktivitas::query()->delete();
        ActivityLogger::write('Admin membersihkan audit log aktivitas');
        return back()->with('success', 'Audit log dibersihkan.');
    }

    public function report(Request $request)
    {
        [$start, $end] = $this->dateRange($request);
        $orders = $this->reportQuery($start, $end)->get();
        $summary = $this->reportSummary($orders);

        return view('admin.report', compact('orders', 'summary', 'start', 'end'));
    }

    public function exportReport(Request $request): StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);
        $orders = $this->reportQuery($start, $end)->get();
        $filename = "Laporan_Penjualan_BUMDes_{$start}_sd_{$end}.csv";

        return response()->streamDownload(function () use ($orders) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Tanggal', 'Pembeli', 'UMKM', 'Produk', 'Jumlah', 'Total Harga', 'Metode', 'Status']);
            foreach ($orders as $order) {
                fputcsv($out, [
                    $order->id,
                    optional($order->tanggal_pesan)->format('d/m/Y H:i'),
                    $order->pembeli->nama_lengkap ?? '-',
                    $order->produk->umkm->nama_umkm ?? '-',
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

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'umkm_id' => ['required', 'exists:umkm,id'],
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
        $start = $validated['tgl_mulai'] ?? now()->startOfMonth()->toDateString();
        $end = $validated['tgl_selesai'] ?? now()->toDateString();
        return [$start, $end];
    }

    private function reportQuery(string $start, string $end)
    {
        return Pesanan::with(['pembeli', 'produk.umkm'])
            ->whereBetween(DB::raw('DATE(tanggal_pesan)'), [$start, $end])
            ->latest('tanggal_pesan');
    }

    private function reportSummary($orders): array
    {
        $completed = $orders->where('status', 'Selesai');
        return [
            'omzet' => $completed->sum('total_harga'),
            'transaksi' => $completed->count(),
            'item' => $completed->sum('jumlah'),
        ];
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}
