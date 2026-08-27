<?php

namespace App\Repositories\Contracts;

use App\Models\Dataset;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface DatasetRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function create(array $data): Dataset;
    public function count(): int;
    public function clear(): void;
    public function getDistribution(): array;
}
