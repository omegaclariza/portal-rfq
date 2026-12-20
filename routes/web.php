<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RfqController;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Beranda Publik
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $officialSlugs = [
        'alat-survei-dan-pemetaan',
        'alat-uji-konstruksi',
        'perlengkapan-k3',
        'alat-bantu-lapangan',
    ];

    $categories = Category::whereIn('slug', $officialSlugs)
        ->withCount('products')
        ->orderBy('name')
        ->get();

    $products = Product::with('category')
        ->whereHas('category', fn ($q) => $q->whereIn('slug', $officialSlugs))
        ->orderBy('id')
        ->take(8)
        ->get();

    return view('welcome', compact('categories', 'products'));
})->name('home');

/*
|--------------------------------------------------------------------------
| Katalog Produk & Keranjang RFQ (Terbuka Tanpa Login, Disimpan di Sesi)
|--------------------------------------------------------------------------
*/
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{sku}', [KatalogController::class, 'show'])->name('katalog.show');

Route::get('/keranjang', [RfqController::class, 'cart'])->name('rfq.cart');
Route::post('/keranjang/tambah', [RfqController::class, 'addToCart'])->name('rfq.cart.add');
Route::post('/keranjang/update', [RfqController::class, 'updateCart'])->name('rfq.cart.update');
Route::delete('/keranjang/hapus/{productId}', [RfqController::class, 'removeFromCart'])->name('rfq.cart.remove');
Route::get('/keranjang/ajukan', [RfqController::class, 'proceedFromCart'])->name('rfq.cart.proceed');

/*
|--------------------------------------------------------------------------
| Pengalihan Dashboard Utama
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('katalog.index');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rute Terautentikasi — Pengajuan & Riwayat Penawaran (Klien & Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:klien,admin'])->group(function () {
    Route::get('/penawaran/buat', [RfqController::class, 'create'])->name('rfq.create');
    Route::post('/penawaran', [RfqController::class, 'store'])->name('rfq.store');
    Route::get('/penawaran/riwayat', [RfqController::class, 'history'])->name('rfq.history');
});

/*
|--------------------------------------------------------------------------
| Rute Terautentikasi — Admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Profil Pengguna
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
