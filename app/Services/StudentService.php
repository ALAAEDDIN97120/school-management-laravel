<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Collection;
use App\Repositories\Contracts\StudentRepositoryInterface;
use App\Services\Contracts\StudentServiceInterface;

class StudentService implements StudentServiceInterface
{
	public function __construct(
		private StudentRepositoryInterface $studentRepository
	) {}

	public function getAll(): Collection
	{
		return $this->studentRepository->getAll();
	}

	public function getById(int $id): Student
	{
		return $this->studentRepository->findById($id);
	}

	public function create(array $data): Student
	{
		return $this->studentRepository->create($data);
	}

	public function update(int $id, array $data): Student
	{
		return $this->studentRepository->update($id, $data);
	}

	public function delete(int $id): void
	{
		$this->studentRepository->delete($id);
	}
}
