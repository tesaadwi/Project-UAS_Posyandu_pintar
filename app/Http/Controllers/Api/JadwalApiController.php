<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalApiController extends Controller
{
    public function index()
    {
        return response()->json(Jadwal::all());
    }

    public function store(Request $request)
{
    $data = $request->validate([
        'tanggal' => 'required',
        'kegiatan' => 'required',
        'lokasi' => 'nullable'
    ]);

    return response()->json(
        Jadwal::create($data), 201
    );
}

    public function show($id)
    {
        return response()->json(Jadwal::findOrFail($id));
    }

    public function update(Request $request, $id)
{
    $jadwal = Jadwal::findOrFail($id);

    $data = $request->validate([
        'tanggal' => 'sometimes',
        'kegiatan' => 'sometimes',
        'lokasi' => 'nullable'
    ]);

    $jadwal->update($data);

    return response()->json($jadwal);
}

    public function destroy($id)
    {
        Jadwal::destroy($id);

        return response()->json([
            'message' => 'Jadwal dihapus'
        ]);
    }
}