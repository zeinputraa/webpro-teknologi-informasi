<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('products.index');
        }

        return view('login');
    }

    // Proses autentikasi
    public function auth(Request $request)
    {
        $request->validate([
            'em'  => 'required|email',
            'pwd' => 'required|string',
        ]);

        $credentials = [
            'email' => $request->input('em'),
            'password' => $request->input('pwd'),
        ];

        if (Auth::attempt($credentials)) {
            // Regenerate session untuk mencegah session fixation
            $request->session()->regenerate();

            return redirect()->route('products.index')
                             ->with('success', 'Selamat datang, ' . Auth::user()->name);
        }

        return redirect()->route('login')
                         ->with('msg', 'Email atau password salah')
                         ->withInput($request->only('em'));
    }
}
