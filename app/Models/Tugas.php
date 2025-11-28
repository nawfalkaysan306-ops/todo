<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    protected $fillable = ['daftar_tugas_id', 'nama', 'selesai'];

    public function daftar()
    {
        return $this->belongsTo(DaftarTugas::class, 'daftar_tugas_id');
    }
}
