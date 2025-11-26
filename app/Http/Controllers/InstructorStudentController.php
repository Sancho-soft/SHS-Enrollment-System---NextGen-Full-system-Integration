<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class InstructorStudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('instructor.students.index', compact('students'));
    }

    public function edit(Student $student)
    {
        return view('instructor.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'birthdate' => 'nullable|date',
            'address' => 'nullable|string|max:255',
        ]);
        $student->update($validated);
        return redirect()->route('instructor.students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('instructor.students.index')->with('success', 'Student deleted successfully.');
    }

    public function show(Student $student)
    {
        $grades = $student->hasMany(\App\Models\Grade::class, 'student_id')->with('subject')->get();
        $enrollments = $student->hasMany(\App\Models\Enrollment::class, 'student_id')->with('course')->get();
        return view('instructor.students.show', compact('student', 'grades', 'enrollments'));
    }
} 