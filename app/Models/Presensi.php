<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    use HasFactory;

    protected $table = 'presensi';

    protected $fillable = [
        'nik',
        'tgl_presensi',
        'tgl_out',
        'jam_in',
        'jam_out',
        'shift',
        'foto_in',
        'foto_out',
    ];
}
