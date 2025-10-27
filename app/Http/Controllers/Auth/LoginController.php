<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller {
    public function create() {
        return view('auth.login');
    }

      public function store(Request $request) 
    { 
        // Validasi input pengguna: email dan password harus diisi dan sesuai format 
        $credentials = $request->validate([ 
            'email' => ['required', 'email'], 
            'password' => ['required'], 
        ]); 
 
        if (Auth::attempt($credentials, $request->remember)) { 
            $request->session()->regenerate(); 
 
            return redirect()->intended('dashboard'); // Redirect ke Dashboard 
        } 
 
        // Jika gagal login 
        return back()->withErrors([ 
            'email' => 'Email atau password yang Anda masukkan salah.', 
        ]); 
    } 
 
    public function destroy(Request $request) 
    { 
        Auth::logout(); // Hapus status login 
 
        $request->session()->invalidate();        
        $request->session()->regenerateToken();  
 
        return redirect('/'); // Redirect ke welcome 
    } 
}
