<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Repositories\Eloquent\StudentRepository;
use App\Repositories\Contracts\CtScoreRepositoryInterface;
use App\Repositories\Eloquent\CtScoreRepository;
use App\Repositories\Contracts\ClassificationRepositoryInterface;
use App\Repositories\Eloquent\ClassificationRepository;
use App\Repositories\Contracts\StrategyRepositoryInterface;
use App\Repositories\Eloquent\StrategyRepository;
use App\Repositories\Contracts\DatasetRepositoryInterface;
use App\Repositories\Eloquent\DatasetRepository;
use App\Repositories\Contracts\ModelEvaluationRepositoryInterface;
use App\Repositories\Eloquent\ModelEvaluationRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(StudentRepositoryInterface::class, StudentRepository::class);
        $this->app->bind(CtScoreRepositoryInterface::class, CtScoreRepository::class);
        $this->app->bind(ClassificationRepositoryInterface::class, ClassificationRepository::class);
        $this->app->bind(StrategyRepositoryInterface::class, StrategyRepository::class);
        $this->app->bind(DatasetRepositoryInterface::class, DatasetRepository::class);
        $this->app->bind(ModelEvaluationRepositoryInterface::class, ModelEvaluationRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
