<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Balita;

class Pemeriksaan extends Model
{
    protected $fillable = [
    'balita_id',
    'berat_badan',
    'tinggi_badan',
    'lingkar_kepala',
    'tanggal_periksa',
    'status_gizi',
    'catatan'
];
    public function balita()
   {
        return $this->belongsTo(Balita::class);
    }
}
