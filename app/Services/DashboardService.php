<?php

namespace App\Services;

use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Contracts\ClassificationRepositoryInterface;
use App\Repositories\Contracts\DatasetRepositoryInterface;
use App\Repositories\Contracts\ModelEvaluationRepositoryInterface;
use App\Models\User;
use App\Models\Classification;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    protected StudentRepositoryInterface $studentRepository;
    protected ClassificationRepositoryInterface $classificationRepository;
    protected DatasetRepositoryInterface $datasetRepository;
    protected ModelEvaluationRepositoryInterface $evaluationRepository;

    public function __construct(
        StudentRepositoryInterface $studentRepository,
        ClassificationRepositoryInterface $classificationRepository,
        DatasetRepositoryInterface $datasetRepository,
        ModelEvaluationRepositoryInterface $evaluationRepository
    ) {
        $this->studentRepository = $studentRepository;
        $this->classificationRepository = $classificationRepository;
        $this->datasetRepository = $datasetRepository;
        $this->evaluationRepository = $evaluationRepository;
    }

    /**
     * Get statistics for admin dashboard.
     */
    public function getAdminStats(): array
    {
        $latestEvaluation = $this->evaluationRepository->getLatest();
        
        return [
            'total_users' => User::count(),
            'total_students' => $this->studentRepository->count(),
            'total_classifications' => $this->classificationRepository->count(),
            'total_dataset' => $this->datasetRepository->count(),
            'model_accuracy' => $latestEvaluation ? $latestEvaluation->accuracy : null,
            'dataset_distribution' => $this->datasetRepository->getDistribution(),
            'classification_distribution' => $this->classificationRepository->getDistribution(),
        ];
    }

    /**
     * Get statistics for teacher dashboard.
     */
    public function getTeacherStats(): array
    {
        // Monthly stats of classifications for chart
        $monthlyStats = Classification::select(
                DB::raw("DATE_FORMAT(classified_at, '%Y-%m') as month"),
                DB::raw("count(*) as total")
            )
            ->whereNotNull('classified_at')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->pluck('total', 'month')
            ->toArray();

        return [
            'total_students' => $this->studentRepository->count(),
            'total_classifications' => $this->classificationRepository->count(),
            'classification_distribution' => $this->classificationRepository->getDistribution(),
            'monthly_classification_trend' => $monthlyStats,
        ];
    }
}
