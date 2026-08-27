<?php

namespace App\Repositories\Eloquent;

use App\Models\CtScore;
use App\Repositories\Contracts\CtScoreRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class CtScoreRepository implements CtScoreRepositoryInterface
{
    public function all(): Collection
    {
        return CtScore::with('student')->get();
    }

    public function find(int $id): ?CtScore
    {
        return CtScore::with('student')->find($id);
    }

    public function create(array $data): CtScore
    {
        return CtScore::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $score = CtScore::find($id);
        if (!$score) {
            return false;
        }
        return $score->update($data);
    }

    public function delete(int $id): bool
    {
        $score = CtScore::find($id);
        if (!$score) {
            return false;
        }
        return $score->delete();
    }

    public function findLatestForStudent(int $studentId): ?CtScore
    {
        return CtScore::where('student_id', $studentId)->latest()->first();
    }
}
