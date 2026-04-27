<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Retrieve all students
    public function index() {
        return Student::all();
    }

    // Create a new student
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:students',
            'course' => 'required',
        ]);

        return Student::create($request->all());
    }

    // Retrieve a specific student
    public function show(Student $student) {
        return $student;
    }

    // Update student details
    public function update(Request $request, Student $student) {
        $student->update($request->all());
        return $student;
    }

    // Delete a student
    public function destroy(Student $student) {
        $student->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
