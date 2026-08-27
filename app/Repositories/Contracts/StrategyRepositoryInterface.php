<?php

namespace App\Repositories\Contracts;

use App\Models\Strategy;
use Illuminate\Database\Eloquent\Collection;

interface StrategyRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?Strategy;
    public function getByCategoryAndType(string $category, string $type): Collection;
    public function getByCategory(string $category): Collection;
}
