<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // INI BAGIAN PENTINGNYA: Mengizinkan kolom diisi
    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'semester',
    ];
}