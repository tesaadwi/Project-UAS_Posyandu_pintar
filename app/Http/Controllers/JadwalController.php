<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    // LIST JADWAL
    public function index()
{
    $jadwals = Jadwal::orderBy('tanggal', 'desc')->get();

    // chart (opsional tapi tetap aman)
    $grouped = $jadwals->groupBy('tanggal');

    $labels = $grouped->keys();
    $data = $grouped->map->count()->values();

    return view('kader.jadwal.index', compact(
        'jadwals',
        'labels',
        'data'
    ));
}
    // FORM CREATE
    public function create()
    {
        return view('kader.jadwal.create');
    }

    // SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'kegiatan' => 'required|string|max:255',
        ]);

        Jadwal::create($request->only([
            'tanggal',
            'lokasi',
            'kegiatan'
        ]));

        return redirect()->route('kader.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan');
    }

    // FORM EDIT
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        return view('kader.jadwal.edit', compact('jadwal'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'lokasi' => 'required|string|max:255',
            'kegiatan' => 'required|string|max:255',
        ]);

        $jadwal = Jadwal::findOrFail($id);

        $jadwal->update($request->only([
            'tanggal',
            'lokasi',
            'kegiatan'
        ]));

        return redirect()->route('kader.jadwal.index')
            ->with('success', 'Jadwal berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        Jadwal::findOrFail($id)->delete();

        return redirect()->route('kader.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }

public function laporanBulanan(Request $request)
{
    $bulan = $request->bulan ?? date('m');
    $tahun = $request->tahun ?? date('Y');

    $jadwals = Jadwal::whereMonth('tanggal', $bulan)
        ->whereYear('tanggal', $tahun)
        ->orderBy('tanggal', 'asc')
        ->get();

    // chart data
    $labels = $jadwals->pluck('tanggal')->map(function ($date) {
        return date('d', strtotime($date));
    });

    $data = $jadwals->groupBy(function ($item) {
        return date('d', strtotime($item->tanggal));
    })->map(function ($group) {
        return $group->count();
    })->values();

    $role = auth()->user()->role;

    return view('kader.laporan.bulanan', compact(
        'jadwals',
        'bulan',
        'tahun',
        'labels',
        'data',
        'role'
    ));
}
}