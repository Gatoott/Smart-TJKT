<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Peminjaman extends Model
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'siswa_id',
        'nama_peminjam',
        'kelas',
        'jurusan',
        'alat',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    protected $table = "peminjaman";

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
