<?php

namespace App\Services;

use App\Repositories\Contracts\DatasetRepositoryInterface;
use App\Models\Dataset;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Collection;
use PhpOffice\PhpSpreadsheet\IOFactory;

class DatasetService
{
    protected DatasetRepositoryInterface $datasetRepository;

    public function __construct(DatasetRepositoryInterface $datasetRepository)
    {
        $this->datasetRepository = $datasetRepository;
    }

    public function getAllDataset(): Collection
    {
        return $this->datasetRepository->all();
    }

    public function paginateDataset(int $perPage = 15): LengthAwarePaginator
    {
        return $this->datasetRepository->paginate($perPage);
    }

    public function countDataset(): int
    {
        return $this->datasetRepository->count();
    }

    public function getDistribution(): array
    {
        return $this->datasetRepository->getDistribution();
    }

    /**
     * Import dataset from a CSV file.
     *
     * @param string $filePath Absolute path to the CSV file
     * @param bool $truncate True if previous dataset records should be cleared
     * @return array Import statistics
     * @throws \Exception
     */
    public function importFromCsv(string $filePath, bool $truncate = true): array
    {
        if (!file_exists($filePath)) {
            throw new \Exception("File not found at: {$filePath}");
        }

        $rows = $this->readDatasetRows($filePath);
        if (empty($rows)) {
            throw new \Exception("Dataset file is empty.");
        }

        $header = array_values($rows[0]);
        $dataRows = array_slice($rows, 1);

        $headerMap = $this->mapHeaders($header);
        $required = ['decomposition', 'pattern_recognition', 'abstraction', 'algorithmic_thinking', 'label_ct'];
        $missing = [];
        foreach ($required as $req) {
            if (!isset($headerMap[$req])) {
                $missing[] = $req;
            }
        }

        if (!empty($missing)) {
            throw new \Exception("Missing required column headers: " . implode(', ', $missing) . ". Detected headers: " . implode(', ', $header));
        }

        if ($truncate) {
            $this->datasetRepository->clear();
        }

        $imported = 0;
        $errors = 0;

        \DB::beginTransaction();
        try {
            foreach ($dataRows as $row) {
                if (count($row) <= max($headerMap)) {
                    $errors++;
                    continue;
                }

                $namaSiswa = isset($headerMap['nama_siswa']) ? trim((string) ($row[$headerMap['nama_siswa']] ?? '')) : null;
                $decomp    = floatval(trim((string) ($row[$headerMap['decomposition']] ?? 0)));
                $pattern   = floatval(trim((string) ($row[$headerMap['pattern_recognition']] ?? 0)));
                $abstract  = floatval(trim((string) ($row[$headerMap['abstraction']] ?? 0)));
                $algo      = floatval(trim((string) ($row[$headerMap['algorithmic_thinking']] ?? 0)));
                $label     = trim((string) ($row[$headerMap['label_ct']] ?? ''));

                if ($label === '') {
                    $errors++;
                    continue;
                }

                $this->datasetRepository->create([
                    'nama_siswa'          => $namaSiswa ?: null,
                    'decomposition'       => $decomp,
                    'pattern_recognition' => $pattern,
                    'abstraction'         => $abstract,
                    'algorithmic_thinking'=> $algo,
                    'label_ct'            => $label,
                    'source'              => 'import',
                ]);

                $imported++;
            }
            \DB::commit();
        } catch (\Exception $e) {
            \DB::rollBack();
            throw $e;
        }

        return [
            'imported'   => $imported,
            'duplicates' => 0,
            'errors'     => $errors,
        ];
    }

    protected function readDatasetRows(string $filePath): array
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        if (in_array($extension, ['xlsx', 'xls', 'ods'], true)) {
            $spreadsheet = IOFactory::load($filePath);
            $sheet = $spreadsheet->getActiveSheet();
            $rows = [];

            foreach ($sheet->getRowIterator() as $row) {
                $cells = [];
                foreach ($row->getCellIterator() as $cell) {
                    $cells[] = $cell->getValue();
                }
                $rows[] = $cells;
            }

            return $rows;
        }

        $handle = fopen($filePath, 'r');
        if (!$handle) {
            throw new \Exception('Unable to open file.');
        }

        $sample = fgets($handle, 8192);
        rewind($handle);
        $delimiter = $this->detectCsvDelimiter($sample);

        $rows = [];
        while (($row = fgetcsv($handle, 1000, $delimiter)) !== false) {
            $rows[] = $row;
        }

        fclose($handle);

        return $rows;
    }

    protected function detectCsvDelimiter(string $sample): string
    {
        $sample = str_replace("\r", '', $sample);
        $sample = str_replace("\n", '', $sample);

        $semicolonCount = substr_count($sample, ';');
        $commaCount = substr_count($sample, ',');

        return $semicolonCount > $commaCount ? ';' : ',';
    }

    protected function mapHeaders(array $header): array
    {
        $headerMap = [];

        foreach ($header as $index => $col) {
            $normalized = $this->normalizeHeader($col);

            if (in_array($normalized, ['namasisu', 'namasisiwa', 'nama', 'siswa', 'namaswa', 'student', 'studentname', 'namasiswa'], true)) {
                $headerMap['nama_siswa'] = $index;
            } elseif (in_array($normalized, ['decomposition', 'dekomposisi'], true)) {
                $headerMap['decomposition'] = $index;
            } elseif (in_array($normalized, ['patternrecognition', 'pengenalanpola'], true)) {
                $headerMap['pattern_recognition'] = $index;
            } elseif (in_array($normalized, ['abstraction', 'abstraksi'], true)) {
                $headerMap['abstraction'] = $index;
            } elseif (in_array($normalized, ['algorithmicthinking', 'algoritma'], true)) {
                $headerMap['algorithmic_thinking'] = $index;
            } elseif (in_array($normalized, ['labelct', 'label', 'target', 'kategorilabel', 'kategori'], true)) {
                $headerMap['label_ct'] = $index;
            }
        }

        return $headerMap;
    }

    protected function normalizeHeader(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $value = trim((string) $value);
        $value = str_replace(["\xEF\xBB\xBF", "\x00"], '', $value);
        $value = strtolower($value);
        $value = preg_replace('/[^a-z0-9]+/', '', $value);

        return $value ?? '';
    }

    /**
     * Export database datasets table back into a CSV file for python ML module to read.
     *
     * @param string $destPath Destination absolute path
     */
    public function exportToCsv(string $destPath): void
    {
        $dir = dirname($destPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $all = $this->datasetRepository->all();

        $handle = fopen($destPath, 'w');
        // Put headers matching Python expectation
        fputcsv($handle, ['Decomposition', 'Pattern_Recognition', 'Abstraction', 'Algorithmic_Thinking', 'Label_CT']);

        foreach ($all as $row) {
            fputcsv($handle, [
                $row->decomposition,
                $row->pattern_recognition,
                $row->abstraction,
                $row->algorithmic_thinking,
                $row->label_ct
            ]);
        }

        fclose($handle);
    }
}
