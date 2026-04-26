<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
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

        $agenda = Agenda::all();

        return redirect('/', compact('agenda'));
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
            'nama_agenda' => 'required',
            'tanggal' => 'required'
        ]);

        $agenda = Agenda::create([
            'nama_agenda' => $request->nama_agenda,
            'tanggal' => $request->tanggal
        ]);

        return redirect('/')->with('berhasi', 'berhasil membuat agenda');
    }

    public function destroy(Request $request, $agenda_id)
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
        
        $agenda = Agenda::findOrFail($agenda_id);

        $agenda->delete();

        return redirect()->back()->with('berhasil', 'Berhasil menghapus polling');
    }
}
