<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if(!$user) { return redirect('/login'); }
        if($user->role != 'admin') { return redirect('/'); }

        $peminjamansUtama = Peminjaman::with(['user', 'barang'])->whereNotIn('status', ['Hapus Data', 'Edit User', 'Agenda', 'Jadwal Lab', 'Jumsih', 'Pengumuman'])->latest()->get();
        $peminjamansLog = Peminjaman::with('user')->latest()->get();
        $dataSiswa = User::where('role', 'siswa')->get();
        $barangs = Barang::all();

        return view('dashboard-admin', compact('peminjamansUtama', 'peminjamansLog', 'dataSiswa', 'barangs'));
    }

    public function store(Request $request) {
        $user = Auth::user();
        if(!$user){ return redirect('/login'); }
        if($user->role != 'admin') { return redirect('/'); }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'barang_id' => 'required|exists:barangs,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date',
        ]);

        $siswa = User::find($request->user_id);
        $barang = Barang::findOrFail($request->barang_id);

        if ($barang->stok < 1) {
            return back()->with('error', 'Peminjaman ditolak! Stok barang sudah habis.');
        }

        $telat = Peminjaman::where('user_id', $siswa->id)
            ->whereIn('status', ['Dipinjam', 'Dipakai'])
            ->whereDate('tanggal_kembali', '<', now())
            ->exists();

        if ($telat || $siswa->status_akun == 'banned') {
            $siswa->update(['status_akun' => 'banned']);
            return back()->with('error', 'Peminjaman ditolak! Akun siswa ini bermasalah/banned.');
        }

        $jumlahPinjam = Peminjaman::where('user_id', $siswa->id)
            ->whereIn('status', ['Dipinjam', 'Dipakai'])
            ->count();

        if($jumlahPinjam >= 2) {
            return back()->with('error', 'Peminjaman ditolak! Siswa telah mencapai batas maksimal alat/barang aktif.');
        }

        $statusAwal = ($barang->tipe_barang == 'consumable') ? 'Dipakai' : 'Dipinjam';

        Peminjaman::create([
            'user_id' => $siswa->id,
            'barang_id' => $barang->id,
            'alat' => $barang->nama_barang,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => $statusAwal
        ]);

        $barang->decrement('stok');

        return back()->with('success', 'Berhasil membuat data peminjaman baru!');
    }

    public function destroy(string $peminjaman_id)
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
            'barang_id' => null,
            'alat' => 'Hapus Riwayat Alat: ' . $namaAlat . ' (dari ' . $namaSiswa . ')',
            'tanggal_pinjam' => now(),
            'tanggal_kembali' => now(),
            'status' => 'Hapus Data'
        ]);

        return redirect()->back()->with('success', 'Berhasil menghapus riwayat');
    }

    public function kembalikan(string $id)
    {
        $peminjaman = Peminjaman::with('barang')->findOrFail($id);

        if ($peminjaman->barang) {
            if ($peminjaman->barang->tipe_barang == 'reusable') {
                $peminjaman->barang->increment('stok');
                $peminjaman->update(['status' => 'Dikembalikan']);
                $pesan = 'Barang berhasil dikembalikan dan stok telah bertambah.';
            } else {
                $peminjaman->update(['status' => 'Habis/Selesai']);
                $pesan = 'Selesai! Barang sekali pakai telah ditandai habis.';
            }
        } else {
            $peminjaman->update(['status' => 'Dikembalikan/Selesai']);
            $pesan = 'Status berhasil diubah (Catatan: Data master barang sudah dihapus).';
        }

        return back()->with('success', $pesan);
    }
}
