<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\LaporanController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// =========================
// 🔐 Authentication Routes
// =========================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// =========================
// 👤 Guest Mode
// =========================
Route::get('/guest-login', [AuthController::class, 'guestLogin'])->name('guest.login');


// =========================
// 🏠 Beranda - Bisa diakses semua orang
// =========================
Route::get('/', function () {
    $backgroundImage = \App\Models\Setting::get('background_image', 'kafe.jpg');
    return view('beranda', compact('backgroundImage'));
})->name('home');


// =========================
// 🍽️ Menu untuk Semua (guest & customer)
// =========================
Route::get('/menu', [MenuController::class, 'showToCustomer'])->name('menu.pembeli');


// =========================
// 📄 Halaman statis (bisa diakses semua orang)
// =========================
Route::view('/tentang', 'tentang')->name('tentang');
Route::view('/kontak', 'kontak')->name('kontak');
Route::view('/pembayaran', 'pembayaran')->name('pembayaran');


// =========================
// 🧑‍🍳 Menu Admin - Hanya Admin
// =========================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    Route::resource('menu', MenuController::class);
    
    Route::get('/history', [TransaksiController::class, 'index'])->name('history.index');
    Route::delete('/history/{id}', [TransaksiController::class, 'destroy'])->name('history.destroy');
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');
    Route::post('/profile/update-background', [ProfileController::class, 'updateBackground'])->name('profile.updateBackground');
});


// =========================
// 🛒 Pesanan & Pembayaran - Hanya Customer (sudah login)
// =========================
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/pembeli/dashboard', function () {
        return redirect()->route('menu.pembeli');
    })->name('pembeli.dashboard');
    
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
    Route::patch('/pesanan/{pesanan}', [PesananController::class, 'update'])->name('pesanan.update');
    Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])->name('pesanan.destroy');
    Route::delete('/pesanan', [PesananController::class, 'clear'])->name('pesanan.clear');
    Route::get('/pesanan/total', [PesananController::class, 'getTotal'])->name('pesanan.total');
    Route::post('/proses-pembayaran', [PesananController::class, 'prosesPembayaran'])->name('proses-pembayaran');
});