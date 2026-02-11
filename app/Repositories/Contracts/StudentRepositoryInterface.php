<?php

namespace App\Repositories\Contracts;

use App\Models\Student;
use Illuminate\Support\Collection;

interface StudentRepositoryInterface
{
	public function getAll(): Collection;
	public function findById(int $id): Student;
	public function create(array $data): Student;
	public function update(int $id, array $data): Student;
	public function delete(int $id): void;
}
