<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/register', function () {
    return view('register');
});

// Route::get('/dashboard', function () {
//     return view('dashboard-admin');
// });

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

Route::post('/agenda', [AgendaController::class, 'store']);
Route::post('/agenda/delete/{agenda_id}', [AgendaController::class, 'destroy'])->name('agenda_delete');

Route::post('/pengumuman', [PengumumanController::class, 'store']);
Route::post('/pengumuman/delete/{agenda_id}', [PengumumanController::class, 'destroy'])->name('pengumuman_delete');

Route::post('/peminjaman', [PeminjamanController::class, 'store']);
Route::post('/peminjaman/delete/{agenda_id}', [PeminjamanController::class, 'destroy'])->name('peminjaman_delete');