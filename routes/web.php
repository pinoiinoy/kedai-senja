<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Manajer\DashboardController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


Route::get('/manajer/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'manajer'])
    ->name('manajer.dashboard');

Route::get('/kasir/dashboard', function () {

    abort_unless(Auth::user()?->role === 'kasir', 403);

    return 'Login Kasir berhasil!';

})->middleware('auth');
