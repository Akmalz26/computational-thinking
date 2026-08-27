<?php

namespace App\Repositories\Eloquent;

use App\Models\Dataset;
use App\Repositories\Contracts\DatasetRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class DatasetRepository implements DatasetRepositoryInterface
{
    public function all(): Collection
    {
        return Dataset::all();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Dataset::latest()->paginate($perPage);
    }

    public function create(array $data): Dataset
    {
        return Dataset::create($data);
    }

    public function count(): int
    {
        return Dataset::count();
    }

    public function clear(): void
    {
        Dataset::truncate();
    }

    public function getDistribution(): array
    {
        $results = Dataset::select('label_ct', DB::raw('count(*) as total'))
            ->groupBy('label_ct')
            ->pluck('total', 'label_ct')
            ->toArray();

        return array_merge([
            'Rendah' => 0,
            'Sedang' => 0,
            'Tinggi' => 0
        ], $results);
    }
}
