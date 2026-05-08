<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembimbing extends Model
{
    protected $fillable = ['mahasiswa_id', 'dosen_id', 'perusahaan_id', 'pembimbing_industri', 'tanggal_mulai'];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }
}
