<?php

namespace App\Http\Controllers;

use App\Services\ClassificationService;
use App\Models\Classification;
use Illuminate\Support\Facades\Auth;

class ClassificationController extends Controller
{
    protected ClassificationService $classificationService;

    public function __construct(ClassificationService $classificationService)
    {
        $this->classificationService = $classificationService;
    }

    /**
     * Display a listing of classification results.
     */
    public function index()
    {
        $classifications = $this->classificationService->paginateClassifications(15);
        return view('classifications.index', compact('classifications'));
    }

    /**
     * Display the specified classification result.
     */
    public function show(int $id)
    {
        $classification = $this->classificationService->findClassification($id);
        if (!$classification) {
            abort(404);
        }

        $this->authorize('view', $classification);

        // Group strategies by type
        $strategies = $classification->strategies->where('tipe', 'strategy');
        $materials = $classification->strategies->where('tipe', 'material');

        return view('classifications.result', compact('classification', 'strategies', 'materials'));
    }

    /**
     * Display latest classification for the currently logged in student.
     */
    public function myResult()
    {
        $user = Auth::user();
        if (!$user->isStudent() || !$user->student_id) {
            abort(403, 'Hanya siswa yang dapat mengakses halaman ini.');
        }

        $classification = $this->classificationService->findLatestForStudent($user->student_id);

        if (!$classification) {
            return view('classifications.student_empty');
        }

        // Group strategies by type
        $strategies = $classification->strategies->where('tipe', 'strategy');
        $materials = $classification->strategies->where('tipe', 'material');

        return view('classifications.result', compact('classification', 'strategies', 'materials'));
    }
}
