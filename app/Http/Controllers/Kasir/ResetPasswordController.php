<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResetPasswordController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_hp' => ['required', 'string', 'regex:/^\+?[0-9]{10,15}$/'],
        ], [
            'no_hp.regex' => 'Nomor HP harus berisi 10 sampai 15 digit.',
        ]);

        $nomorHp = preg_replace('/\D+/', '', $validated['no_hp']);
        if (str_starts_with($nomorHp, '62')) {
            $nomorHp = '0' . substr($nomorHp, 2);
        }

        $pelanggan = User::query()
            ->where('role', 'pelanggan')
            ->where('no_hp', $nomorHp)
            ->first();

        if (!$pelanggan) {
            return back()
                ->withInput()
                ->withErrors(['no_hp' => 'Akun pelanggan dengan nomor HP tersebut tidak ditemukan.']);
        }

        $temporaryPassword = Str::password(12, symbols: false);
        $pelanggan->password = $temporaryPassword;
        $pelanggan->wajib_ganti_password = true;
        $pelanggan->save();

        return redirect()
            ->route('kasir.reset-password')
            ->with('temporary_password', $temporaryPassword);
    }
}
