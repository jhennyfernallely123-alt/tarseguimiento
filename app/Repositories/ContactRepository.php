<?php

namespace App\Repositories;

use App\Interfaces\ContactRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class ContactRepository implements ContactRepositoryInterface
{
    public function getAll(int $perPage = 10): LengthAwarePaginator
    {
        // TODO: Implementar con modelo Eloquent cuando exista
        return new LengthAwarePaginator([], 0, $perPage);
    }

    public function findById(int $id): ?object
    {
        // TODO: Implementar con modelo Eloquent
        return null;
    }

    public function create(array $data): object
    {
        // TODO: Implementar con modelo Eloquent
        return (object) $data;
    }

    public function updateStatus(int $id, string $status): bool
    {
        // TODO: Implementar con modelo Eloquent
        return true;
    }

    public function delete(int $id): bool
    {
        // TODO: Implementar con modelo Eloquent
        return true;
    }
}
