<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $primaryKey = 'id_mahasiswa';

    // Izinkan kolom-kolom ini diisi secara massal
    protected $fillable = [
        'nim',
        'nama',
        'id_jurusan'
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'id_jurusan', 'id_jurusan');
    }
}