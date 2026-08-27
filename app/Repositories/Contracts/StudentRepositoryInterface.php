<?php

namespace App\Repositories\Contracts;

use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface StudentRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getFiltered(array $filters = [], ?array $ids = null): Collection;
    public function getDistinctClasses(): array;
    public function getDistinctMajors(): array;
    public function find(int $id): ?Student;
    public function create(array $data): Student;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function bulkDelete(array $ids): int;
    public function count(): int;
    public function findByNis(string $nis): ?Student;
}
