<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Track;
use App\Models\Strand;
use App\Models\Enrollment;
use App\Models\Requirement;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        // Fetch tracks with their strands
        $tracks = Track::with('strands')->get();

        // Fetch enrollments or requirements for the student
        $enrollments = Enrollment::where('student_id', $student->id)->get();

        // Fetch all non-archived requirements
        $requirements = Requirement::where('archived', false)->get();

        // Fetch grades for the student (with subject)
        $studentModel = $student->student ?? null;
        $grades = collect();
        $strandSubjects = collect();
        if ($studentModel) {
            $grades = \App\Models\Grade::where('student_id', $studentModel->id)
                ->where('status', 'approved')
                ->with('subject')
                ->get();
            if ($studentModel->strand_id) {
                $strandSubjects = \App\Models\Subject::where('strand_id', $studentModel->strand_id)
                    ->where('archived', false)
                    ->get();
            }
        }

        return view('student.dashboard', compact('tracks', 'enrollments', 'requirements', 'grades', 'strandSubjects'));
    }
}
