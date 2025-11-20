<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($data)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat Datang Admin');
            } elseif ($user->role === 'pembimbing') {
                return redirect()->route('pembimbing.dashboard')->with('success', 'Selamat Datang Pembimbing');
            } elseif ($user->role === 'siswa'){
                return redirect()->route('siswa.dashboard')->with('success', 'Selamat Datang Siswa');
            } else {
                Auth::logout();
                return redirect()->route('login')->withErrors('Role pengguna tidak dikenal.');
            }
        }
        return back()->withErrors(['email' => 'Email atau Password Salah!'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerate();
        return redirect()->route('login')->with('success', 'Anda Berhasil Logout');
    }
}
