<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Balita;
use Illuminate\Http\Request;

class BalitaApiController extends Controller
{
    public function index()
{
    $user = auth('api')->user();

    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    // kader & admin lihat semua
    if (in_array($user->role, ['admin', 'kader'])) {
        return response()->json(Balita::all());
    }

    // orang tua hanya milik sendiri
    return response()->json(
        Balita::where('user_id', $user->id)->get()
    );
}

    // =========================
    // STORE BALITA
    // =========================
    public function store(Request $request)
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $validated = $request->validate([
            'nama' => 'required',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'nama_ortu' => 'required',
            'alamat' => 'required'
        ]);

        // 🔥 PENTING: bind ke user login JWT
        $validated['user_id'] = $user->id;

        $balita = Balita::create($validated);

        return response()->json([
            'message' => 'Data berhasil ditambahkan',
            'data' => $balita
        ], 201);
    }

    // =========================
    // SHOW DETAIL
    // =========================
    public function show($id)
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $balita = Balita::where('user_id', $user->id)
                        ->where('id', $id)
                        ->firstOrFail();

        return response()->json($balita);
    }

    // =========================
    // UPDATE
    // =========================
    public function update(Request $request, $id)
{
    $balita = Balita::find($id);

    if (!$balita) {
        return response()->json([
            'message' => 'Balita tidak ditemukan'
        ], 404);
    }

    $balita->update($request->all());

    return response()->json([
        'message' => 'Berhasil update',
        'data' => $balita
    ]);
}

    // =========================
    // DELETE
    // =========================
    public function destroy($id)
    {
        $user = auth('api')->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $balita = Balita::where('user_id', $user->id)
                        ->where('id', $id)
                        ->firstOrFail();

        $balita->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ]);
    }
}