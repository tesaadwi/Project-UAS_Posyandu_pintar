<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Balita;

class BalitaController extends Controller
{
    public function index()
    {
        $balita = Balita::all();
        return view('admin.balita.index', compact('balita'));
    }

    public function create()
    {
        return view('admin.balita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'nama_ortu' => 'required',
            'alamat' => 'required',
        ]);

        Balita::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_ortu' => $request->nama_ortu,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.balita.index')
            ->with('success', 'Data balita berhasil ditambahkan');
    }

    public function show($id)
    {
        $balita = Balita::findOrFail($id);
        return view('admin.balita.show', compact('balita'));
    }

    public function edit($id)
    {
        $balita = Balita::findOrFail($id);
        return view('admin.balita.edit', compact('balita'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'nama_ortu' => 'required',
            'alamat' => 'required',
        ]);

        $balita = Balita::findOrFail($id);

        $balita->update([
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_ortu' => $request->nama_ortu,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.balita.index')
            ->with('success', 'Data balita berhasil diupdate');
    }

    public function destroy($id)
    {
        $balita = Balita::findOrFail($id);
        $balita->delete();

        return redirect()->route('admin.balita.index')
            ->with('success', 'Data balita berhasil dihapus');
    }
}