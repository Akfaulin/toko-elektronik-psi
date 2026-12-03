<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required']
        ]);
        if (Auth::attempt($credentials, true)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            // Cek apakah user aktif
            if (!$user->aktif) {
                Auth::logout();
                return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi Admin.'])->onlyInput('email');
            }
            
            // Redirect berdasarkan role
            if ($user->isAdmin()) {
                return redirect()->intended('/');
            } elseif ($user->isKasir()) {
                return redirect()->intended('/penjualan');
            }
            
            return redirect()->intended('/');
        }
        return back()->withErrors(['email' => 'Email atau password salah. Silakan coba lagi.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:pengguna,email'],
            'password' => ['required','string','min:6'],
            'peran' => ['required','in:admin,kasir']
        ]);
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect('/');
    }
}
