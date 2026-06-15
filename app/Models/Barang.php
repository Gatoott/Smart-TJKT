<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barangs';

    protected $fillable = [
        'nama_barang',
        'merek',
        'stok',
        'tipe_barang',
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}
