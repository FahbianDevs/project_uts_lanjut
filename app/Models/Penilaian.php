<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    use HasFactory;

    protected $fillable = ['magang_id', 'pembimbing_id', 'tipe_penilaian', 'nilai', 'catatan', 'tanggal'];

    public function magang()
    {
        return $this->belongsTo(Magang::class);
    }

    public function pembimbing()
    {
        return $this->belongsTo(User::class, 'pembimbing_id');
    }
}
