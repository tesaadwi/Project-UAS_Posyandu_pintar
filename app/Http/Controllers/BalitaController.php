<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BalitaController extends Controller
{
    /**
     * Tampilkan semua data balita
     */
    public function index()
    {
        $balitas = Balita::latest()->paginate(10);

        return view('balita.index', compact('balitas'));
    }

    /**
     * Form tambah data
     */
    public function create()
    {
        return view('balita.create');
    }

    /**
     * Simpan data balita
     */
    public function store(Request $request)
    {
        // VALIDASI
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'nama_ortu' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ]);

        // SIMPAN DATA
        Balita::create([
        'user_id' => auth()->id(), 
        'nama' => $request->nama,
        'tanggal_lahir' => $request->tanggal_lahir,
        'jenis_kelamin' => $request->jenis_kelamin,
        'nama_ortu' => $request->nama_ortu,
        'alamat' => $request->alamat,
    ]);

        return redirect()->route('balita.index')
            ->with('success', 'Data balita berhasil ditambahkan');
    }

    /**
     * Form edit data
     */
    public function edit($id)
    {
        $balita = Balita::findOrFail($id);

        return view('balita.edit', compact('balita'));
    }

    /**
     * Update data balita
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'nama_ortu' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ]);

        $balita = Balita::findOrFail($id);

        $balita->update([
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_ortu' => $request->nama_ortu,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('balita.index')
            ->with('success', 'Data balita berhasil diupdate');
    }

    /**
     * Hapus data balita
     */
    public function destroy($id)
    {
        $balita = Balita::findOrFail($id);
        $balita->delete();

        return redirect()->route('balita.index')
            ->with('success', 'Data balita berhasil dihapus');
    }

// detail
public function show($id)
{
    $balita = Balita::findOrFail($id);

    return view('balita.show', compact('balita'));
}
    /**
     * Export PDF
     */
    public function exportPdf()
    {
        $balitas = Balita::all();

        $pdf = Pdf::loadView('balita.pdf', compact('balitas'));
        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('data-balita.pdf');
    }
}