<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Peminjaman;
use App\Models\Pengumuman;
use App\Models\JadwalLab;
use App\Models\JadwalJumsih;
use App\Models\Notifikasi;
use App\Models\User; 
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index() {
        $user = Auth::user();
        if(!$user){ return view('index'); }

        $pengumumans = Pengumuman::all();
        $agendas = Agenda::all();
        $jadwal_labs = JadwalLab::all();
        $jadwal_jumsihs = JadwalJumsih::all();
        
        $users = User::latest()->get(); 
        $dataSiswa = User::where('role', 'siswa')->get();

        if ($user->role == 'admin') {
            $peminjamansUtama = Peminjaman::with('user')
                                ->whereIn('status', ['Dipinjam', 'Dikembalikan', 'Telat'])
                                ->latest()->get();
            
            $peminjamansLog = Peminjaman::with('user')->latest()->get();

            return view('dashboard-admin', compact('agendas', 'pengumumans', 'peminjamansUtama', 'peminjamansLog', 'jadwal_labs', 'jadwal_jumsihs', 'users', 'dataSiswa'));
        }

        if ($user->role == 'siswa') {
            $peminjamans = Peminjaman::where('user_id', $user->id)->latest()->get();
            $notifikasis = Notifikasi::where('user_id', $user->id)->latest()->get();

            return view('dashboard-siswa', compact('agendas', 'pengumumans', 'peminjamans', 'jadwal_labs', 'jadwal_jumsihs', 'notifikasis'));
        }

        return view('index');
    }

    public function storeLab(Request $request) {
        JadwalLab::create([
            'nama_lab' => $request->nama_lab,
            'hari' => $request->hari,
            'mapel_kelas' => $request->mapel . ' - ' . $request->kelas,
            'jam' => $request->jam_mulai . '-' . $request->jam_selesai,
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Jadwal ' . $request->nama_lab . ' (' . $request->kelas . ')',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Jadwal Lab'
        ]);

        return back()->with('success', 'Jadwal Lab berhasil ditambahkan!');
    }

    public function destroyLab($id) {
        $jadwal = JadwalLab::findOrFail($id);
        $namaLab = 'Jadwal ' . $jadwal->nama_lab; 
        
        $jadwal->delete();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => $namaLab,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Lab'
        ]);

        return back()->with('success', 'Jadwal Lab berhasil dihapus!');
    }

    public function storeJumsih(Request $request) {
        JadwalJumsih::create([
            'tanggal_periode' => $request->tanggal_periode,
            'nama_lab' => $request->nama_lab,
            'daftar_nama' => $request->daftar_nama,
        ]);

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Piket Jumsih ' . $request->nama_lab,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Jumsih'
        ]);

        return back()->with('success', 'Jadwal Jumsih berhasil ditambahkan!');
    }

    public function destroyJumsih($id) {
        $jumsih = JadwalJumsih::findOrFail($id);
        $namaJumsih = 'Piket Jumsih ' . $jumsih->nama_lab;
        
        $jumsih->delete();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => $namaJumsih,
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Jumsih'
        ]);

        return back()->with('success', 'Jadwal Jumsih berhasil dihapus!');
    }

    public function exportPDF()
    {
        $peminjamans = Peminjaman::with('user')
                        ->whereIn('status', ['Dipinjam', 'Dikembalikan', 'Telat'])
                        ->latest()->get();
                        
        $pdf = Pdf::loadView('pdf.laporan-peminjaman', compact('peminjamans'));
        
        return $pdf->stream(); 
    }

    public function exportExcel()
    {
        return Excel::download(new PeminjamanExport, 'Laporan_Peminjaman_Lab.xlsx');
    }
}