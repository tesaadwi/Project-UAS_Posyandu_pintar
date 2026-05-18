<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Imunisasi;
use Illuminate\Http\Request;

class ImunisasiController extends Controller
{
    public function index()
    {
        $imunisasis = Imunisasi::with('balita')->latest()->get();

        return view('imunisasi.index', compact('imunisasis'));
    }

    public function create()
    {
        $balitas = Balita::all();

        $jenisImunisasi = [
            'BCG',
            'Hepatitis B',
            'Polio',
            'DPT',
            'Campak',
            'MR',
        ];

        return view('imunisasi.create', compact('balitas', 'jenisImunisasi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'balita_id' => 'required',
            'jenis_imunisasi' => 'required',
            'tanggal_imunisasi' => 'required',
            'keterangan' => 'nullable',
        ]);

        Imunisasi::create([
            'balita_id' => $request->balita_id,
            'jenis_imunisasi' => $request->jenis_imunisasi,
            'tanggal_imunisasi' => $request->tanggal_imunisasi,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('kader.imunisasi.index')
            ->with('success', 'Data imunisasi berhasil ditambahkan');
    }

    public function show($id)
    {
        $imunisasi = Imunisasi::with('balita')->findOrFail($id);

        return view('imunisasi.show', compact('imunisasi'));
    }

    public function edit($id)
    {
        $imunisasi = Imunisasi::findOrFail($id);
        $balitas = Balita::all();

        $jenisImunisasi = [
            'BCG',
            'Hepatitis B',
            'Polio',
            'DPT',
            'Campak',
            'MR',
        ];

        return view('imunisasi.edit', compact('imunisasi', 'balitas', 'jenisImunisasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'balita_id' => 'required',
            'jenis_imunisasi' => 'required',
            'tanggal_imunisasi' => 'required',
            'keterangan' => 'nullable',
        ]);

        $imunisasi = Imunisasi::findOrFail($id);

        $imunisasi->update($request->all());

        return redirect()->route('kader.imunisasi.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $imunisasi = Imunisasi::findOrFail($id);
        $imunisasi->delete();

        return redirect()->route('kader.imunisasi.index')
            ->with('success', 'Data berhasil dihapus');
    }
}