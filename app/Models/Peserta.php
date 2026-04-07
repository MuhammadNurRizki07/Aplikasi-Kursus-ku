<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    protected $fillable = ['jurusan_id', 'nama', 'jenis_kelamin', 'alamat', 'no_hp'];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class);
    }
}
