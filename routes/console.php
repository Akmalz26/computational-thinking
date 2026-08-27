<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('ml:init-run', function () {
    $datasetPath = base_path('Dataset_CT_SMK_50_35_15.csv');
    $this->info("Importing dataset from {$datasetPath}...");
    
    $datasetService = app(\App\Services\DatasetService::class);
    $stats = $datasetService->importFromCsv($datasetPath, true);
    $this->info("Import complete: " . json_encode($stats));
    
    $this->info("Training model...");
    $mlService = app(\App\Services\MachineLearningService::class);
    
    $result = $mlService->trainModel($datasetPath);
    $this->info("Training complete: Accuracy: " . ($result['accuracy'] * 100) . "%");
    
    // Save to ModelEvaluation table
    $evalRepository = app(\App\Repositories\Contracts\ModelEvaluationRepositoryInterface::class);
    $evalRepository->create([
        'accuracy' => $result['accuracy'],
        'precision_score' => $result['precision'],
        'recall' => $result['recall'],
        'f1_score' => $result['f1_score'],
        'confusion_matrix' => $result['confusion_matrix'],
        'classification_report' => $result['metrics_per_class'],
        'dataset_size' => $result['dataset_size'],
        'training_size' => $result['training_size'],
        'testing_size' => $result['testing_size'],
        'model_path' => $result['model_path'],
        'trained_by' => 1, // System / Admin
        'trained_at' => now(),
    ]);
    
    $this->info("Saved metrics to database.");
    
    // Test prediction
    $this->info("Testing prediction...");
    $pred = $mlService->predict([
        'decomposition' => 80,
        'pattern_recognition' => 75,
        'abstraction' => 70,
        'algorithmic_thinking' => 85,
    ]);
    $this->info("Prediction result: " . json_encode($pred));
});
