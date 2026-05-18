<?php

namespace App\Repositories\Services;

use App\Models\Balita;
use App\Repositories\Interfaces\BalitaRepositoryInterface;

class BalitaRepository implements BalitaRepositoryInterface
{
    protected $balita;

    public function __construct(Balita $balita)
    {
        $this->balita = $balita;
    }

    // Ambil semua data
    public function getAll()
    {
        return $this->balita
            ->latest()
            ->get();
    }

    // Ambil data berdasarkan ID
    public function getById($id)
    {
        return $this->balita
            ->findOrFail($id);
    }

    // Simpan data
    public function store(array $data)
    {
        return $this->balita
            ->create($data);
    }

    // Update data
    public function update($id, array $data)
    {
        $balita = $this->getById($id);

        return $balita->update($data);
    }

    // Hapus data
    public function delete($id)
    {
        $balita = $this->getById($id);

        return $balita->delete();
    }

    // Search + Pagination
    public function searchAndPaginate($search)
    {
        return $this->balita
            ->when($search, function ($query, $search) {

                $query->where(
                    'nama',
                    'like',
                    '%' . $search . '%'
                );

            })
            ->latest()
            ->paginate(5);
    }
}