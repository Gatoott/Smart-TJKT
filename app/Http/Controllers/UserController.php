<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function regis(Request $request) {
        // buat validasi 
        $request->validate([
            'username' => 'required',
            'password' => 'required|confirmed'
        ]);

        // nge input data user ke database
        $user = User::create([
            'username' => $request->username,
            'password' => $request->password
        ]);

        // si user lgsng login 
        Auth::login($user);

        return redirect('/')->with('berhasil', 'Berhasil register');
    }

    public function login(Request $request) {
        // validasi
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        // kalo usr bener pindh halaman
        if(Auth::attempt($validated)) {
            return redirect('/')->with('Berhasil login');
        }

        // kalo salah muncul ini
        return back()->with('error', 'username atau password salah!')->withInput();
    }
}
