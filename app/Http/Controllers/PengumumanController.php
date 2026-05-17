<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function store(Request $request)
    {
        // Validasi yang bener sesuai form kita yang baru
        $request->validate([
            'judul' => 'required',
            'isi' => 'required'
        ]);

        // Simpan ke database
        Pengumuman::create([
            'judul' => $request->judul,
            'isi' => $request->isi
        ]);

        return back()->with('success', 'Pengumuman berhasil dibroadcast ke siswa!');
    }

    public function destroy($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->delete();

        return back()->with('success', 'Pengumuman berhasil dihapus dari papan informasi!');
    }
}