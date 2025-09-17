<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa'; // biar gak auto jadi 'siswas'
    protected $fillable = ['nama', 'kelas'];
}


