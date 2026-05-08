<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    use HasFactory;

    protected $fillable = ['magang_id', 'tipe_dokumen', 'file_path', 'status_verifikasi', 'catatan', 'uploaded_by'];

    public function magang()
    {
        return $this->belongsTo(Magang::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
