<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Imunisasi;
use Illuminate\Http\Request;

class ImunisasiApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Imunisasi::with('balita')->get()
        );
    }

    public function store(Request $request)
{
    $request->validate([
        'balita_id' => 'required|exists:balitas,id',
        'jenis_imunisasi' => 'required',
        'tanggal_imunisasi' => 'required|date',
        'keterangan' => 'nullable'
    ]);

    $imunisasi = Imunisasi::create([
        'balita_id' => $request->balita_id,
        'jenis_imunisasi' => $request->jenis_imunisasi,
        'tanggal_imunisasi' => $request->tanggal_imunisasi,
        'keterangan' => $request->keterangan,
    ]);

    return response()->json([
        'message' => 'Imunisasi berhasil ditambahkan',
        'data' => $imunisasi
    ], 201);
}

    public function show($id)
    {
        return response()->json(
            Imunisasi::with('balita')->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $imunisasi = Imunisasi::findOrFail($id);
        $imunisasi->update($request->all());

        return response()->json($imunisasi);
    }

    public function destroy($id)
    {
        Imunisasi::destroy($id);

        return response()->json([
            'message' => 'Data imunisasi berhasil dihapus'
        ]);
    }
}