<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Siswa extends Model
{
    use HasFactory, Notifiable;
    
    protected $fillable = [
        'nama_siswa',
        'kelas',
        'jurusan',
        'status'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
