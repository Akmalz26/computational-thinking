<?php

namespace App\Services;

use App\Exports\ClassificationExport;
use App\Models\Classification;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportService
{
    /**
     * Get query for filtered classifications.
     */
    public function getFilteredQuery(?string $kelas = null, ?string $jurusan = null, ?string $kategori = null, ?array $ids = null)
    {
        $query = Classification::with(['student', 'ctScore', 'strategies']);

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
            return $query->latest();
        }

        $kelas = trim($kelas ?? '');
        if ($kelas !== '') {
            $query->whereHas('student', function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }

        $jurusan = trim($jurusan ?? '');
        if ($jurusan !== '') {
            $query->whereHas('student', function ($q) use ($jurusan) {
                $q->where('jurusan', $jurusan);
            });
        }

        $kategori = trim($kategori ?? '');
        if ($kategori !== '') {
            $query->whereRaw('LOWER(kategori) = ?', [strtolower($kategori)]);
        }

        return $query->latest();
    }

    /**
     * Get paginated filtered classifications for preview table.
     */
    public function getFilteredPaginated(?string $kelas = null, ?string $jurusan = null, ?string $kategori = null, ?array $ids = null, int $perPage = 15)
    {
        return $this->getFilteredQuery($kelas, $jurusan, $kategori, $ids)->paginate($perPage);
    }

    /**
     * Download Excel file of classifications.
     */
    public function downloadExcel(?string $kelas = null, ?string $jurusan = null, ?string $kategori = null, ?array $ids = null)
    {
        $filename = 'laporan_klasifikasi_ct_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new ClassificationExport($kelas, $jurusan, $kategori, $ids), $filename);
    }

    /**
     * Generate PDF stream for classification results.
     */
    public function generatePdf(?string $kelas = null, ?string $jurusan = null, ?string $kategori = null, ?array $ids = null)
    {
        $classifications = $this->getFilteredQuery($kelas, $jurusan, $kategori, $ids)->get();

        $pdf = Pdf::loadView('reports.pdf', compact('classifications', 'kelas', 'jurusan', 'kategori'));
        
        // Set paper size to A4 Landscape for proper table width
        $pdf->setPaper('a4', 'landscape');

        return $pdf;
    }

    /**
     * Generate PDF stream for single classification.
     */
    public function generateSinglePdf(int $id)
    {
        $classification = Classification::with(['student', 'ctScore', 'strategies', 'teacher'])->findOrFail($id);

        // Separate strategies and materials
        $strategies = $classification->strategies->where('tipe', 'strategy');
        $materials = $classification->strategies->where('tipe', 'material');

        $pdf = Pdf::loadView('reports.single_pdf', compact('classification', 'strategies', 'materials'));
        $pdf->setPaper('a4', 'portrait');

        return $pdf;
    }
}
