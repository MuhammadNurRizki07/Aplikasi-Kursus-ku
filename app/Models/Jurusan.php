<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $fillable = ['kode_jurusan', 'nama_jurusan', 'durasi', 'biaya'];

    public function pesertas()
    {
        return $this->hasMany(Peserta::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
}
