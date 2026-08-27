<?php

namespace App\Repositories\Contracts;

use App\Models\CtScore;
use Illuminate\Database\Eloquent\Collection;

interface CtScoreRepositoryInterface
{
    public function all(): Collection;
    public function find(int $id): ?CtScore;
    public function create(array $data): CtScore;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function findLatestForStudent(int $studentId): ?CtScore;
}
