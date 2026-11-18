
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ChangePasswordController;

use App\Http\Controllers\Kasir\MenuController as KasirMenuController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;

use App\Http\Controllers\Manajer\DashboardController;
use App\Http\Controllers\Manajer\MenuController;
use App\Http\Controllers\Manajer\BahanBakuController;
use App\Http\Controllers\Manajer\ResepController;
use App\Http\Controllers\Manajer\CatatanRestokController;
use App\Http\Controllers\Manajer\LaporanController;
use App\Http\Controllers\Manajer\PengadaanController;
use App\Http\Controllers\Manajer\StokMasukController;
use App\Http\Controllers\Manajer\SupplierController;
use App\Http\Controllers\Kasir\PesananController;
use App\Http\Controllers\Kasir\ResetPasswordController;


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
Route::get('/kasir/dashboard', [KasirDashboardController::class, 'index'])
    ->middleware(['auth', 'kasir'])
    ->name('kasir.dashboard');


// Grup route Manajer
Route::middleware(['auth', 'manajer'])
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {

        Route::post('/catatan-restok', [CatatanRestokController::class, 'store'])
            ->name('catatan-restok.store');

        // Pengadaan bahan baku
        Route::get('/pengadaan', [PengadaanController::class, 'index'])
            ->name('pengadaan.index');
        
        // Sinkronisasi harga bahan baku dari API Supplier (Varian C)
        Route::post('/bahan-baku/sinkronisasi', [BahanBakuController::class, 'sinkronisasiHargaSupplier'])
            ->name('bahan-baku.sinkronisasi');

        Route::get('/pengadaan/buat', [PengadaanController::class, 'create'])
            ->name('pengadaan.create');

        Route::post('/pengadaan', [PengadaanController::class, 'store'])
            ->name('pengadaan.store');

        Route::get('/pengadaan/{id}', [PengadaanController::class, 'show'])
            ->whereNumber('id')
            ->name('pengadaan.show');

        Route::post('/pengadaan/{id}/terima', [PengadaanController::class, 'receive'])
            ->whereNumber('id')
            ->name('pengadaan.terima');

        Route::get('/pengadaan/{id}/retur', [PengadaanController::class, 'showReturn'])
            ->whereNumber('id')
            ->name('pengadaan.retur');

        Route::post('/pengadaan/{id}/retur', [PengadaanController::class, 'markReturned'])
            ->whereNumber('id')
            ->name('pengadaan.retur.proses');

        Route::resource('/supplier', SupplierController::class)
            ->except(['show'])
            ->parameters(['supplier' => 'id'])
            ->names('supplier');

        // Stok masuk
        Route::get('/stok-masuk', [StokMasukController::class, 'index'])
            ->name('stok-masuk');

        Route::post('/stok-masuk', [StokMasukController::class, 'store'])
            ->name('stok-masuk.store');

        // Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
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

        // Proses simpan pesanan
        Route::post('/pesanan', [PesananController::class, 'store'])
            ->name('pesanan.store');

        // Detail pesanan
        Route::get('/pesanan/{id}', [PesananController::class, 'show'])
            ->whereNumber('id')
            ->name('pesanan.show');

        Route::put('/pesanan/{id}/status', [PesananController::class, 'updateStatus'])
            ->whereNumber('id')
            ->name('pesanan.status');

        // Batalkan pesanan
        Route::get('/pesanan/{id}/batalkan', [PesananController::class, 'showCancellation'])
            ->whereNumber('id')
            ->name('pesanan.batal');

        Route::post('/pesanan/{id}/batalkan', [PesananController::class, 'cancel'])
            ->whereNumber('id')
            ->name('pesanan.batal.proses');

        // Pembayaran pesanan
        Route::get('/pesanan/{id}/pembayaran', [PesananController::class, 'showPayment'])
            ->whereNumber('id')
            ->name('pesanan.pembayaran');

        Route::post('/pesanan/{id}/pembayaran', [PesananController::class, 'processPayment'])
            ->whereNumber('id')
            ->name('pesanan.pembayaran.proses');

        // Daftar menu
        Route::get('/menu', [KasirMenuController::class, 'index'])
            ->name('menu');


        // Reset password pelanggan
        Route::get('/reset-password', fn () => view('kasir.reset-password'))
            ->name('reset-password');

        Route::post('/reset-password', [ResetPasswordController::class, 'store'])
            ->name('reset-password.process');


        // Ganti password Kasir
        Route::get('/ganti-password', fn () => view('kasir.password'))
            ->name('password');

        Route::post('/ganti-password', [ChangePasswordController::class, 'update'])
            ->name('password.update');
    });
