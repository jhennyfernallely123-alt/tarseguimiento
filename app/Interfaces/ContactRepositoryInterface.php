<?php

namespace App\Interfaces;

interface ContactRepositoryInterface
{
    public function getAll(int $perPage = 10): object;
    public function findById(int $id): ?object;
    public function create(array $data): object;
    public function updateStatus(int $id, string $status): bool;
    public function delete(int $id): bool;
}
