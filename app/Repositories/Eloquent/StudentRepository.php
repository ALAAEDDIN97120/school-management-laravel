<?php

namespace App\Repositories\Eloquent;

use App\Models\Student;
use App\Repositories\Contracts\StudentRepositoryInterface;
use Illuminate\Support\Collection;

class StudentRepository implements StudentRepositoryInterface
{
	public function getAll(): Collection
	{
		return Student::all();
	}

	public function findById(int $id): Student
	{
		return Student::findOrFail($id);
	}

	public function create(array $data): Student
	{
		return Student::create($data);
	}

	public function update(int $id, array $data): Student
	{
		$student = Student::findOrFail($id);
		$student->update($data);

		return $student;
	}

	public function delete(int $id): void
	{
		Student::findOrFail($id)->delete();
	}
}
