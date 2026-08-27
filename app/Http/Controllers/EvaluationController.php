<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ModelEvaluationRepositoryInterface;

class EvaluationController extends Controller
{
    protected ModelEvaluationRepositoryInterface $evaluationRepository;

    public function __construct(ModelEvaluationRepositoryInterface $evaluationRepository)
    {
        $this->evaluationRepository = $evaluationRepository;
    }

    /**
     * Display model evaluation metrics and confusion matrix.
     */
    public function index()
    {
        $evaluation = $this->evaluationRepository->getLatest();
        $history    = $this->evaluationRepository->all();

        return view('evaluation.index', compact('evaluation', 'history'));
    }
}
