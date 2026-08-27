<?php

namespace App\Repositories\Contracts;

use App\Models\Classification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ClassificationRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function find(int $id): ?Classification;
    public function create(array $data): Classification;
    public function count(): int;
    public function getDistribution(): array;
    public function getRecentClassifications(int $limit = 5): Collection;
    public function findLatestForStudent(int $studentId): ?Classification;
}
