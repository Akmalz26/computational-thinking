<?php

namespace App\Services;

use App\Repositories\Contracts\StrategyRepositoryInterface;
use App\Models\Classification;
use Illuminate\Database\Eloquent\Collection;

class RecommendationService
{
    protected StrategyRepositoryInterface $strategyRepository;

    public function __construct(StrategyRepositoryInterface $strategyRepository)
    {
        $this->strategyRepository = $strategyRepository;
    }

    /**
     * Get strategies by classification category (e.g. Rendah, Sedang, Tinggi) and type (strategy/material).
     */
    public function getRecommendationsByCategory(string $category, ?string $type = null): Collection
    {
        if ($type) {
            return $this->strategyRepository->getByCategoryAndType($category, $type);
        }
        return $this->strategyRepository->getByCategory($category);
    }
}
