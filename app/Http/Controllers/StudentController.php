<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Services\Contracts\StudentServiceInterface;



class StudentController extends Controller
{
    private StudentServiceInterface $studentService;

    public function __construct(StudentServiceInterface $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index()
    {
        $students = $this->studentService->getAll();
        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request)
    {
        $student = $this->studentService->create($request->validated());
        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $student = $this->studentService->getById($id);
        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, $id)
    {
        $student = $this->studentService->update($id, $request->validated());
        return new StudentResource($student);
    }

    public function destroy($id)
    {
        $this->studentService->delete($id);
        return response()->noContent();
    }
}
