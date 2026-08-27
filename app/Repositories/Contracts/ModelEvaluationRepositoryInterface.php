<?php

namespace App\Repositories\Contracts;

use App\Models\ModelEvaluation;
use Illuminate\Database\Eloquent\Collection;

interface ModelEvaluationRepositoryInterface
{
    public function create(array $data): ModelEvaluation;
    public function getLatest(): ?ModelEvaluation;
    public function all(): Collection;
}
