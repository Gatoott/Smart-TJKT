<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $user = Auth::user();
        if(!$user){
            return view('index');
        }

        $pengumumans = Pengumuman::all();
        $agendas = Agenda::all();

        return view('dashboard-admin', compact('agendas', 'pengumumans'));
    }
}
