<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class StudentGradeController extends Controller
{
    public function index()
    {
        $student = Auth::user();
        $studentModel = $student->student ?? null;
        $grades = collect();
        if ($studentModel) {
            $grades = \App\Models\Grade::where('student_id', $studentModel->id)
                ->where('status', 'approved')
                ->with('subject')
                ->get();
        }
        return view('student.grades', compact('grades'));
    }
} 