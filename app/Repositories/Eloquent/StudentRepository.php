<?php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentRepository implements StudentRepositoryInterface
{
    public function all(): Collection
    {
        return Student::with(['latestClassification', 'latestScore'])->get();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Student::query()->with(['latestClassification', 'latestScore']);
        $this->applyFilters($query, $filters);

        return $query->latest('id')->paginate($perPage);
    }

    public function getFiltered(array $filters = [], ?array $ids = null): Collection
    {
        $query = Student::query()->with(['latestClassification', 'latestScore']);
        $this->applyFilters($query, $filters, $ids);

        return $query->orderBy('nama', 'asc')->get();
    }

    public function getDistinctClasses(): array
    {
        return Student::whereNotNull('kelas')
            ->where('kelas', '!=', '')
            ->distinct()
            ->orderBy('kelas', 'asc')
            ->pluck('kelas')
            ->toArray();
    }

    public function getDistinctMajors(): array
    {
        return Student::whereNotNull('jurusan')
            ->where('jurusan', '!=', '')
            ->distinct()
            ->orderBy('jurusan', 'asc')
            ->pluck('jurusan')
            ->toArray();
    }

    protected function applyFilters($query, array $filters = [], ?array $ids = null): void
    {
        if (!empty($ids)) {
            $query->whereIn('id', $ids);
            return;
        }

        if (!empty($filters['search'])) {
            $search = trim($filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('jurusan', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['kelas'])) {
            $query->where('kelas', $filters['kelas']);
        }

        if (!empty($filters['jurusan'])) {
            $query->where('jurusan', $filters['jurusan']);
        }

        if (!empty($filters['kategori'])) {
            $kategori = strtolower(trim($filters['kategori']));
            if ($kategori === 'belum' || $kategori === 'belum_dinilai') {
                $query->doesntHave('latestClassification');
            } else {
                $query->whereHas('latestClassification', function ($q) use ($kategori) {
                    $q->whereRaw('LOWER(kategori) = ?', [$kategori]);
                });
            }
        }
    }

    public function find(int $id): ?Student
    {
        return Student::with(['latestClassification', 'latestScore', 'classifications.ctScore', 'scores'])->find($id);
    }

    public function create(array $data): Student
    {
        return Student::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $student = Student::find($id);
        if (!$student) {
            return false;
        }
        return $student->update($data);
    }

    public function delete(int $id): bool
    {
        $student = Student::find($id);
        if (!$student) {
            return false;
        }
        return $student->delete();
    }

    public function bulkDelete(array $ids): int
    {
        return Student::whereIn('id', $ids)->delete();
    }

    public function count(): int
    {
        return Student::count();
    }

    public function findByNis(string $nis): ?Student
    {
        return Student::where('nis', $nis)->first();
    }
}
