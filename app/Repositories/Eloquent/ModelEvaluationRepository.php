<?php

namespace App\Repositories\Eloquent;

use App\Models\ModelEvaluation;
use App\Repositories\Contracts\ModelEvaluationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ModelEvaluationRepository implements ModelEvaluationRepositoryInterface
{
    public function create(array $data): ModelEvaluation
    {
        return ModelEvaluation::create($data);
    }

    public function getLatest(): ?ModelEvaluation
    {
        return ModelEvaluation::with('trainer')->latest()->first();
    }

    public function all(): Collection
    {
        return ModelEvaluation::with('trainer')->latest()->get();
    }
}
