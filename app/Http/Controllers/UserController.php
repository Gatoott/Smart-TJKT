<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status_akun == 'pending') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('error', 'Akun Anda belum disetujui oleh admin!');
            }

            if ($user->status_akun == 'banned') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->with('error', 'Akun Anda telah di-banned!');
            }

            if ($user->role == 'admin') {
                return redirect()->intended('/dashboard-admin');
            }

            return redirect()->intended('/dashboard-siswa');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }

    public function registerProses(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => 'siswa',
            'password' => bcrypt($request->password),
            'status_akun' => 'pending'
        ]);

        return redirect('/')->with('success', 'Registrasi berhasil! Silakan tunggu admin menyetujui akun Anda.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'role' => 'required|in:admin,siswa',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password),
            'status_akun' => 'aktif'
        ]);

        return back()->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'role' => 'required|in:admin,siswa',
            'status_akun' => 'required|in:aktif,banned,pending',
        ]);

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        $user->update($data);
        return back()->with('success', 'Data pengguna berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus!');
    }

    public function approve(string $id)
    {
        $user = User::findOrFail($id);
        $user->update(['status_akun' => 'aktif']);
        return back()->with('success', 'Akun berhasil disetujui!');
    }
}