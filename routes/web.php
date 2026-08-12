<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/katalog', [PublicController::class, 'katalog'])->name('katalog');
Route::get('/produk/{produk}', [PublicController::class, 'produk'])->name('produk.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah/{produk}', [CartController::class, 'add'])->name('add');
    Route::patch('/update', [CartController::class, 'update'])->name('update');
    Route::delete('/hapus/{produk}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/kosongkan', [CartController::class, 'clear'])->name('clear');
});

Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pembeli', [BuyerController::class, 'dashboard'])->name('buyer.dashboard');
    Route::get('/pembeli/profil', [BuyerController::class, 'profile'])->name('buyer.profile');
    Route::put('/pembeli/profil', [BuyerController::class, 'updateProfile'])->name('buyer.profile.update');
    Route::post('/pembeli/pesanan/{pesanan}/batal', [BuyerController::class, 'cancel'])->name('buyer.order.cancel');
    Route::post('/pembeli/pesanan/{pesanan}/bukti', [BuyerController::class, 'uploadProof'])->name('buyer.order.proof');
    Route::post('/pembeli/pesanan/{pesanan}/ulasan', [BuyerController::class, 'review'])->name('buyer.order.review');
});
Route::get('/pesanan/{pesanan}/nota', [BuyerController::class, 'invoice'])->middleware('auth')->name('order.invoice');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/umkm', [AdminController::class, 'umkmIndex'])->name('umkm.index');
    Route::get('/umkm/tambah', [AdminController::class, 'umkmCreate'])->name('umkm.create');
    Route::post('/umkm', [AdminController::class, 'umkmStore'])->name('umkm.store');
    Route::get('/umkm/{umkm}/edit', [AdminController::class, 'umkmEdit'])->name('umkm.edit');
    Route::put('/umkm/{umkm}', [AdminController::class, 'umkmUpdate'])->name('umkm.update');
    Route::delete('/umkm/{umkm}', [AdminController::class, 'umkmDestroy'])->name('umkm.destroy');

    Route::get('/produk', [AdminController::class, 'productIndex'])->name('products.index');
    Route::get('/produk/tambah', [AdminController::class, 'productCreate'])->name('products.create');
    Route::post('/produk', [AdminController::class, 'productStore'])->name('products.store');
    Route::get('/produk/{produk}/edit', [AdminController::class, 'productEdit'])->name('products.edit');
    Route::put('/produk/{produk}', [AdminController::class, 'productUpdate'])->name('products.update');
    Route::delete('/produk/{produk}', [AdminController::class, 'productDestroy'])->name('products.destroy');

    Route::get('/pesanan', [AdminController::class, 'orders'])->name('orders');
    Route::patch('/pesanan/{pesanan}', [AdminController::class, 'updateOrder'])->name('orders.update');

    Route::get('/pengguna', [AdminController::class, 'users'])->name('users');
    Route::patch('/pengguna/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');

    Route::get('/log-aktivitas', [AdminController::class, 'logs'])->name('logs');
    Route::delete('/log-aktivitas', [AdminController::class, 'clearLogs'])->name('logs.clear');

    Route::get('/laporan', [AdminController::class, 'report'])->name('report');
    Route::get('/laporan/export', [AdminController::class, 'exportReport'])->name('report.export');
});

Route::prefix('penjual')->name('seller.')->middleware(['auth', 'role:penjual'])->group(function () {
    Route::get('/', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profil', [SellerController::class, 'profile'])->name('profile');
    Route::put('/profil', [SellerController::class, 'updateProfile'])->name('profile.update');

    Route::get('/produk', [SellerController::class, 'products'])->name('products');
    Route::get('/produk/tambah', [SellerController::class, 'productCreate'])->name('products.create');
    Route::post('/produk', [SellerController::class, 'productStore'])->name('products.store');
    Route::get('/produk/{produk}/edit', [SellerController::class, 'productEdit'])->name('products.edit');
    Route::put('/produk/{produk}', [SellerController::class, 'productUpdate'])->name('products.update');
    Route::delete('/produk/{produk}', [SellerController::class, 'productDestroy'])->name('products.destroy');

    Route::get('/pesanan', [SellerController::class, 'orders'])->name('orders');
    Route::patch('/pesanan/{pesanan}', [SellerController::class, 'updateOrder'])->name('orders.update');

    Route::get('/laporan', [SellerController::class, 'report'])->name('report');
    Route::get('/laporan/export', [SellerController::class, 'exportReport'])->name('report.export');
});
