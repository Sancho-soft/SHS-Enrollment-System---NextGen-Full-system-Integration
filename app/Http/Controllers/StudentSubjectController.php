<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subject;

class StudentSubjectController extends Controller
{
    public function index(Request $request)
    {
        $student = auth()->user();
        $studentModel = $student->student ?? null;
        $subjects = collect();
        $groupedSubjects = collect();
        $search = $request->input('search', '');
        if ($studentModel) {
            $subjects = $studentModel->subjects()->whereIn('student_subject.status', ['pending', 'approved'])->get();
            if ($search) {
                $subjects = $subjects->filter(function ($subject) use ($search) {
                    return stripos($subject->name, $search) !== false || stripos(strip_tags($subject->description), $search) !== false;
                });
            }
            $groupedSubjects = $subjects->groupBy('quarter');
        }
        return view('student.subjects', [
            'groupedSubjects' => $groupedSubjects,
            'subjects' => $subjects,
            'search' => $search,
            'subjectsCount' => $subjects->count(),
        ]);
    }

    public function enrollSubjects(Request $request)
    {
        $student = auth()->user()->student;
        $selectedSubjects = array_filter($request->input('subjects', []));

        // Get already enrolled subject IDs
        $alreadyEnrolled = $student->subjects()->pluck('subjects.id')->toArray();

        // Attach only new selections as pending
        foreach ($selectedSubjects as $subjectId) {
            if (!in_array($subjectId, $alreadyEnrolled)) {
                $student->subjects()->attach($subjectId, ['status' => 'pending']);
            }
        }

        return redirect()->route('student.subjects')->with('success', 'Subject selections submitted!');
    }

    public function enrollSubjectsPage()
    {
        $student = auth()->user();
        $studentModel = $student->student ?? null;
        $strandSubjects = collect();
        if ($studentModel && isset($studentModel->strand_id)) {
            $enrolledSubjectIds = $studentModel->subjects()->pluck('subjects.id')->toArray();
            $strandSubjects = \App\Models\Subject::where('strand_id', $studentModel->strand_id)
                ->where('archived', false)
                ->whereNotIn('id', $enrolledSubjectIds)
                ->get();
        }
        return view('student.enroll-subjects', compact('strandSubjects'));
    }
} 