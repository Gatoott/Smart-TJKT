<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Peminjaman;
use App\Models\Pengumuman;
use App\Models\JadwalLab;
use App\Models\JadwalJumsih;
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
        $jadwal_labs = JadwalLab::all();
        $jadwal_jumsihs = JadwalJumsih::all();

        if ($user->role == 'admin') {
            $peminjamans = Peminjaman::with('user')->get();
            return view('dashboard-admin', compact('agendas', 'pengumumans', 'peminjamans', 'jadwal_labs', 'jadwal_jumsihs'));
        }

        if ($user->role == 'siswa') {
            $peminjamans = Peminjaman::where('user_id', $user->id)->get();
            return view('dashboard-siswa', compact('agendas', 'pengumumans', 'peminjamans', 'jadwal_labs', 'jadwal_jumsihs'));
        }

        return view('index');
    }

    // --- CRUD JADWAL LAB ---
    public function storeLab(Request $request) {
        JadwalLab::create([
            'nama_lab' => $request->nama_lab,
            'hari' => $request->hari,
            'mapel_kelas' => $request->mapel . ' - ' . $request->kelas,
            'jam' => $request->jam_mulai . '-' . $request->jam_selesai,
        ]);
        return back()->with('success', 'Jadwal Lab berhasil ditambahkan!');
    }

    public function destroyLab($id) {
        JadwalLab::findOrFail($id)->delete();
        return back()->with('success', 'Jadwal Lab berhasil dihapus!');
    }

    // --- CRUD JADWAL JUMSIH ---
    public function storeJumsih(Request $request) {
        JadwalJumsih::create([
            'tanggal_periode' => $request->tanggal_periode,
            'nama_lab' => $request->nama_lab,
            'daftar_nama' => $request->daftar_nama,
        ]);
        return back()->with('success', 'Jadwal Jumsih berhasil ditambahkan!');
    }

    public function destroyJumsih($id) {
        JadwalJumsih::findOrFail($id)->delete();
        return back()->with('success', 'Jadwal Jumsih berhasil dihapus!');
    }
}