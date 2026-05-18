<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Pemeriksaan;

class LandingController extends Controller
{
   public function index()
{
    $totalBalita = Balita::count();
    $totalPemeriksaan = Pemeriksaan::count();

    $stunting = Pemeriksaan::where(
        'status_gizi',
        'Stunting'
    )->count();

    return view('welcome', compact(
        'totalBalita',
        'totalPemeriksaan',
        'stunting'
    ));
}
}