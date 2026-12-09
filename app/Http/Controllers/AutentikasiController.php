<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AutentikasiController extends Controller
{
    public function halamanDaftar()
    {
        return view('autentikasi.daftar');
    }

    public function prosesDaftar(Request $permintaan)
    {
        $permintaan->validate(
            [
                'name'     => 'required|max:100',
                'email'    => 'required|email|unique:users,email',
                'password' => 'required|min:6|confirmed',
            ],
            [
                'name.required'      => 'Nama wajib diisi.',
                'email.required'     => 'Email wajib diisi.',
                'email.email'        => 'Format email tidak valid.',
                'email.unique'       => 'Email ini sudah terdaftar.',
                'password.required'  => 'Kata sandi wajib diisi.',
                'password.min'       => 'Kata sandi minimal 6 karakter.',
                'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            ]
        );

        $pengguna = User::create([
            'name'     => $permintaan->name,
            'email'    => $permintaan->email,
            'password' => Hash::make($permintaan->password),
        ]);

        Auth::login($pengguna);

        return redirect('/daftar-tugas')->with('sukses', 'Selamat datang, ' . $pengguna->name . '!');
    }

    public function halamanMasuk()
    {
        return view('autentikasi.masuk');
    }

    public function prosesMasuk(Request $permintaan)
    {
        $dataLogin = $permintaan->validate(
            [
                'email'    => 'required|email',
                'password' => 'required',
            ],
            [
                'email.required'    => 'Email wajib diisi.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]
        );

        if (Auth::attempt($dataLogin)) {
            $permintaan->session()->regenerate();
            return redirect()->intended('/daftar-tugas');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah.',
        ])->onlyInput('email');
    }

    public function keluar(Request $permintaan)
    {
        Auth::logout();
        $permintaan->session()->invalidate();
        $permintaan->session()->regenerateToken();

        return redirect('/masuk')->with('sukses', 'Kamu sudah keluar dari akun.');
    }
}