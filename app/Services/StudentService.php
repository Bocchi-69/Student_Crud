<?php

namespace App\Services;

use App\Repositories\Interfaces\StudentRepositoryInterface;

class StudentService
{
    public function __construct(
        protected StudentRepositoryInterface $studentRepository
    ) {}

    public function getAllStudents(array $filters = [])
    {
        return $this->studentRepository->getAll($filters);
    }

    public function getStudent(int $id)
    {
        return $this->studentRepository->findById($id);
    }

    public function createStudent(array $data)
    {
        return $this->studentRepository->create($data);
    }

    public function updateStudent(int $id, array $data)
    {
        return $this->studentRepository->update($id, $data);
    }

    public function deleteStudent(int $id)
    {
        return $this->studentRepository->delete($id);
    }
}