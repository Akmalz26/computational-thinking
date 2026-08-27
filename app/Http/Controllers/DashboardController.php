<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\ClassificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;
    protected ClassificationService $classificationService;

    public function __construct(DashboardService $dashboardService, ClassificationService $classificationService)
    {
        $this->dashboardService = $dashboardService;
        $this->classificationService = $classificationService;
    }

    /**
     * Redirect to the correct dashboard based on role.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isTeacher()) {
            return redirect()->route('teacher.dashboard');
        } elseif ($user->isStudent()) {
            return redirect()->route('student.dashboard');
        }

        abort(403);
    }

    /**
     * Admin dashboard.
     */
    public function admin()
    {
        $stats = $this->dashboardService->getAdminStats();
        return view('dashboard.admin', compact('stats'));
    }

    /**
     * Teacher dashboard.
     */
    public function teacher()
    {
        $stats = $this->dashboardService->getTeacherStats();
        return view('dashboard.teacher', compact('stats'));
    }

    /**
     * Student dashboard.
     */
    public function student()
    {
        $user = Auth::user();
        $student = $user->student;

        if (!$student) {
            return view('dashboard.student', [
                'student' => null,
                'classification' => null,
                'score' => null
            ]);
        }

        // Get student's latest score and classification
        $score = $student->latestScore;
        $classification = $student->latestClassification()->with('strategies')->first();

        // Separate strategies and materials if classification exists
        $strategies = null;
        $materials = null;
        if ($classification) {
            $strategies = $classification->strategies->where('tipe', 'strategy');
            $materials = $classification->strategies->where('tipe', 'material');
        }

        return view('dashboard.student', compact('student', 'classification', 'score', 'strategies', 'materials'));
    }
}
