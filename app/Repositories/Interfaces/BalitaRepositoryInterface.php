<?php

namespace App\Repositories\Interfaces;

interface BalitaRepositoryInterface
{
    public function getAll();

    public function searchAndPaginate($search);

    public function store(array $data);

    public function getById($id);

    public function update($id, array $data);

    public function delete($id);
}