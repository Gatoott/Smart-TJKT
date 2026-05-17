<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if(!$user) { return redirect('/login'); }
        if($user->role != 'admin') { return redirect('/'); }

        $peminjaman = Peminjaman::with('user')->get();
        return view('dashboard-admin', compact('peminjaman'));
    }

    public function store(Request $request) {
        $user = Auth::user();
        if(!$user){ return redirect('/login'); }
        if($user->role != 'admin') { return redirect('/'); }
        
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'alat' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        $siswa = User::find($request->user_id);
        $telat = Peminjaman::where('user_id', $siswa->id)
            ->where('status', 'Dipinjam')
            ->whereDate('tanggal_kembali', '<', now())
            ->exists();

        if ($telat || $siswa->status_akun == 'banned') {
            $siswa->update(['status_akun' => 'banned']);
            return back()->with('error', 'Peminjaman ditolak! Akun siswa ini di-banned.');
        }

        $jumlahPinjam = Peminjaman::where('user_id', $siswa->id)
            ->where('status', 'Dipinjam')
            ->count();

        if($jumlahPinjam >= 2) {
            return back()->with('error', 'Peminjaman ditolak! Siswa meminjam maksimal 2 alat.');
        }
        
        Peminjaman::create([
            'user_id' => $siswa->id,
            'alat' => $request->alat,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'Dipinjam'
        ]);

        return back()->with('success', 'Berhasil membuat data peminjaman baru!');
    }

    public function destroy($peminjaman_id)
    {
        $user = Auth::user();
        if(!$user) { return redirect('/login'); }
        if($user->role != 'admin') { return redirect('/'); }
        
        $peminjaman = Peminjaman::with('user')->findOrFail($peminjaman_id);
        $namaAlat = $peminjaman->alat;
        $namaSiswa = $peminjaman->user->name ?? 'User Dihapus';
        
        $peminjaman->delete();

        Peminjaman::create([
            'user_id' => Auth::id(),
            'alat' => 'Hapus Riwayat Alat: ' . $namaAlat . ' (dari ' . $namaSiswa . ')',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Data'
        ]);

        return redirect()->back()->with('success', 'Berhasil menghapus peminjaman');
    }

    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->update(['status' => 'Dikembalikan']);

        return back()->with('success', 'Barang berhasil dikembalikan!');
    }
}