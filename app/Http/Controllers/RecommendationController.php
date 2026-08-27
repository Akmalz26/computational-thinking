<?php

namespace App\Http\Controllers;

use App\Services\ClassificationService;
use App\Services\RecommendationService;
use Illuminate\Support\Facades\Auth;

class RecommendationController extends Controller
{
    protected ClassificationService $classificationService;
    protected RecommendationService $recommendationService;

    public function __construct(
        ClassificationService $classificationService,
        RecommendationService $recommendationService
    ) {
        $this->classificationService = $classificationService;
        $this->recommendationService = $recommendationService;
    }

    /**
     * Show recommendations for a specific classification.
     */
    public function show(int $id)
    {
        $classification = $this->classificationService->findClassification($id);
        if (!$classification) {
            abort(404);
        }
        $this->authorize('view', $classification);

        $strategies = $this->recommendationService->getRecommendationsByCategory($classification->kategori, 'strategy');
        $materials  = $this->recommendationService->getRecommendationsByCategory($classification->kategori, 'material');

        return view('recommendations.show', compact('classification', 'strategies', 'materials'));
    }

    /**
     * Show recommendations for the logged-in student.
     */
    public function myRecommendations()
    {
        $user = Auth::user();
        if (!$user->isStudent() || !$user->student_id) {
            abort(403);
        }

        $classification = $this->classificationService->findLatestForStudent($user->student_id);
        if (!$classification) {
            return view('recommendations.empty');
        }

        $strategies = $this->recommendationService->getRecommendationsByCategory($classification->kategori, 'strategy');
        $materials  = $this->recommendationService->getRecommendationsByCategory($classification->kategori, 'material');

        return view('recommendations.show', compact('classification', 'strategies', 'materials'));
    }
}
