<?php

namespace App\Services;

use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class StudentService
{
    protected StudentRepositoryInterface $studentRepository;

    public function __construct(StudentRepositoryInterface $studentRepository)
    {
        $this->studentRepository = $studentRepository;
    }

    public function getAllStudents(): Collection
    {
        return $this->studentRepository->all();
    }

    public function paginateStudents(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        return $this->studentRepository->paginate($perPage, $filters);
    }

    public function getFilteredStudents(array $filters = [], ?array $ids = null): Collection
    {
        return $this->studentRepository->getFiltered($filters, $ids);
    }

    public function getClasses(): array
    {
        return $this->studentRepository->getDistinctClasses();
    }

    public function getMajors(): array
    {
        return $this->studentRepository->getDistinctMajors();
    }

    public function bulkDeleteStudents(array $ids): int
    {
        return $this->studentRepository->bulkDelete($ids);
    }

    public function findStudent(int $id): ?Student
    {
        return $this->studentRepository->find($id);
    }

    public function createStudent(array $data): Student
    {
        return $this->studentRepository->create($data);
    }

    public function updateStudent(int $id, array $data): bool
    {
        return $this->studentRepository->update($id, $data);
    }

    public function deleteStudent(int $id): bool
    {
        return $this->studentRepository->delete($id);
    }

    public function countStudents(): int
    {
        return $this->studentRepository->count();
    }

    public function findByNis(string $nis): ?Student
    {
        return $this->studentRepository->findByNis($nis);
    }
}
