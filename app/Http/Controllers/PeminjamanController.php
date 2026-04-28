<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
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

        $peminjaman = Peminjaman::all();

        return redirect('/', compact('peminjaman'));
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
            'nama_peminjam' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'alat' => 'required',
            'tanggal_pinjam' => 'required',
            'tanggal_kembali' => 'required',
        ]);

        $siswa = Siswa::firstOrCreate([
            'nama_siswa' => $request->nama_peminjam,
            'kelas' => $request->kelas,
            'jurusan' => $request->jurusan,
            'status' => 'aktif'
        ]);

        $telat = Peminjaman::where('siswa_id', $siswa->id)
            ->where('status', 'Dipinjam')
            ->whereDate('tanggal_kembali', '<', now())
            ->exists();

        if ($telat) {
            $siswa->update([
                'status' => 'Telat'
            ]);

            return back()->with('error', 'Siswa ini belum mengembalikan alat');
        }

        if ($siswa->status == 'kadaluarsa') {
            return back()->with('error', 'Siswa sedang kadaluarsa. Tidak bisa meminjam sebelum dikonfirmasi admin.');
        }

        $cari = Peminjaman::where([['siswa_id', $siswa->id], ['status', 'Dipinjam']])->count();

        if($cari >= 2) {
            return back()->with('error', 'Siswa ini sudah mencapai batas peminjaman');
        }
        
        Peminjaman::create([
            'siswa_id' => $siswa->id,
            'alat' => $request->alat,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam'
        ]);

        return back()->with('berhasil', 'Berhasil membuat peminjaman');
    }

    public function destroy($peminjaman_id)
    {
        $user = Auth::user();
        if(!$user) {
            return redirect('/login');
        }
        
        if($user->role != 'admin') {
            return view('index');
        }
        
        $peminjaman = Peminjaman::findOrFail($peminjaman_id);

        $peminjaman->delete();

        return redirect()->back()->with('berhasil', 'Berhasil menghapus peminjaman');
    }
}
