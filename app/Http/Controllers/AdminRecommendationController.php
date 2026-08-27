<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Services\RecommendationService;

class AdminRecommendationController extends Controller
{
    protected RecommendationService $recommendationService;

    public function __construct(RecommendationService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function index()
    {
        $distribution = [
            'Rendah' => Dataset::where('label_ct', 'Rendah')->count(),
            'Sedang' => Dataset::where('label_ct', 'Sedang')->count(),
            'Tinggi' => Dataset::where('label_ct', 'Tinggi')->count(),
        ];
        $total = array_sum($distribution);

        $recommendations = [];
        foreach (['Rendah', 'Sedang', 'Tinggi'] as $kategori) {
            $recommendations[$kategori] = [
                'strategies' => $this->recommendationService->getRecommendationsByCategory($kategori, 'strategy'),
                'materials'  => $this->recommendationService->getRecommendationsByCategory($kategori, 'material'),
            ];
        }

        $samples = [];
        foreach (['Rendah', 'Sedang', 'Tinggi'] as $kategori) {
            $samples[$kategori] = Dataset::where('label_ct', $kategori)->latest()->limit(10)->get();
        }

        return view('admin.rekomendasi-pembelajaran.index', compact('distribution', 'total', 'recommendations', 'samples'));
    }
}
