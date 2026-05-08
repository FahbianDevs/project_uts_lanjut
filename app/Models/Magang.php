<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magang extends Model
{
    use HasFactory;

    protected $fillable = ['mahasiswa_id', 'perusahaan_id', 'tahun', 'semester', 'status', 'tanggal_mulai', 'tanggal_selesai'];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function pembimbing()
    {
        return $this->hasMany(Pembimbing::class);
    }

    public function penilaian()
    {
        return $this->hasMany(Penilaian::class);
    }

    public function dokumen()
    {
        return $this->hasMany(Dokumen::class);
    }
}
