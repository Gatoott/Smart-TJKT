<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;
    
    // Kita samain sama kolom di migration yang baru
    protected $fillable = [
        'user_id',
        'alat',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    protected $table = "peminjaman";

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}