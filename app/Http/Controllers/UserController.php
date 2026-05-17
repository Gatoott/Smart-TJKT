<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function login(Request $request) {
        $validated = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if(Auth::attempt($validated)) {
            if (Auth::user()->role == 'admin') {
                return redirect('/dashboard-admin'); 
            } else {
                return redirect('/dashboard-siswa'); 
            }
        }

        return back()->with('error', 'username atau password salah!')->withInput();
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password), 
            'status_akun' => 'aktif' 
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required',
            'status_akun' => 'required'
        ]);

        // Pake cara manual gini bang biar PASTI tembus ke database
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status_akun = $request->status_akun;

        // Kalau password diisi, sekalian update. Kalau kosong, biarin aja
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return back()->with('success', 'Data pengguna berhasil diupdate!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == auth()->id()) {
            return back()->with('error', 'Aksi ditolak! Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus dari sistem!');
    }
}