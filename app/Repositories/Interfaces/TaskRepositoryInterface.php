<?php

namespace App\Repositories\Interfaces;

interface TaskRepositoryInterface
{
    public function all(array $filters = []);

    public function store(array $data);

    public function find(int $id);

    public function update(int $id, array $data);

    public function delete(int $id);
}
