<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // cek user login
        $user = Auth::user();
        if(!$user) {
            return redirect('/login');
        }
        
        // kalo buakn admin pindah halaman
        if($user->role != 'admin') {
            return view('index');
        }

        $peminjaman = Peminjaman::all();

        return redirect('/', compact('peminjaman'));
    }

    public function store(Request $request) {
        // cek user login
        $user = Auth::user();
        if(!$user){
            return view('login');
        }

        // kalo buakn admin pindah halaman
        if($user->role != 'admin') {
            return view('index');
        }
        
        $request->validate([
            'nama_peminjam' => 'required',
            'kelas' => 'required|numeric',
            'jurusan' => 'required',
            'alat' => 'required',
            'tanggal' => 'required',
        ]);

        $peminjaman = Peminjaman::create([
            'nama_peminjam' => $request->nama_peminjama,
            'kelas' => $request->kelas,,
            'jurusan' => $request->jurusan,
            'alat' => $request->alat,
            'tanggal' => $request->tanggal,
        ]);

        return redirect('/')->with('berhasi', 'berhasil membuat agenda');
    }

    public function destroy(Request $request, $prminaman_id)
    {
        // cek user login
        $user = Auth::user();
        if(!$user) {
            return redirect('/login');
        }
        
        // kalo buakn admin pindah halaman
        if($user->role != 'admin') {
            return view('index');
        }
        
        $peminjaman = Peminjaman::findOrFail($prminaman_id);

        $peminjaman->delete();

        return redirect()->back()->with('berhasil', 'Berhasil menghapus polling');
    }
}
