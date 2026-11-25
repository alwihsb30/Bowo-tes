<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Bank Sampah Digital BOWO
|--------------------------------------------------------------------------
| Terorganisir berdasarkan hak akses dan modul fitur:
| 1. Modul Publik (Landing page & Leaderboard)
| 2. Modul Autentikasi (Login, Register, Logout)
| 3. Modul Nasabah (Dashboard, Setor Sampah, Riwayat)
| 4. Modul Admin (Dashboard, Verifikasi, Jenis Sampah, Laporan)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. MODUL PUBLIK
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/leaderboard', [HomeController::class, 'leaderboard'])->name('leaderboard');

// ==========================================
// 2. MODUL AUTENTIKASI
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// 3. MODUL NASABAH
// ==========================================
Route::middleware(['auth', 'role:nasabah'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [NasabahController::class, 'dashboard'])->name('dashboard');
    Route::get('/setor', [NasabahController::class, 'setorForm'])->name('setor');
    Route::post('/setor', [NasabahController::class, 'setor'])->name('setor.store');
    Route::get('/riwayat', [NasabahController::class, 'riwayat'])->name('riwayat');
    Route::get('/profil', [NasabahController::class, 'profil'])->name('profil');
    Route::put('/profil', [NasabahController::class, 'updateProfil'])->name('profil.update');
});

// ==========================================
// 4. MODUL ADMIN
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/verifikasi/{deposit_id?}', [AdminController::class, 'verify'])->name('verify');
    Route::get('/jenis-sampah', [AdminController::class, 'wastes'])->name('wastes');
    Route::post('/jenis-sampah', [AdminController::class, 'saveWaste'])->name('wastes.store');
    Route::match(['get', 'post', 'delete'], '/jenis-sampah/{id}/hapus', [AdminController::class, 'deleteWaste'])->name('wastes.delete');
    Route::get('/laporan', [AdminController::class, 'reports'])->name('reports');
});