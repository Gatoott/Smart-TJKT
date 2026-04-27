<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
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

        return redirect('/', compact('agenda'));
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
            'nama_agenda' => 'required',
            'tanggal' => 'required'
        ]);

         Agenda::create([
            'nama_agenda' => $request->nama_agenda,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan
        ]);

        return back()->with('berhasi', 'berhasil membuat agenda');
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

        return redirect()->back()->with('berhasil', 'Berhasil menghapus polling');
    }
}
