<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Pemeriksaan;
use App\Models\Imunisasi;
use App\Models\Jadwal;
use App\Models\Artikel;
use Carbon\Carbon;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // TOTAL BALITA
        $totalBalita = Balita::count();

        // TOTAL PEMERIKSAAN
        $totalPemeriksaan = Pemeriksaan::count();

        // STATUS GIZI
        $giziBaik = Pemeriksaan::where(
            'status_gizi',
            'Gizi Baik'
        )->count();

        $giziKurang = Pemeriksaan::where(
            'status_gizi',
            'Gizi Kurang'
        )->count();

        $stunting = Pemeriksaan::where(
            'status_gizi',
            'Stunting'
        )->count();

        // IMUNISASI
        $imunisasiSelesai = Imunisasi::where(
            'status',
            'Selesai'
        )->count();

        // JADWAL BESOK
        $jadwalBesok = Jadwal::whereDate(
            'tanggal',
            Carbon::tomorrow()
        )->get();

        // DATA BALITA TERBARU
        $balitaTerbaru = Balita::latest()
            ->take(5)
            ->get();

        // ARTIKEL TERBARU
        $artikels = Artikel::latest()
            ->take(3)
            ->get();

        // DATA GRAFIK
        $grafikLabels = ['Jan', 'Feb', 'Mar', 'Apr'];
        $grafikBerat = [10, 12, 14, 15];
        $grafikTinggi = [70, 75, 80, 85];

        return view('dashboard', compact(
            'totalBalita',
            'totalPemeriksaan',
            'giziBaik',
            'giziKurang',
            'stunting',
            'imunisasiSelesai',
            'jadwalBesok',
            'balitaTerbaru',
            'artikels',
            'grafikLabels',
            'grafikBerat',
            'grafikTinggi'
        ));
    }


    public function admin()
{
    // 👶 TOTAL BALITA
    $totalBalita = Balita::count();

    // 👨‍👩‍👧 TOTAL ORANG TUA
    $totalOrangtua = User::where('role', 'orangtua')->count();

    // 🧑‍⚕️ TOTAL KADER
    $totalKader = User::where('role', 'kader')->count();

    // 📅 KEGIATAN BULAN INI
    $kegiatanBulanIni = Jadwal::whereMonth('tanggal', now()->month)->count();

    // ⚠️ RISIKO STUNTING / GIZI KURANG
    $resikoAnak = Pemeriksaan::whereIn('status_gizi', [
        'Gizi Kurang',
        'Stunting'
    ])->count();

    // 📊 GRAFIK STATUS GIZI
    $giziBaik = Pemeriksaan::where('status_gizi', 'normal')->count();

    $kurangGizi = Pemeriksaan::where('status_gizi', 'kurang_gizi')->count();

    $giziBuruk = Pemeriksaan::where('status_gizi', 'gizi_buruk')->count();

    $stunting = Pemeriksaan::where('status_gizi', 'stunting')->count();

    $grafikStatus = [
        $giziBaik,
        $kurangGizi,
        $giziBuruk,
        $stunting
    ];

    return view('admin.admin', compact(
        'totalBalita',
        'totalOrangtua',
        'totalKader',
        'kegiatanBulanIni',
        'resikoAnak',
        'grafikStatus'
    ));
}

    public function kader()
{
    $totalBalita = Balita::count();

    $totalPemeriksaan = Pemeriksaan::count();

    $jadwalBesok = Jadwal::whereDate(
        'tanggal',
        Carbon::tomorrow()
    )->get();

    return view('kader.kader', compact(
        'totalBalita',
        'totalPemeriksaan',
        'jadwalBesok'
    ));
}


public function orangtua()
{
    $user = auth()->user();

    // 👶 1 anak saja
    $balita = $user->balitas()->first();

    // 📅 jadwal
    $jadwalBesok = Jadwal::whereDate('tanggal', Carbon::tomorrow())->get();

    // 📊 RIWAYAT TUMBUH KEMBANG (FIXED + AMAN)
    $riwayat = collect();

    if ($balita) {
        $riwayat = Pemeriksaan::where('balita_id', $balita->id)
            ->latest()
            ->get();
    }

    // 💉 IMUNISASI (FIXED + AMAN)
    $imunisasi = collect();

    if ($balita) {
        $imunisasi = Imunisasi::where('balita_id', $balita->id)
            ->latest()
            ->get();
    }

    return view('orangtua.orangtua', compact(
        'balita',
        'jadwalBesok',
        'riwayat',
        'imunisasi'
    ));
}


public function showAnak($id)
{
    $user = auth()->user();

    // 👶 ambil 1 anak milik user
    $balita = Balita::where('id', $id)
        ->where('user_id', $user->id)
        ->firstOrFail();

    // 📊 pemeriksaan anak ini
    $pemeriksaan = Pemeriksaan::where('balita_id', $id)
        ->latest()
        ->get();

    // 💉 imunisasi anak ini
    $imunisasi = Imunisasi::where('balita_id', $id)
        ->latest()
        ->get();

    return view('orangtua.informasi-anak', compact(
        'balita',
        'pemeriksaan',
        'imunisasi'
    ));
}

public function imunisasi()
{
    $jadwals = Jadwal::orderBy('tanggal', 'asc')->get();

    return view('orangtua.imunisasi', compact('jadwals'));
}

public function riwayat()
{
    $user = auth()->user();

    $balita = $user->balitas()->first();

    $riwayat = collect();

    if ($balita) {
        $riwayat = Pemeriksaan::where('balita_id', $balita->id)
            ->latest()
            ->get();
    }

    return view('orangtua.riwayat', compact('riwayat'));
}
}