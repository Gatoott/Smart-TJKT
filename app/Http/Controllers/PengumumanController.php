<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Peminjaman; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'isi' => 'required'
        ]);

        Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Pengumuman: ' . $request->judul,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Pengumuman'
        ]);

        return back()->with('success', 'Pengumuman berhasil dibroadcast ke siswa!');
    }

    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $judul = $pengumuman->judul; 
        
        $pengumuman->delete();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Pengumuman: ' . $judul,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Pengumuman'
        ]);

        return back()->with('success', 'Pengumuman berhasil dihapus dari papan informasi!');
    }
}