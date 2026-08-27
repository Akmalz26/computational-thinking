<?php

namespace App\Services;

use App\Repositories\Contracts\ClassificationRepositoryInterface;
use App\Repositories\Contracts\CtScoreRepositoryInterface;
use App\Repositories\Contracts\StrategyRepositoryInterface;
use App\Models\Classification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ClassificationService
{
    protected ClassificationRepositoryInterface $classificationRepository;
    protected CtScoreRepositoryInterface $ctScoreRepository;
    protected StrategyRepositoryInterface $strategyRepository;
    protected MachineLearningService $mlService;

    public function __construct(
        ClassificationRepositoryInterface $classificationRepository,
        CtScoreRepositoryInterface $ctScoreRepository,
        StrategyRepositoryInterface $strategyRepository,
        MachineLearningService $mlService
    ) {
        $this->classificationRepository = $classificationRepository;
        $this->ctScoreRepository = $ctScoreRepository;
        $this->strategyRepository = $strategyRepository;
        $this->mlService = $mlService;
    }

    public function getAllClassifications(): Collection
    {
        return $this->classificationRepository->all();
    }

    public function paginateClassifications(int $perPage = 15): LengthAwarePaginator
    {
        return $this->classificationRepository->paginate($perPage);
    }

    public function findClassification(int $id): ?Classification
    {
        return $this->classificationRepository->find($id);
    }

    /**
     * Run classification for a student with given scores.
     *
     * @param int $studentId
     * @param array $scores
     * @return Classification
     * @throws \Exception
     */
    public function classifyStudent(int $studentId, array $scores): Classification
    {
        return DB::transaction(function () use ($studentId, $scores) {
            $userId = Auth::id();

            // 1. Save score
            $scoreData = array_merge($scores, [
                'student_id' => $studentId,
                'classified_by' => $userId
            ]);
            $ctScore = $this->ctScoreRepository->create($scoreData);

            // 2. Call ML service
            $predictionResult = $this->mlService->predict([
                'decomposition' => $scores['decomposition'],
                'pattern_recognition' => $scores['pattern_recognition'],
                'abstraction' => $scores['abstraction'],
                'algorithmic_thinking' => $scores['algorithmic_thinking'],
            ]);

            $category = $predictionResult['prediction']; // Rendah, Sedang, Tinggi
            $probabilities = $predictionResult['probabilities']; // Class probabilities dictionary

            // Confidence is the probability of the predicted class
            $confidence = $probabilities[$category] ?? 0.0;

            // 3. Save classification
            $classification = $this->classificationRepository->create([
                'student_id' => $studentId,
                'ct_score_id' => $ctScore->id,
                'kategori' => $category,
                'probabilities' => $probabilities,
                'confidence' => $confidence,
                'classified_by' => $userId,
                'classified_at' => now(),
            ]);

            // 4. Load strategies for this category
            $strategies = $this->strategyRepository->getByCategory($category);

            // 5. Save recommendations (linking strategies)
            foreach ($strategies as $strategy) {
                $classification->recommendations()->create([
                    'strategy_id' => $strategy->id
                ]);
            }

            return $classification;
        });
    }

    public function getDistribution(): array
    {
        return $this->classificationRepository->getDistribution();
    }

    public function getRecentClassifications(int $limit = 5): Collection
    {
        return $this->classificationRepository->getRecentClassifications($limit);
    }

    public function findLatestForStudent(int $studentId): ?Classification
    {
        return $this->classificationRepository->findLatestForStudent($studentId);
    }

    public function countClassifications(): int
    {
        return $this->classificationRepository->count();
    }
}
