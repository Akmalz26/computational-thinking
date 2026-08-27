<?php

namespace App\Repositories\Eloquent;

use App\Models\Classification;
use App\Repositories\Contracts\ClassificationRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ClassificationRepository implements ClassificationRepositoryInterface
{
    public function all(): Collection
    {
        return Classification::with(['student', 'ctScore', 'teacher'])->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Classification::with(['student', 'ctScore', 'teacher'])->latest()->paginate($perPage);
    }

    public function find(int $id): ?Classification
    {
        return Classification::with(['student', 'ctScore', 'teacher', 'strategies'])->find($id);
    }

    public function create(array $data): Classification
    {
        return Classification::create($data);
    }

    public function count(): int
    {
        return Classification::count();
    }

    public function getDistribution(): array
    {
        $results = Classification::select('kategori', DB::raw('count(*) as total'))
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->toArray();

        return array_merge([
            'Rendah' => 0,
            'Sedang' => 0,
            'Tinggi' => 0
        ], $results);
    }

    public function getRecentClassifications(int $limit = 5): Collection
    {
        return Classification::with(['student', 'ctScore'])
            ->latest()
            ->limit($limit)
            ->get();
    }

    public function findLatestForStudent(int $studentId): ?Classification
    {
        return Classification::where('student_id', $studentId)
            ->with(['student', 'ctScore', 'strategies'])
            ->latest()
            ->first();
    }
}
