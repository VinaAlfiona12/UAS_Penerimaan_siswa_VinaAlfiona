<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSeleksi extends Model
{
    protected $table = 'nilai_seleksi';

    protected $fillable = [
        'pendaftaran_id',
        'nilai_rapor',
        'nilai_tes',
        'nilai_akhir'
    ];
}
