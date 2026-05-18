<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Pemeriksaan;

class Balita extends Model
{
    protected $fillable = [
        'user_id',    
        'nama',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_ortu',
        'alamat'
    ];

    public function pemeriksaans()
    {
        return $this->hasMany(Pemeriksaan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    } 

    public function imunisasi()
    {
        return $this->hasMany(Imunisasi::class);
    }
}