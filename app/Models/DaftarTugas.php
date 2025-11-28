<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DaftarTugas extends Model
{
    protected $fillable = ['nama'];

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'daftar_tugas_id');
    }
}
