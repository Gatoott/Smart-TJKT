<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BarangController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        if(!$user || $user->role != 'admin') { return redirect('/'); }

        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|numeric|min:0',
            'tipe_barang' => 'required|in:reusable,consumable',
        ]);

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'merek' => $request->merek,
            'stok' => $request->stok,
            'tipe_barang' => $request->tipe_barang,
        ]);

        Peminjaman::create([
            'user_id' => $user->id,
            'barang_id' => null,
            'alat' => 'Tambah Master Barang: ' . $request->nama_barang,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Tambah Data'
        ]);

        return back()->with('success', $request->nama_barang . ' berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        if(!$user || $user->role != 'admin') { return redirect('/'); }

        $request->validate([
            'nama_barang' => 'required',
            'stok' => 'required|numeric|min:0',
            'tipe_barang' => 'required|in:reusable,consumable',
        ]);

        $barang = Barang::findOrFail($id);
        $namaLama = $barang->nama_barang;
        
        $barang->update([
            'nama_barang' => $request->nama_barang,
            'merek' => $request->merek,
            'stok' => $request->stok,
            'tipe_barang' => $request->tipe_barang,
        ]);

        Peminjaman::create([
            'user_id' => $user->id,
            'barang_id' => null,
            'alat' => 'Update Data Barang: ' . $namaLama,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Edit Data'
        ]);

        return back()->with('success', 'Data ' . $request->nama_barang . ' berhasil diupdate!');
    }

    public function destroy(string $id)
    {
        $user = Auth::user();
        if(!$user || $user->role != 'admin') { return redirect('/'); }

        $barang = Barang::findOrFail($id);
        $namaBarang = $barang->nama_barang;

        $barang->delete();

        Peminjaman::create([
            'user_id' => $user->id,
            'barang_id' => null,
            'alat' => 'Hapus Master Barang: ' . $namaBarang,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Data'
        ]);

        return back()->with('success', $namaBarang . ' berhasil dihapus!');
    }
}