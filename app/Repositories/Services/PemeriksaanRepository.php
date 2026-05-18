<?php

namespace App\Repositories\Services;

use App\Models\Pemeriksaan;
use App\Repositories\Interfaces\PemeriksaanRepositoryInterface;

class PemeriksaanRepository implements PemeriksaanRepositoryInterface
{
    public function getAll()
    {
        return Pemeriksaan::with('balita')
            ->latest()
            ->paginate(5);
    }

    public function getById($id)
    {
        return Pemeriksaan::findOrFail($id);
    }

    public function store($data)
    {
        return Pemeriksaan::create($data);
    }

    public function update($id, $data)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);

        return $pemeriksaan->update($data);
    }

    public function delete($id)
    {
        $pemeriksaan = Pemeriksaan::findOrFail($id);

        return $pemeriksaan->delete();
    }
}