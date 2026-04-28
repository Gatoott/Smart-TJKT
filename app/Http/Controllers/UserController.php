<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // public function regis(Request $request) {
    //     $request->validate([
    //         'username' => 'required',
    //         'password' => 'required|confirmed'
    //     ]);

    //     $user = User::create([
    //         'username' => $request->username,
    //         'password' => $request->password
    //     ]);

    //     Auth::login($user);

    //     return redirect('/')->with('berhasil', 'Berhasil register');
    // }

    public function login(Request $request) {
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if(Auth::attempt($validated)) {
            return redirect('/dashboard')->with('Berhasil login');
        }

        return back()->with('error', 'username atau password salah!')->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
