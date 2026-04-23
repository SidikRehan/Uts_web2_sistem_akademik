<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    // Beritahu Laravel nama primary key-nya (karena kita tidak pakai 'id')
    protected $primaryKey = 'id_jurusan';

    // Inilah yang diminta oleh pesan error tersebut:
    protected $fillable = [
        'nama_jurusan', 
        'akreditasi'
    ];

    // Relasi One to Many ke Mahasiswa
    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'id_jurusan', 'id_jurusan');
    }

    // Relasi One to Many ke Matakuliah
    public function matakuliahs()
    {
        return $this->hasMany(Matakuliah::class, 'id_jurusan', 'id_jurusan');
    }
}