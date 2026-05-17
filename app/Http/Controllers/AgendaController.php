<?php

namespace App\Http\Controllers;

use App\Models\Agenda; // Sudah aman ter-import dari Models
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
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

        $agenda = Agenda::all();

        // Ganti redirect() bawaan lu yang salah sintaks pake view() biar bener nampilinya
        return view('dashboard-admin', compact('agenda'));
    }

    public function store(Request $request) {
        $user = Auth::user();
        if(!$user){
            return redirect('/login'); // Ganti redirect biar seragam
        }

        if($user->role != 'admin') {
            return view('index');
        }
        
        $request->validate([
            'nama_kegiatan' => 'required', // Ganti jadi nama_kegiatan sesuai DB
            'tanggal' => 'required'
        ]);

        Agenda::create([
            'nama_kegiatan' => $request->nama_kegiatan, // Sesuaikan kolom DB baru lu bang
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('berhasil', 'Berhasil membuat agenda');
    }

    public function destroy(Request $request, $agenda_id)
    {
        $user = Auth::user();
        if(!$user) {
            return redirect('/login');
        }
        
        if($user->role != 'admin') {
            return view('index');
        }

        $agenda = Agenda::findOrFail($agenda_id);
        $agenda->delete();

        return redirect()->back()->with('berhasil', 'Berhasil menghapus agenda');
    }
}