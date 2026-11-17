<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman Login
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses login Kasir dan Manajer
     */
    public function login(Request $request)
    {
        $expectedRole = $request->route('expectedRole');

        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'username' => 'Username atau password tidak sesuai.',
            ])->onlyInput('username');
        }

        $user = Auth::user();

        // Memastikan akun memiliki role staf yang sesuai
        if (
            !in_array($user->role, ['kasir', 'manajer'], true) ||
            ($expectedRole !== null && $user->role !== $expectedRole)
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Akun ini tidak memiliki akses ke halaman staf tersebut.',
            ])->onlyInput('username');
        }

        // Memperbarui session setelah login berhasil
        $request->session()->regenerate();

        if ($user->role === 'manajer') {
            return redirect('/manajer/dashboard');
        }

        return redirect('/kasir/dashboard');
    }

    /**
     * Memproses Logout pengguna
     */
    public function logout(Request $request)
    {
        $role = $request->user()?->role;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($role === 'manajer') {
            return redirect()->route('login.manajer');
        }

        if ($role === 'kasir') {
            return redirect()->route('login.kasir');
        }

        return redirect('/login');
    }
}
