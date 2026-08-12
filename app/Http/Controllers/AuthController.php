<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $credentials['username'])->first();
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
        }

        if ($user->status !== 'aktif') {
            return back()->withErrors(['username' => 'Akun tidak aktif. Silakan hubungi admin BUMDes.'])->onlyInput('username');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        ActivityLogger::write("User login ke sistem ({$user->role})", $user->id);

        return redirect()->intended($this->dashboardRoute($user->role));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['pembeli', 'penjual'])],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'nama_umkm' => ['nullable', 'required_if:role,penjual', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'username' => $validated['username'],
                'password' => $validated['password'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'email' => $validated['email'] ?? null,
                'no_hp' => $validated['no_hp'] ?? null,
                'role' => $validated['role'],
                'status' => 'aktif',
            ]);

            if ($validated['role'] === 'penjual') {
                Umkm::create([
                    'user_id' => $user->id,
                    'nama_umkm' => $validated['nama_umkm'],
                    'pemilik' => $validated['nama_lengkap'],
                    'alamat' => $validated['alamat'] ?: 'Desa Moncongloe Lappara',
                    'no_hp' => $validated['no_hp'] ?? null,
                    'status' => 'aktif',
                ]);
            }

            ActivityLogger::write("Pendaftaran akun baru ({$user->username}, role: {$user->role})", $user->id);
        });

        return redirect()->route('login')->with('success', 'Pendaftaran berhasil. Silakan masuk menggunakan akun Anda.');
    }

    public function logout(Request $request)
    {
        if ($request->user()) {
            ActivityLogger::write('User logout dari sistem', $request->user()->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function dashboardRoute(string $role): string
    {
        return match ($role) {
            'admin' => route('admin.dashboard'),
            'penjual' => route('seller.dashboard'),
            default => route('buyer.dashboard'),
        };
    }
}
