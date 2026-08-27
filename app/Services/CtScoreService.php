<?php

namespace App\Services;

use App\Repositories\Contracts\CtScoreRepositoryInterface;
use App\Models\CtScore;
use Illuminate\Database\Eloquent\Collection;

class CtScoreService
{
    protected CtScoreRepositoryInterface $ctScoreRepository;

    public function __construct(CtScoreRepositoryInterface $ctScoreRepository)
    {
        $this->ctScoreRepository = $ctScoreRepository;
    }

    public function getAllScores(): Collection
    {
        return $this->ctScoreRepository->all();
    }

    public function findScore(int $id): ?CtScore
    {
        return $this->ctScoreRepository->find($id);
    }

    public function createScore(array $data): CtScore
    {
        return $this->ctScoreRepository->create($data);
    }

    public function updateScore(int $id, array $data): bool
    {
        return $this->ctScoreRepository->update($id, $data);
    }

    public function deleteScore(int $id): bool
    {
        return $this->ctScoreRepository->delete($id);
    }

    public function findLatestForStudent(int $studentId): ?CtScore
    {
        return $this->ctScoreRepository->findLatestForStudent($studentId);
    }
}
