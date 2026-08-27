<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportDatasetRequest;
use App\Services\DatasetService;
use Illuminate\Http\Request;

class DatasetController extends Controller
{
    protected DatasetService $datasetService;

    public function __construct(DatasetService $datasetService)
    {
        $this->datasetService = $datasetService;
    }

    /**
     * Display dataset listing with import form.
     */
    public function index()
    {
        $datasets   = $this->datasetService->paginateDataset(20);
        $count      = $this->datasetService->countDataset();
        $distribution = $this->datasetService->getDistribution();

        return view('datasets.index', compact('datasets', 'count', 'distribution'));
    }

    /**
     * Import CSV/XLSX dataset.
     */
    public function import(ImportDatasetRequest $request)
    {
        $file = $request->file('file');
        $truncate = $request->boolean('truncate', true);

        try {
            // Temporarily store the uploaded file
            $tmpPath = $file->getPathname();

            $stats = $this->datasetService->importFromCsv($tmpPath, $truncate);

            return redirect()->route('admin.datasets.index')
                ->with('success', "Import berhasil! Diimpor: {$stats['imported']} baris, Duplikat: {$stats['duplicates']}, Error: {$stats['errors']}.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    /**
     * Delete all datasets.
     */
    public function clear()
    {
        $this->datasetService->paginateDataset(); // warm-up
        \App\Models\Dataset::truncate();
        return redirect()->route('admin.datasets.index')
            ->with('success', 'Semua data dataset berhasil dihapus.');
    }
}
