<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $fillable = ['nama', 'alamat', 'kontak', 'pic_name', 'pic_email', 'pic_phone'];

    public function magang()
    {
        return $this->hasMany(Magang::class);
    }
}
