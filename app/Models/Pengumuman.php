<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    // Pastiin nama tabelnya bener
    protected $table = 'pengumuman';

    // Samain isinya murni sama file Migration lu bang!
    protected $fillable = [
        'judul',
        'isi'
    ];
}