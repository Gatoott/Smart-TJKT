<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = "peminjaman";

    protected $fillable = [
        'user_id',
        'barang_id', // <-- Tambahan baru
        'alat',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // <-- Tambahan relasi ke Barang
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
