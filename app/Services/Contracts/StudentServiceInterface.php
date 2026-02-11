<?php

namespace App\Services\Contracts;

use Illuminate\Support\Collection;
use App\Models\Student;

interface StudentServiceInterface
{
	public function getAll(): Collection;
	public function getById(int $id): Student;
	public function create(array $data): Student;
	public function update(int $id, array $data): Student;
	public function delete(int $id): void;
}
