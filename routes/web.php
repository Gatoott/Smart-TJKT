<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

use App\Models\User;
use App\Models\Peminjaman;
use App\Models\Agenda;
use App\Models\Pengumuman;
use App\Models\JadwalLab;
use App\Models\JadwalJumsih;

Route::get('/', function () {
    return view('index');
});

Route::get('/register', function () {
    return view('register');
});

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

// CRUD Agenda
Route::post('/agenda', [AgendaController::class, 'store']);
Route::post('/agenda/delete/{agenda_id}', [AgendaController::class, 'destroy'])->name('agenda_delete');

// CRUD Pengumuman (Udah dibenerin ID-nya)
Route::post('/pengumuman', [PengumumanController::class, 'store']);
Route::post('/pengumuman/delete/{id}', [PengumumanController::class, 'destroy'])->name('pengumuman_delete');

// CRUD Peminjaman (Udah dibenerin ID-nya)
Route::post('/peminjaman', [PeminjamanController::class, 'store']);
Route::post('/peminjaman/delete/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman_delete');
Route::post('/peminjaman/kembalikan/{id}', [PeminjamanController::class, 'kembalikan']);

// CRUD Pengguna
Route::post('/pengguna', [UserController::class, 'store']);
Route::post('/pengguna/update/{id}', [UserController::class, 'update']);
Route::post('/pengguna/delete/{id}', [UserController::class, 'destroy']);

// CRUD Jadwal Lab
Route::post('/jadwal-lab', [DashboardController::class, 'storeLab']);
Route::post('/jadwal-lab/delete/{id}', [DashboardController::class, 'destroyLab']);

// CRUD Jadwal Jumsih
Route::post('/jadwal-jumsih', [DashboardController::class, 'storeJumsih']);
Route::post('/jadwal-jumsih/delete/{id}', [DashboardController::class, 'destroyJumsih']);

// ─── RUTE DASHBOARD ADMIN (DIPERBAIKI) ───
Route::get('/dashboard-admin', function () {
    if (auth()->user()->role != 'admin') {
        return redirect('/dashboard-siswa');
    }

    return view('dashboard-admin', [
        'agendas' => Agenda::all(),
        'pengumumans' => Pengumuman::all(),
        'jadwal_labs' => JadwalLab::all(),
        'jadwal_jumsihs' => JadwalJumsih::all(),
        'peminjamans' => Peminjaman::with('user')->latest()->get(),
        'users' => User::all(),
        'dataSiswa' => User::where('role', 'siswa')->get()
    ]);
})->middleware('auth');

// ─── RUTE DASHBOARD SISWA (DIPERBAIKI) ───
Route::get('/dashboard-siswa', function () {
    if (auth()->user()->role != 'siswa') {
        return redirect('/dashboard-admin');
    }

    return view('dashboard-siswa', [
        'agendas' => Agenda::all(),
        'pengumumans' => Pengumuman::all(),
        'jadwal_labs' => JadwalLab::all(),
        'jadwal_jumsihs' => JadwalJumsih::all(),
        'peminjamans' => Peminjaman::where('user_id', auth()->id())->latest()->get()
    ]); 
})->middleware('auth');