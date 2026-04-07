<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = ['peserta_id', 'jurusan_id', 'tanggal_daftar', 'status', 'durasi', 'biaya'];

    public function peserta()
    {
        return $this->belongsTo(Peserta::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }
}
