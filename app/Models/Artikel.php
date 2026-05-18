<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $fillable = [
    'judul',
    'kategori',
    'isi',
    'gambar'
];
}
