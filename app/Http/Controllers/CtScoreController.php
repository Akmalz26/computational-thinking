<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCtScoreRequest;
use App\Services\CtScoreService;
use App\Services\StudentService;
use App\Services\ClassificationService;
use Illuminate\Http\Request;

class CtScoreController extends Controller
{
    protected CtScoreService $ctScoreService;
    protected StudentService $studentService;
    protected ClassificationService $classificationService;

    public function __construct(
        CtScoreService $ctScoreService,
        StudentService $studentService,
        ClassificationService $classificationService
    ) {
        $this->ctScoreService = $ctScoreService;
        $this->studentService = $studentService;
        $this->classificationService = $classificationService;
    }

    /**
     * Display a listing of scores.
     */
    public function index()
    {
        $scores = $this->ctScoreService->getAllScores();
        return view('ct-scores.index', compact('scores'));
    }

    /**
     * Show the form for creating a new CT score.
     */
    public function create(Request $request)
    {
        $selectedStudentId = $request->query('student_id');
        $students = $this->studentService->getAllStudents();

        return view('ct-scores.create', compact('students', 'selectedStudentId'));
    }

    /**
     * Store a newly created CT score and run classification.
     */
    public function store(StoreCtScoreRequest $request)
    {
        $data = $request->validated();

        try {
            // We run the classification directly which also saves the CT score!
            $classification = $this->classificationService->classifyStudent(
                $data['student_id'],
                [
                    'decomposition' => $data['decomposition'],
                    'pattern_recognition' => $data['pattern_recognition'],
                    'abstraction' => $data['abstraction'],
                    'algorithmic_thinking' => $data['algorithmic_thinking'],
                ]
            );

            return redirect()->route('teacher.classifications.show', $classification->id)
                ->with('success', 'Nilai CT berhasil disimpan dan diklasifikasikan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan dan mengklasifikasikan: ' . $e->getMessage());
        }
    }
}
