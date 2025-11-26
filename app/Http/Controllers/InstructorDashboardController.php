<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class InstructorDashboardController extends Controller
{
    public function index()
    {
        $instructorId = Auth::id();

        // Fetch subjects taught by this instructor
        $subjects = Subject::where('instructor_id', $instructorId)
            ->where('archived', false)
            ->get();
        $subjectsCount = $subjects->count();

        // Fetch students enrolled in the instructor's subjects
        $studentsCount = Student::whereHas('subjects', function($q) use ($instructorId) {
            $q->where('instructor_id', $instructorId);
        })->count();

        // Fetch recent grades given by this instructor
        $recentGrades = Grade::whereIn('subject_id', $subjects->pluck('id'))
            ->with(['student', 'subject'])
            ->latest()
            ->take(5)
            ->get();
        $recentGradesCount = $recentGrades->count();

        return view('instructor.dashboard', compact(
            'subjectsCount',
            'studentsCount',
            'recentGradesCount',
            'recentGrades'
        ));
    }
} 