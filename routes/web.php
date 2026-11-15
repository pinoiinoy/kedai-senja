<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Manajer\DashboardController;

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

// Dashboard Kasir
Route::get('/kasir/dashboard', function () {
    abort_unless(Auth::user()?->role === 'kasir', 403);

    return view('kasir.dashboard');
})->middleware('auth')->name('kasir.dashboard');

