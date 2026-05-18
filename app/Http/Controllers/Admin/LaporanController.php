<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Balita;

class LaporanController extends Controller
{
    /**
     * Halaman laporan (tampilan + filter)
     */
    public function index(Request $request)
    {
        $query = Balita::query();

        // Filter tanggal jika diisi
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $balita = $query->latest()->get();

        return view('admin.laporan.index', compact('balita'));
    }

    /**
     * Cetak laporan (print view)
     */
    public function cetak(Request $request)
    {
        $query = Balita::query();

        // Filter tanggal jika diisi
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $balita = $query->latest()->get();

        return view('admin.laporan.cetak', compact('balita'));
    }
}