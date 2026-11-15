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
        // Menampilkan halaman login
        return view('auth.login');
    }

    /**
     * Memproses data Login yang dikirim oleh pengguna
     */
    public function login(Request $request)
    {

       $expectedRole = $request->route('expectedRole');

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Memeriksa kecocokan email dan password dengan data di database
        if (!Auth::attempt($credentials)) {
            // Mengembalikan pengguna ke halaman login jika tidak cocok
            return back()->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])->onlyInput('email');
        }

        // Mengambil data pengguna yang berhasil login
        $user = Auth::user();

        
         if (
            !in_array($user->role, ['kasir', 'manajer'], true) ||
            ($expectedRole !== null && $user->role !== $expectedRole)
        ) {
          
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withErrors([
                'email' => 'Akun ini tidak memiliki akses ke website staf.',
            ])->onlyInput('email');
        }

        // Memperbarui session ID setelah login berhasil
        $request->session()->regenerate();

        // Mengarahkan manajer ke dashboard manajer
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
        // Mengeluarkan pengguna dari sistem
        Auth::logout();

        // Menghapus session lama pengguna
        $request->session()->invalidate();

        // Membuat token CSRF baru untuk keamanan
        $request->session()->regenerateToken();

        if ($role === 'manajer') {
            return redirect()->route('login.manajer');

        }

        if ($role === 'kasir') {
            return redirect()->route('login.kasir');
        }

        // Mengarahkan pengguna kembali ke halaman login
        return redirect('/login');
    }
}
