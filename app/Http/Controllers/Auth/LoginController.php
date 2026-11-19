<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBerdasarkanRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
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

        
        if (!in_array($user->role, ['kasir', 'manajer'], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'username' => 'Akun ini tidak memiliki akses ke halaman staf.',
            ])->onlyInput('username');
        }

       
        $request->session()->regenerate();

        return $this->redirectBerdasarkanRole($user);
    }

   
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    
    private function redirectBerdasarkanRole(User $user)
    {
        return match ($user->role) {
            'manajer' => redirect('/manajer/dashboard'),
            'kasir' => redirect('/kasir/dashboard'),
            default => redirect('/'),
        };
    }
}