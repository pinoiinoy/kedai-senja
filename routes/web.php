
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ChangePasswordController;

use App\Http\Controllers\Kasir\MenuController as KasirMenuController;

use App\Http\Controllers\Manajer\DashboardController;
use App\Http\Controllers\Manajer\MenuController;
use App\Http\Controllers\Manajer\BahanBakuController;
use App\Http\Controllers\Manajer\ResepController;
use App\Http\Controllers\Kasir\PesananController;


// Halaman utama
Route::get('/', function () {
    return view('welcome');
});


// Login umum
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');


// Halaman login Manajer
Route::get('/login/manajer', function () {
    return view('auth.login-manajer');
})->name('login.manajer');


// Halaman login Kasir
Route::get('/login/kasir', function () {
    return view('auth.login-kasir');
})->name('login.kasir');


// Proses login Manajer
Route::post('/login/manajer', [LoginController::class, 'login'])
    ->defaults('expectedRole', 'manajer')
    ->name('login.manajer.process');


// Proses login Kasir
Route::post('/login/kasir', [LoginController::class, 'login'])
    ->defaults('expectedRole', 'kasir')
    ->name('login.kasir.process');


// Proses login umum
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// Dashboard Manajer
Route::get('/manajer/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.dashboard');


// Kelola menu Manajer
Route::get('/manajer/menu', [MenuController::class, 'index'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.index');


// Tambah menu
Route::get('/manajer/menu/tambah', [MenuController::class, 'create'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.create');


// Proses simpan menu
Route::post('/manajer/menu', [MenuController::class, 'store'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.store');


// Form edit menu
Route::get('/manajer/menu/{menu}/edit', [MenuController::class, 'edit'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.edit');


// Proses update menu
Route::put('/manajer/menu/{menu}', [MenuController::class, 'update'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.update');


// Kelola formula resep untuk menu
Route::get('/manajer/menu/{menu}/resep', [ResepController::class, 'edit'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.resep.edit');

Route::post('/manajer/menu/{menu}/resep', [ResepController::class, 'store'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.resep.store');

Route::put('/manajer/menu/{menu}/resep', [ResepController::class, 'update'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.resep.update');


// Hapus menu
Route::delete('/manajer/menu/{menu}', [MenuController::class, 'destroy'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.menu.destroy');


// Kelola bahan baku Manajer
Route::get('/manajer/bahan-baku', [BahanBakuController::class, 'index'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.bahan-baku.index');


// Tambah bahan baku
Route::get('/manajer/bahan-baku/tambah', [BahanBakuController::class, 'create'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.bahan-baku.create');


// Menyimpan bahan baku baru
Route::post('/manajer/bahan-baku', [BahanBakuController::class, 'store'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.bahan-baku.store');


// Form edit bahan baku
Route::get('/manajer/bahan-baku/{id}/edit', [BahanBakuController::class, 'edit'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.bahan-baku.edit');


// Memperbarui data bahan baku
Route::put('/manajer/bahan-baku/{id}', [BahanBakuController::class, 'update'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.bahan-baku.update');


// Hapus bahan baku
Route::delete('/manajer/bahan-baku/{id}', [BahanBakuController::class, 'destroy'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.bahan-baku.destroy');


// Dashboard Kasir
Route::get('/kasir/dashboard', function () {
    abort_unless(Auth::user()?->role === 'kasir', 403);

    return view('kasir.dashboard');
})->middleware('auth')->name('kasir.dashboard');


// Grup route Manajer
Route::middleware(['auth', 'manajer'])
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {

        // Pengadaan bahan baku
        Route::get('/pengadaan', fn () => view('manajer.pengadaan.index'))
            ->name('pengadaan.index');

        Route::get('/pengadaan/buat', fn () => view('manajer.pengadaan.create'))
            ->name('pengadaan.create');

        Route::get('/pengadaan/{id}', fn ($id) => view('manajer.pengadaan.show', ['id' => $id]))
            ->whereNumber('id')
            ->name('pengadaan.show');

        Route::get('/pengadaan/{id}/retur', fn ($id) => view('manajer.pengadaan.retur', ['id' => $id]))
            ->whereNumber('id')
            ->name('pengadaan.retur');


        // Stok masuk
        Route::get('/stok-masuk', fn () => view('manajer.stok-masuk'))
            ->name('stok-masuk');


        // Laporan
        Route::get('/laporan', fn () => view('manajer.laporan'))
            ->name('laporan');


        // Ganti password Manajer
        Route::get('/ganti-password', fn () => view('manajer.password'))
            ->name('password');

        Route::post('/ganti-password', [ChangePasswordController::class, 'update'])
            ->name('password.update');
    });


// Grup route Kasir
Route::middleware(['auth', 'kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {

        // Buat pesanan
        Route::get('/pesanan/buat', [PesananController::class, 'create'])
    ->name('pesanan.create');

        // Detail pesanan
        Route::get('/pesanan/{id}', fn ($id) => view('kasir.pesanan.show', ['id' => $id]))
            ->whereNumber('id')
            ->name('pesanan.show');


        // Batalkan pesanan
        Route::get('/pesanan/{id}/batalkan', fn ($id) => view('kasir.pesanan.batal', ['id' => $id]))
            ->whereNumber('id')
            ->name('pesanan.batal');


        // Pembayaran pesanan
        Route::get('/pesanan/{id}/pembayaran', fn ($id) => view('kasir.pesanan.pembayaran', ['id' => $id]))
            ->whereNumber('id')
            ->name('pesanan.pembayaran');


        // Daftar menu
        Route::get('/menu', [KasirMenuController::class, 'index'])
            ->name('menu');


        // Reset password pelanggan
        Route::get('/reset-password', fn () => view('kasir.reset-password'))
            ->name('reset-password');


        // Ganti password Kasir
        Route::get('/ganti-password', fn () => view('kasir.password'))
            ->name('password');

        Route::post('/ganti-password', [ChangePasswordController::class, 'update'])
            ->name('password.update');
    });
