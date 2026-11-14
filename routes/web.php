
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;

// Route untuk menampilkan halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route GET untuk menampilkan halaman login umum
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

// Route GET untuk halaman login Manajer
Route::get('/login/manajer', function () {
    return view('auth.login-manajer');
})->name('login.manajer');

// Route GET untuk halaman login Kasir
Route::get('/login/kasir', function () {
    return view('auth.login-kasir');
})->name('login.kasir');

// Route POST untuk memproses login Manajer
Route::post('/login/manajer', [LoginController::class, 'login'])
    ->defaults('expectedRole', 'manajer')
    ->name('login.manajer.process');

// Route POST untuk memproses login Kasir
Route::post('/login/kasir', [LoginController::class, 'login'])
    ->defaults('expectedRole', 'kasir')
    ->name('login.kasir.process');

// Route POST untuk login umum
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

// Route untuk logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Route sementara untuk menguji login Manajer
Route::get('/manajer/dashboard', function () {
    abort_unless(Auth::user()?->role === 'manajer', 403);

    return 'Login Manajer berhasil!';
})->middleware('auth');

// Route sementara untuk menguji login Kasir
Route::get('/kasir/dashboard', function () {
    abort_unless(Auth::user()?->role === 'kasir', 403);

    return 'Login Kasir berhasil!';
})->middleware('auth');
