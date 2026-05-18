<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    // =========================
    // INDEX (LAPORAN UTAMA)
    // =========================
    public function index(Request $request)
    {
        $bulan = (int) ($request->bulan ?? date('m'));
        $tahun = (int) ($request->tahun ?? date('Y'));

        $jadwals = Jadwal::whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('kader.laporan.index', compact(
            'jadwals',
            'bulan',
            'tahun'
        ));
    }

    // =========================
    // CREATE
    // =========================
    public function create()
    {
        return view('kader.jadwal.create');
    }

    // =========================
    // STORE
    // =========================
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

    // =========================
    // SHOW
    // =========================
    public function show($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        return view('kader.jadwal.show', compact('jadwal'));
    }

    // =========================
    // EDIT
    // =========================
    public function edit($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        return view('kader.jadwal.edit', compact('jadwal'));
    }

    // =========================
    // UPDATE
    // =========================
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

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->delete();

        return redirect()->route('kader.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus');
    }

    // =========================
    // CETAK LAPORAN (PRINT)
    // =========================
    public function cetak()
    {
        $jadwals = Jadwal::orderBy('tanggal', 'asc')->get();

        return view('kader.laporan.cetak', compact('jadwals'));
    }
}