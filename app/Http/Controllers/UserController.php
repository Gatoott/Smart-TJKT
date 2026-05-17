<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Notifikasi;
use App\Models\Peminjaman; 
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
            $user = Auth::user();

            // 🔥 CEK KALAU AKUN MASIH PENDING
            if ($user->status_akun == 'pending') {
                Auth::logout();
                return back()->with('error', 'Akun kamu masih PENDING! Silakan tunggu Admin menyetujui akunmu.')->withInput();
            }

            // 🔥 CEK KALAU AKUN DIBANNED
            if ($user->status_akun == 'banned') {
                Auth::logout();
                return back()->with('error', 'Akses Ditolak! Akun kamu telah di-BANNED oleh Admin.')->withInput();
            }

            // Kalau aman, masukin sesuai role
            if ($user->role == 'admin') {
                return redirect('/dashboard-admin'); 
            } else {
                return redirect('/dashboard-siswa'); 
            }
        }

        return back()->with('error', 'Username atau password salah!')->withInput();
    }

    // 🔥 FUNGSI BUAT PROSES FORM REGISTER SISWA
    public function registerProses(Request $request) {
        $request->validate([
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:4'
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => 'siswa', // Otomatis jadi siswa
            'password' => bcrypt($request->password),
            'status_akun' => 'pending' // 🔥 KUNCI: Statusnya ngantri dulu
        ]);

        return redirect('/')->with('success', 'Pendaftaran berhasil! Silakan tunggu Admin mengonfirmasi akunmu sebelum bisa Login.');
    }

    // 🔥 FUNGSI BUAT ADMIN NGE-KLIK TOMBOL ACC
    public function approve($id) {
        $user = User::findOrFail($id);
        $user->update(['status_akun' => 'aktif']);

        // Rekam Jejak
        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Approve Akun: ' . $user->name,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Edit User'
        ]);

        return back()->with('success', 'Akun siswa berhasil dikonfirmasi dan diaktifkan!');
    }

    public function store(Request $request)
    {
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'role' => $request->role,
            'password' => bcrypt($request->password), 
            'status_akun' => 'aktif' // Kalau admin yang bikin, langsung aktif
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Akun Baru: ' . $request->name . ' (' . $request->role . ')',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'User Baru'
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

        $statusLama = $user->status_akun; 

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status_akun = $request->status_akun;

        if ($request->password) {
            $user->password = bcrypt($request->password);
        }

        $keteranganAksi = 'Edit Profil: ' . $request->name;

        if ($statusLama != 'banned' && $request->status_akun == 'banned') {
            $keteranganAksi = 'BANNED AKUN: ' . $request->name;
            Notifikasi::create(['user_id' => $user->id, 'tipe' => 'peringatan', 'pesan' => 'AKUN DITANGGUHKAN oleh Admin.']);
        }
        
        if ($statusLama == 'banned' && $request->status_akun == 'aktif') {
            $keteranganAksi = 'UNBANNED AKUN: ' . $request->name;
            Notifikasi::create(['user_id' => $user->id, 'tipe' => 'info', 'pesan' => 'PEMULIHAN AKUN: Akun Anda telah diaktifkan kembali.']);
        }

        $user->save();

        Peminjaman::create([
            'user_id' => Auth::id(), 'alat' => $keteranganAksi, 'tanggal_pinjam' => now(), 'tanggal_kembali' => now(), 'status' => 'Edit User'
        ]);

        return back()->with('success', 'Data pengguna berhasil diupdate!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id == auth()->id()) {
            return back()->with('error', 'Aksi ditolak! Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $namaUser = $user->name; 
        $user->delete();

        Peminjaman::create([
            'user_id' => Auth::id(), 'alat' => 'Hapus Akun: ' . $namaUser, 'tanggal_pinjam' => now(), 'tanggal_kembali' => now(), 'status' => 'Hapus Data'
        ]);

        return back()->with('success', 'Pengguna berhasil dihapus dari sistem!');
    }
}