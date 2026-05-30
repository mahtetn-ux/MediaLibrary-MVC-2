<?php

namespace App\Contract;

interface BaseInterface
{
    // public function findAll(int $limit, int $offset): array;
    public function insert(array $data): bool;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}
