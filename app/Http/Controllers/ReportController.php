<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Illuminate\Http\Request;

use App\Services\StudentService;
use App\Models\Classification;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    protected ReportService $reportService;
    protected StudentService $studentService;

    public function __construct(ReportService $reportService, StudentService $studentService)
    {
        $this->reportService = $reportService;
        $this->studentService = $studentService;
    }

    public function index(Request $request)
    {
        $kelas    = $request->input('kelas');
        $jurusan  = $request->input('jurusan');
        $kategori = $request->input('kategori');

        $classes = $this->studentService->getClasses();
        $majors  = $this->studentService->getMajors();

        $classifications = $this->reportService->getFilteredPaginated($kelas, $jurusan, $kategori, null, 15);

        // Calculate summary counts from filtered dataset
        $allFiltered = $this->reportService->getFilteredQuery($kelas, $jurusan, $kategori)->get();
        $totalCount  = $allFiltered->count();
        $tinggiCount = $allFiltered->filter(fn($c) => strtolower($c->kategori) === 'tinggi')->count();
        $sedangCount = $allFiltered->filter(fn($c) => strtolower($c->kategori) === 'sedang')->count();
        $rendahCount = $allFiltered->filter(fn($c) => strtolower($c->kategori) === 'rendah')->count();

        return view('reports.index', compact(
            'classifications',
            'classes',
            'majors',
            'kelas',
            'jurusan',
            'kategori',
            'totalCount',
            'tinggiCount',
            'sedangCount',
            'rendahCount'
        ));
    }

    /**
     * Export PDF report.
     */
    public function exportPdf(Request $request)
    {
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

        $pdf = $this->reportService->generatePdf($kelas, $jurusan, $kategori, $ids);
        $filename = 'laporan_klasifikasi_ct_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Export Excel report.
     */
    public function exportExcel(Request $request)
    {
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

        return $this->reportService->downloadExcel($kelas, $jurusan, $kategori, $ids);
    }

    /**
     * Export single classification PDF.
     */
    public function singlePdf(int $id)
    {
        $classification = Classification::findOrFail($id);

        $user = Auth::user();
        if ($user->isStudent()) {
            if ($user->student_id !== $classification->student_id) {
                abort(403, 'Anda hanya dapat mengunduh laporan hasil asesmen milik Anda sendiri.');
            }
        }

        $pdf = $this->reportService->generateSinglePdf($id);
        $filename = 'laporan_siswa_' . ($classification->student->nis ?? $id) . '_' . now()->format('Ymd') . '.pdf';
        return $pdf->download($filename);
    }
}
