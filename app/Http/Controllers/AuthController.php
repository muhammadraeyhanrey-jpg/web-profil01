<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // LOGIN STATIS (TANPA DATABASE)
        if (
            $request->email === 'admin@gmail.com' &&
            $request->password === 'password'
        ) {
            // 🔐 SIMPAN STATUS LOGIN
            session(['is_login' => true]);

            return redirect()->route('home');
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function logout(Request $request)
    {
        session()->forget('is_login');
        return redirect()->route('login');
    }
}
