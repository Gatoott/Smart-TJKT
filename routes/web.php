<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Ini tambahan obatnya

use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Agenda;
use App\Models\Pengumuman;
use App\Models\JadwalLab;
use App\Models\JadwalJumsih;
use App\Models\Barang;

Route::get('/', function () {
    return view('index');
})->name('login');

Route::get('/register', function () {
    return view('register');
});

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

Route::post('/agenda', [AgendaController::class, 'store']);
Route::post('/agenda/delete/{agenda_id}', [AgendaController::class, 'destroy'])->name('agenda_delete');

Route::post('/pengumuman', [PengumumanController::class, 'store']);
Route::post('/pengumuman/delete/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman_delete');

Route::post('/barang', [BarangController::class, 'store']);
Route::post('/barang/delete/{id}', [BarangController::class, 'destroy']);

Route::post('/peminjaman', [PeminjamanController::class, 'store']);
Route::post('/peminjaman/delete/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman_delete');
Route::post('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikan']);

Route::post('/pengguna', [UserController::class, 'store']);
Route::post('/pengguna/update/{id}', [UserController::class, 'update']);
Route::post('/pengguna/delete/{id}', [UserController::class, 'destroy']);

Route::post('/jadwal-lab', [DashboardController::class, 'storeLab']);
Route::post('/jadwal-lab/delete/{id}', [DashboardController::class, 'destroyLab']);

Route::post('/jadwal-jumsih', [DashboardController::class, 'storeJumsih']);
Route::post('/jadwal-jumsih/delete/{id}', [DashboardController::class, 'destroyJumsih']);

Route::get('/dashboard-admin', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();
    if ($user->role != 'admin') {
        return redirect('/dashboard-siswa');
    }

    return view('dashboard-admin', [
        'agendas' => Agenda::all(),
        'pengumumans' => Pengumuman::all(),
        'jadwal_labs' => JadwalLab::all(),
        'jadwal_jumsihs' => JadwalJumsih::all(),
        'peminjamansUtama' => Peminjaman::with(['user', 'barang'])->whereIn('status', ['Dipinjam', 'Dipakai', 'Dikembalikan', 'Habis/Selesai', 'Dikembalikan/Selesai', 'Telat'])->latest()->get(),
        'peminjamansLog' => Peminjaman::with('user')->latest()->get(),
        'users' => User::all(),
        'dataSiswa' => User::where('role', 'siswa')->get(),
        'barangs' => Barang::all()
    ]);
})->middleware('auth');


Route::get('/dashboard-siswa', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user(); 

    if ($user->role != 'siswa') {
        return redirect('/dashboard-admin');
    }

    return view('dashboard-siswa', [
        'agendas' => Agenda::all(),
        'pengumumans' => Pengumuman::all(),
        'jadwal_labs' => JadwalLab::all(),
        'jadwal_jumsihs' => JadwalJumsih::all(),
        'peminjamans' => Peminjaman::with('barang')->where('user_id', $user->id)->latest()->get()
    ]);
})->middleware('auth');

Route::get('/export/pdf/peminjaman', [\App\Http\Controllers\DashboardController::class, 'exportPDF']);
Route::get('/export/excel/peminjaman', [\App\Http\Controllers\DashboardController::class, 'exportExcel']);

Route::post('/register/proses', [UserController::class, 'registerProses']);
Route::post('/pengguna/approve/{id}', [UserController::class, 'approve']);
