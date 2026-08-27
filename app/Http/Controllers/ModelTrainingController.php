<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ModelEvaluationRepositoryInterface;
use App\Services\DatasetService;
use App\Services\MachineLearningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ModelTrainingController extends Controller
{
    protected MachineLearningService $mlService;
    protected ModelEvaluationRepositoryInterface $evaluationRepository;
    protected DatasetService $datasetService;

    public function __construct(
        MachineLearningService $mlService,
        ModelEvaluationRepositoryInterface $evaluationRepository,
        DatasetService $datasetService
    ) {
        $this->mlService = $mlService;
        $this->evaluationRepository = $evaluationRepository;
        $this->datasetService = $datasetService;
    }

    /**
     * Show the training page.
     */
    public function index()
    {
        $latestEval   = $this->evaluationRepository->getLatest();
        $datasetCount = $this->datasetService->countDataset();

        return view('training.index', compact('latestEval', 'datasetCount'));
    }

    /**
     * Train the model using the stored dataset.
     */
    public function train(Request $request)
    {
        try {
            $datasetCount = $this->datasetService->countDataset();
            if ($datasetCount === 0) {
                return redirect()->back()
                    ->with('error', 'Dataset kosong. Silakan import dataset terlebih dahulu.');
            }

            // Export dataset from DB to CSV
            $csvPath = storage_path('app/datasets/training_data.csv');
            $this->datasetService->exportToCsv($csvPath);

            // Train model
            $result = $this->mlService->trainModel($csvPath);

            // Save evaluation result to DB
            $this->evaluationRepository->create([
                'accuracy'              => $result['accuracy'],
                'precision_score'       => $result['precision'],
                'recall'                => $result['recall'],
                'f1_score'              => $result['f1_score'],
                'auc_score'             => $result['auc_score'] ?? $result['auc_weighted'] ?? $result['auc_macro'] ?? null,
                'confusion_matrix'      => $result['confusion_matrix'],
                'classification_report' => $result['metrics_per_class'] ?? null,
                'roc_curve'             => $result['roc_curve'] ?? null,
                'dataset_size'          => $result['dataset_size'],
                'training_size'         => $result['training_size'],
                'testing_size'          => $result['testing_size'],
                'model_path'            => $result['model_path'],
                'trained_by'            => Auth::id(),
                'trained_at'            => now(),
            ]);

            $acc = round($result['accuracy'] * 100, 2);
            return redirect()->route('admin.evaluation')
                ->with('success', "Model berhasil dilatih! Akurasi: {$acc}%");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Training gagal: ' . $e->getMessage());
        }
    }
}
