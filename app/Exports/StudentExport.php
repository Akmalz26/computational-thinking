<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected array $filters;
    protected ?array $ids;

    public function __construct(array $filters = [], ?array $ids = null)
    {
        $this->filters = $filters;
        $this->ids = $ids;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Student::with(['latestClassification', 'latestScore']);

        if (!empty($this->ids)) {
            $query->whereIn('id', $this->ids);
            return $query->orderBy('nama', 'asc')->get();
        }

        if (!empty($this->filters['search'])) {
            $search = trim($this->filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['kelas'])) {
            $query->where('kelas', $this->filters['kelas']);
        }

        if (!empty($this->filters['jurusan'])) {
            $query->where('jurusan', $this->filters['jurusan']);
        }

        if (!empty($this->filters['kategori'])) {
            $kategori = strtolower(trim($this->filters['kategori']));
            if ($kategori === 'belum' || $kategori === 'belum_dinilai') {
                $query->doesntHave('latestClassification');
            } else {
                $query->whereHas('latestClassification', function ($q) use ($kategori) {
                    $q->whereRaw('LOWER(kategori) = ?', [$kategori]);
                });
            }
        }

        return $query->orderBy('nama', 'asc')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'No',
            'NIS',
            'Nama Siswa',
            'Kelas',
            'Jurusan',
            'Status Klasifikasi',
            'Confidence',
            'Decomposition',
            'Pattern Recognition',
            'Abstraction',
            'Algorithmic Thinking',
            'Rerata CT'
        ];
    }

    /**
     * @param mixed $row
     * @return array
     */
    public function map($row): array
    {
        static $no = 0;
        $no++;

        $cls = $row->latestClassification;
        $score = $row->latestScore;

        $avg = $score ? ($score->decomposition + $score->pattern_recognition + $score->abstraction + $score->algorithmic_thinking) / 4.0 : null;

        return [
            $no,
            $row->nis,
            $row->nama,
            $row->kelas,
            $row->jurusan,
            $cls ? $cls->kategori : 'Belum Dinilai',
            $cls ? round($cls->confidence * 100, 2) . '%' : '-',
            $score ? $score->decomposition : '-',
            $score ? $score->pattern_recognition : '-',
            $score ? $score->abstraction : '-',
            $score ? $score->algorithmic_thinking : '-',
            $avg !== null ? round($avg, 2) : '-'
        ];
    }

    /**
     * Apply styles to worksheet.
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1E3A8A']
                ]
            ],
        ];
    }
}
