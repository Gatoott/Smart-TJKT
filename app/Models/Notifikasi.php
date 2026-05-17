<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasis';

    // KUNCIANNYA: Kosongin guarded biar Laravel ngizinin controller nulis data otomatis ke sini
    protected $guarded = []; 

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}