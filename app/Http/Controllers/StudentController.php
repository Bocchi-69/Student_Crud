<?php

namespace App\Http\Controllers;

use App\Services\StudentService;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function __construct(protected StudentService $studentService) {}

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'course', 'year_level']);
        return response()->json($this->studentService->getAllStudents($filters));
    }

    public function store(StoreStudentRequest $request)
    {
        $student = $this->studentService->createStudent($request->validated());
        return response()->json($student, 201);
    }

    public function show(int $id)
    {
        return response()->json($this->studentService->getStudent($id));
    }

    public function update(UpdateStudentRequest $request, int $id)
    {
        $student = $this->studentService->updateStudent($id, $request->validated());
        return response()->json($student);
    }

    public function destroy(int $id)
    {
        $this->studentService->deleteStudent($id);
        return response()->json(['message' => 'Student deleted successfully.']);
    }
}
