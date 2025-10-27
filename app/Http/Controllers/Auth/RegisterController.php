<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisterController extends Controller{
    public function create(){
        return view('auth.register');
    }
     public function store(Request $request) 
    { 
        $request->validate([ 
            'name' => ['required', 'string', 'max:255'],                           
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'], 
            'password' => ['required', 'confirmed', Rules\Password::defaults()],  
        ]); 
 
        // Membuat user baru di database dengan data yang sudah divalidasi 
        $user = User::create([ 
            'name' => $request->name,                                    
            'email' => $request->email,                                  
            'password' => Hash::make($request->password),               

        ]); 
 
        // Memicu event bahwa user baru telah berhasil mendaftar 
        event(new Registered($user)); 
 
        // Langsung login user tersebut setelah mendaftar 
        Auth::login($user); 
 
        // REdirect Ke Dashboard 
        return redirect()->route('dashboard'); 
    } 
} 
