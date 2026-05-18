<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class PemeriksaanApiController extends Controller
{
    public function index()
    {
        return response()->json(
            Pemeriksaan::with('balita')->get()
        );
    }

    public function store(Request $request)
    {
        // VALIDASI LENGKAP
        $validated = $request->validate([
            'balita_id' => 'required|integer',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'lingkar_kepala' => 'required|numeric',
            'tanggal_periksa' => 'required|date',
            'status_gizi' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        // SIMPAN DATA
        $pemeriksaan = Pemeriksaan::create($validated);

        return response()->json([
            'message' => 'Data pemeriksaan berhasil ditambahkan',
            'data' => $pemeriksaan
        ], 201);
    }

    public function show($id)
    {
        return response()->json(
            Pemeriksaan::with('balita')->findOrFail($id)
        );
    }

    public function update(Request $request, $id)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);

        $validated = $request->validate([
            'balita_id' => 'sometimes|integer',
            'berat_badan' => 'sometimes|numeric',
            'tinggi_badan' => 'sometimes|numeric',
            'lingkar_kepala' => 'sometimes|numeric',
            'tanggal_periksa' => 'sometimes|date',
            'status_gizi' => 'sometimes|string',
            'catatan' => 'nullable|string',
        ]);

        $pemeriksaan->update($validated);

        return response()->json([
            'message' => 'Data berhasil diupdate',
            'data' => $pemeriksaan
        ]);
    }

    public function destroy($id)
    {
        Pemeriksaan::destroy($id);

        return response()->json([
            'message' => 'Data pemeriksaan berhasil dihapus'
        ]);
    }
}