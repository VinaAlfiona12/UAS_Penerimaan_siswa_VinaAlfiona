<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengguna extends Model
{
    use HasFactory;

    protected $table = 'pengguna'; // nama tabel di database
    protected $primaryKey = 'pengguna_id'; // primary key tabel

    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'alamat',
        'role',
        'password',
    ];

    // Jika ingin menyembunyikan password saat diakses dalam array/json
    protected $hidden = [
        'password',
    ];
}
