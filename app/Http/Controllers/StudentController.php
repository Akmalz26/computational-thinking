<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use App\Services\StudentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Exports\StudentExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    protected StudentService $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Student::class);

        $search   = $request->input('search');
        $kelas    = $request->input('kelas');
        $jurusan  = $request->input('jurusan');
        $kategori = $request->input('kategori');

        $filters = array_filter(compact('search', 'kelas', 'jurusan', 'kategori'), fn($v) => !is_null($v) && $v !== '');

        $students = $this->studentService->paginateStudents(15, $filters);
        $classes  = $this->studentService->getClasses();
        $majors   = $this->studentService->getMajors();

        return view('students.index', compact('students', 'search', 'kelas', 'jurusan', 'kategori', 'classes', 'majors'));
    }

    /**
     * Export student list to PDF.
     */
    public function exportPdf(Request $request)
    {
        $this->authorize('viewAny', Student::class);

        $search   = $request->input('search');
        $kelas    = $request->input('kelas');
        $jurusan  = $request->input('jurusan');
        $kategori = $request->input('kategori');

        $rawIds = $request->input('ids');
        $ids = null;
        if (is_array($rawIds)) {
            $ids = $rawIds;
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $ids = array_filter(explode(',', $rawIds));
        }

        $filters = array_filter(compact('search', 'kelas', 'jurusan', 'kategori'), fn($v) => !is_null($v) && $v !== '');
        $students = $this->studentService->getFilteredStudents($filters, $ids);

        $pdf = Pdf::loadView('students.pdf', compact('students', 'kelas', 'jurusan', 'kategori', 'search', 'ids'));
        $pdf->setPaper('a4', 'landscape');

        $filename = 'data_siswa_' . now()->format('Ymd_His') . '.pdf';
        return $pdf->download($filename);
    }

    /**
     * Export student list to Excel.
     */
    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', Student::class);

        $search   = $request->input('search');
        $kelas    = $request->input('kelas');
        $jurusan  = $request->input('jurusan');
        $kategori = $request->input('kategori');

        $rawIds = $request->input('ids');
        $ids = null;
        if (is_array($rawIds)) {
            $ids = $rawIds;
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $ids = array_filter(explode(',', $rawIds));
        }

        $filters = array_filter(compact('search', 'kelas', 'jurusan', 'kategori'), fn($v) => !is_null($v) && $v !== '');
        $filename = 'data_siswa_' . now()->format('Ymd_His') . '.xlsx';

        return Excel::download(new StudentExport($filters, $ids), $filename);
    }

    /**
     * Bulk delete students.
     */
    public function bulkDelete(Request $request)
    {
        $this->authorize('delete', Student::class);

        $rawIds = $request->input('ids');
        $ids = [];
        if (is_array($rawIds)) {
            $ids = $rawIds;
        } elseif (is_string($rawIds) && trim($rawIds) !== '') {
            $ids = array_filter(explode(',', $rawIds));
        }

        if (empty($ids)) {
            return back()->with('error', 'Tidak ada data siswa yang dipilih.');
        }

        $count = $this->studentService->bulkDeleteStudents($ids);

        $prefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
        return redirect()->route($prefix . '.students.index')
            ->with('success', "{$count} data siswa berhasil dihapus.");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Student::class);
        return view('students.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        $data = $request->validated();
        // Link to the user who creates them
        $data['user_id'] = Auth::id();

        $this->studentService->createStudent($data);

        $prefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
        return redirect()->route($prefix . '.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $student = $this->studentService->findStudent($id);
        if (!$student) {
            abort(404);
        }

        $this->authorize('view', $student);

        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $student = $this->studentService->findStudent($id);
        if (!$student) {
            abort(404);
        }

        $this->authorize('update', $student);

        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, int $id)
    {
        $student = $this->studentService->findStudent($id);
        if (!$student) {
            abort(404);
        }

        $this->authorize('update', $student);

        $this->studentService->updateStudent($id, $request->validated());

        $prefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
        return redirect()->route($prefix . '.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $student = $this->studentService->findStudent($id);
        if (!$student) {
            abort(404);
        }

        $this->authorize('delete', $student);

        $this->studentService->deleteStudent($id);

        $prefix = Auth::user()->isAdmin() ? 'admin' : 'teacher';
        return redirect()->route($prefix . '.students.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
