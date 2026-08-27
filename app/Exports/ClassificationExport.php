<?php

namespace App\Exports;

use App\Models\Classification;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ClassificationExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected ?string $kelas;
    protected ?string $jurusan;
    protected ?string $kategori;
    protected ?array $ids;

    public function __construct(?string $kelas = null, ?string $jurusan = null, ?string $kategori = null, ?array $ids = null)
    {
        $this->kelas = $kelas;
        $this->jurusan = $jurusan;
        $this->kategori = $kategori;
        $this->ids = $ids;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Classification::with(['student', 'ctScore', 'strategies']);

        if (!empty($this->ids)) {
            $query->whereIn('id', $this->ids);
            return $query->latest()->get();
        }

        $kelas = trim($this->kelas ?? '');
        if ($kelas !== '') {
            $query->whereHas('student', function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            });
        }

        $jurusan = trim($this->jurusan ?? '');
        if ($jurusan !== '') {
            $query->whereHas('student', function ($q) use ($jurusan) {
                $q->where('jurusan', $jurusan);
            });
        }

        $kategori = trim($this->kategori ?? '');
        if ($kategori !== '') {
            $query->whereRaw('LOWER(kategori) = ?', [strtolower($kategori)]);
        }

        return $query->latest()->get();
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
            'Decomposition',
            'Pattern Recognition',
            'Abstraction',
            'Algorithmic Thinking',
            'Rata-rata CT',
            'Kategori CT',
            'Confidence',
            'Probabilitas (Rendah)',
            'Probabilitas (Sedang)',
            'Probabilitas (Tinggi)',
            'Tanggal Klasifikasi'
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

        $student = $row->student;
        $score = $row->ctScore;
        $avg = $score ? ($score->decomposition + $score->pattern_recognition + $score->abstraction + $score->algorithmic_thinking) / 4.0 : 0;
        $probs = array_change_key_case($row->probabilities ?? [], CASE_LOWER);
        $probRendah = isset($probs['rendah']) ? round($probs['rendah'] * 100, 2) . '%' : '0%';
        $probSedang = isset($probs['sedang']) ? round($probs['sedang'] * 100, 2) . '%' : '0%';
        $probTinggi = isset($probs['tinggi']) ? round($probs['tinggi'] * 100, 2) . '%' : '0%';

        return [
            $no,
            $student->nis ?? '',
            $student->nama ?? '',
            $student->kelas ?? '',
            $student->jurusan ?? '',
            $score->decomposition ?? 0,
            $score->pattern_recognition ?? 0,
            $score->abstraction ?? 0,
            $score->algorithmic_thinking ?? 0,
            round($avg, 2),
            $row->kategori,
            round($row->confidence * 100, 2) . '%',
            $probRendah,
            $probSedang,
            $probTinggi,
            $row->classified_at ? $row->classified_at->format('d-m-Y H:i') : ''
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
                    'startColor' => ['rgb' => '2C3E50']
                ]
            ],
        ];
    }
}
