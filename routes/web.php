<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CtScoreController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\ModelTrainingController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AdminRecommendationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/* -------------------------------------------------------------------------- */
/* Public / Auth                                                               */
/* -------------------------------------------------------------------------- */
Route::get('/', function () {
    return redirect()->route('login');
});

/* -------------------------------------------------------------------------- */
/* Dashboard (role-aware redirect)                                             */
/* -------------------------------------------------------------------------- */
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /* ---------------------------------------------------------------------- */
    /* ADMIN routes                                                            */
    /* ---------------------------------------------------------------------- */
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // User management
        Route::resource('users', UserManagementController::class)->names([
            'index'   => 'users.index',
            'create'  => 'users.create',
            'store'   => 'users.store',
            'edit'    => 'users.edit',
            'update'  => 'users.update',
            'destroy' => 'users.destroy',
        ]);

        // Dataset management
        Route::get('/datasets',         [DatasetController::class, 'index'])->name('datasets.index');
        Route::post('/datasets/import', [DatasetController::class, 'import'])->name('datasets.import');
        Route::delete('/datasets/clear',[DatasetController::class, 'clear'])->name('datasets.clear');

        // Model training
        Route::get('/training',         [ModelTrainingController::class, 'index'])->name('training');
        Route::post('/training/train',  [ModelTrainingController::class, 'train'])->name('training.train');

        // Evaluation
        Route::get('/evaluation', [EvaluationController::class, 'index'])->name('evaluation');

        // Student management (Admin)
        Route::get('/students/pdf',          [StudentController::class, 'exportPdf'])->name('students.pdf');
        Route::get('/students/excel',        [StudentController::class, 'exportExcel'])->name('students.excel');
        Route::post('/students/bulk-delete', [StudentController::class, 'bulkDelete'])->name('students.bulk_delete');
        Route::resource('students', StudentController::class)->names([
            'index'   => 'students.index',
            'create'  => 'students.create',
            'store'   => 'students.store',
            'show'    => 'students.show',
            'edit'    => 'students.edit',
            'update'  => 'students.update',
            'destroy' => 'students.destroy',
        ]);

        // Learning Recommendations
        Route::get('/rekomendasi-pembelajaran', [AdminRecommendationController::class, 'index'])->name('rekomendasi');

        // Reports
        Route::get('/reports',           [ReportController::class, 'index'])->name('reports');
        Route::get('/reports/pdf',       [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/excel',     [ReportController::class, 'exportExcel'])->name('reports.excel');
        Route::get('/reports/pdf/{id}',  [ReportController::class, 'singlePdf'])->name('reports.single_pdf');
    });

    /* ---------------------------------------------------------------------- */
    /* TEACHER routes                                                          */
    /* ---------------------------------------------------------------------- */
    Route::middleware(['role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'teacher'])->name('dashboard');

        // Student CRUD & Exports
        Route::get('/students/pdf',          [StudentController::class, 'exportPdf'])->name('students.pdf');
        Route::get('/students/excel',        [StudentController::class, 'exportExcel'])->name('students.excel');
        Route::post('/students/bulk-delete', [StudentController::class, 'bulkDelete'])->name('students.bulk_delete');
        Route::resource('students', StudentController::class)->names([
            'index'   => 'students.index',
            'create'  => 'students.create',
            'store'   => 'students.store',
            'show'    => 'students.show',
            'edit'    => 'students.edit',
            'update'  => 'students.update',
            'destroy' => 'students.destroy',
        ]);

        // CT Scores – input form & store (auto-classifies)
        Route::get('/ct-scores',        [CtScoreController::class, 'index'])->name('ct-scores.index');
        Route::get('/ct-scores/create', [CtScoreController::class, 'create'])->name('ct-scores.create');
        Route::post('/ct-scores',       [CtScoreController::class, 'store'])->name('ct-scores.store');

        // Classification results
        Route::get('/classifications',       [ClassificationController::class, 'index'])->name('classifications.index');
        Route::get('/classifications/{id}',  [ClassificationController::class, 'show'])->name('classifications.show');

        // Recommendations
        Route::get('/recommendations/{id}',  [RecommendationController::class, 'show'])->name('recommendations.show');

        // Reports
        Route::get('/reports',           [ReportController::class, 'index'])->name('reports');
        Route::get('/reports/pdf',       [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/excel',     [ReportController::class, 'exportExcel'])->name('reports.excel');
        Route::get('/reports/pdf/{id}',  [ReportController::class, 'singlePdf'])->name('reports.single_pdf');
    });

    /* ---------------------------------------------------------------------- */
    /* STUDENT routes                                                          */
    /* ---------------------------------------------------------------------- */
    Route::middleware(['role:student'])->prefix('student')->name('student.')->group(function () {

        Route::get('/dashboard',        [DashboardController::class, 'student'])->name('dashboard');
        Route::get('/classification',   [ClassificationController::class, 'myResult'])->name('classification');
        Route::get('/recommendations',  [RecommendationController::class, 'myRecommendations'])->name('recommendations');
        Route::get('/reports/pdf/{id}', [ReportController::class, 'singlePdf'])->name('reports.single_pdf');
    });

});

/* -------------------------------------------------------------------------- */
/* Breeze Auth routes (login / logout only – no registration)                 */
/* -------------------------------------------------------------------------- */
require __DIR__ . '/auth.php';
