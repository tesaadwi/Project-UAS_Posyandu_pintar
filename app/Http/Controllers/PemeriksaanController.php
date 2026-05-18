<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\PemeriksaanRepositoryInterface;

class PemeriksaanController extends Controller
{
    protected $pemeriksaanRepository;

    public function __construct(PemeriksaanRepositoryInterface $pemeriksaanRepository)
    {
        $this->pemeriksaanRepository = $pemeriksaanRepository;
    }

    /**
     * INDEX
     */
    public function index()
    {
        $pemeriksaans = $this->pemeriksaanRepository->getAll();

        return view('kader.pemeriksaan.index', compact('pemeriksaans'));
    }

    /**
     * CREATE
     */
    public function create()
    {
        $balitas = Balita::all();

        return view('kader.pemeriksaan.create', compact('balitas'));
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'balita_id' => 'required',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'lingkar_kepala' => 'required|numeric',
            'tanggal_periksa' => 'required|date',
            'catatan' => 'nullable',
        ]);

        // 🔥 AUTO HITUNG STATUS GIZI
        $status = $this->hitungStatusGizi(
            $request->berat_badan,
            $request->tinggi_badan
        );

        $validated['status_gizi'] = $status;

        $this->pemeriksaanRepository->store($validated);

        return redirect()->route('kader.pemeriksaan.index')
            ->with('success', 'Data pemeriksaan berhasil ditambahkan');
    }

    /**
     * SHOW
     */
    public function show($id)
    {
        $pemeriksaan = $this->pemeriksaanRepository->getById($id);

        return view('kader.pemeriksaan.show', compact('pemeriksaan'));
    }

    /**
     * EDIT
     */
    public function edit($id)
    {
        $pemeriksaan = $this->pemeriksaanRepository->getById($id);
        $balitas = Balita::all();

        return view('kader.pemeriksaan.edit', compact('pemeriksaan', 'balitas'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'balita_id' => 'required',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'lingkar_kepala' => 'required|numeric',
            'tanggal_periksa' => 'required|date',
            'catatan' => 'nullable',
        ]);

        // 🔥 AUTO HITUNG STATUS GIZI (UPDATE JUGA)
        $status = $this->hitungStatusGizi(
            $request->berat_badan,
            $request->tinggi_badan
        );

        $validated['status_gizi'] = $status;

        $this->pemeriksaanRepository->update($id, $validated);

        return redirect()->route('kader.pemeriksaan.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * DELETE
     */
    public function destroy($id)
    {
        $this->pemeriksaanRepository->delete($id);

        return redirect()->route('kader.pemeriksaan.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /**
     * 🔥 LOGIKA STATUS GIZI
     */
    private function hitungStatusGizi($bb, $tb)
{
    // 🔴 tambahan stunting (versi sederhana)
    if ($tb < 65) {
        return 'Stunting';
    }

    if ($bb < 10) {
        return 'Gizi Buruk';
    } elseif ($bb < 12) {
        return 'Kurang Gizi';
    } elseif ($bb < 20) {
        return 'Normal';
    } else {
        return 'Lebih Gizi';
    }
}
}