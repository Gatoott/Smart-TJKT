<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumumanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if(!$user) {
            return redirect('/login');
        }
        
        if($user->role != 'admin') {
            return view('index');
        }

        $pengumuman = Pengumuman::all();

        return redirect('/', compact('pengumuman'));
    }

    public function store(Request $request) {
        $user = Auth::user();
        if(!$user){
            return view('login');
        }

        if($user->role != 'admin') {
            return view('index');
        }
        
        $request->validate([
            'judul' => 'required',
            'isi_pengumuman' => 'required',
            'tanggal' => 'required'
        ]);

        $pengumuman = Pengumuman::create([
            'judul' => $request->judul,
            'isi_pengumuman' => $request->isi_pengumuman,
            'tanggal' => $request->tanggal
        ]);

        return redirect('/')->with('berhasi', 'berhasil membuat pengumuman');
    }

    public function destroy(Request $request, $pengumuman_id)
    {
        $user = Auth::user();
        if(!$user) {
            return redirect('/login');
        }
        
        if($user->role != 'admin') {
            return view('index');
        }
        
        $pengumuman = Pengumuman::findOrFail($pengumuman_id);

        $pengumuman->delete();

        return redirect()->back()->with('berhasil', 'Berhasil menghapus pengumuman');
    }
}
