<?php

namespace App\Http\Controllers;

use App\Models\Agenda; 
use App\Models\Peminjaman; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if(!$user) { return redirect('/login'); }
        if($user->role != 'admin') { return view('index'); }

        $agenda = Agenda::all();
        return view('dashboard-admin', compact('agenda'));
    }

    public function store(Request $request) {
        $user = Auth::user();
        if(!$user){ return redirect('/login'); }
        if($user->role != 'admin') { return view('index'); }
        
        $request->validate([
            'nama_kegiatan' => 'required',
            'tanggal' => 'required'
        ]);

        Agenda::create([
            'nama_kegiatan' => $request->nama_kegiatan, 
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Agenda: ' . $request->nama_kegiatan,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Agenda'
        ]);

        return back()->with('berhasil', 'Berhasil membuat agenda');
    }

    public function destroy(Request $request, $agenda_id)
    {
        $user = Auth::user();
        if(!$user) { return redirect('/login'); }
        if($user->role != 'admin') { return view('index'); }

        $agenda = Agenda::findOrFail($agenda_id);
        $namaKegiatan = $agenda->nama_kegiatan; 
        $agenda->delete();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Agenda: ' . $namaKegiatan,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Agenda'
        ]);

        return redirect()->back()->with('berhasil', 'Berhasil menghapus agenda');
    }
}