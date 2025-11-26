<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorGradeController extends Controller
{
    public function index()
    {
        $subjects = Subject::where('instructor_id', Auth::id())
            ->where('archived', false)
            ->get();
        $grades = Grade::whereIn('subject_id', $subjects->pluck('id'))->with(['student', 'subject'])->get();
        return view('instructor.grades.index', compact('grades', 'subjects'));
    }

    public function create()
    {
        $subjects = Subject::where('instructor_id', Auth::id())
            ->where('archived', false)
            ->get();
        $students = Student::all();
        return view('instructor.grades.create', compact('subjects', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|numeric|min:0|max:100',
        ]);
        $validated['status'] = 'pending';
        Grade::updateOrCreate(
            [
                'student_id' => $validated['student_id'],
                'subject_id' => $validated['subject_id'],
            ],
            $validated
        );
        return redirect()->route('instructor.grades.index')->with('success', 'Grade saved successfully.');
    }

    public function edit(Grade $grade)
    {
        $this->authorize('update', $grade);
        $subjects = Subject::where('instructor_id', Auth::id())
            ->where('archived', false)
            ->get();
        $students = Student::all();
        return view('instructor.grades.edit', compact('grade', 'subjects', 'students'));
    }

    public function update(Request $request, Grade $grade)
    {
        $this->authorize('update', $grade);
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'grade' => 'required|numeric|min:0|max:100',
        ]);
        $validated['status'] = 'pending';
        $grade->update($validated);
        return redirect()->route('instructor.grades.index')->with('success', 'Grade update submitted for admin approval.');
    }

    public function destroy(Grade $grade)
    {
        $this->authorize('delete', $grade);
        $grade->delete();
        return redirect()->route('instructor.grades.index')->with('success', 'Grade deleted successfully.');
    }

    public function export()
    {
        $subjects = \App\Models\Subject::where('instructor_id', \Auth::id())
            ->where('archived', false)
            ->get();
        $grades = \App\Models\Grade::whereIn('subject_id', $subjects->pluck('id'))->with(['student', 'subject'])->get();

        $filename = 'grades_export_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($grades) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Student Name', 'Subject', 'Grade']);
            foreach ($grades as $grade) {
                fputcsv($handle, [
                    $grade->student->first_name . ' ' . $grade->student->last_name,
                    $grade->subject->name,
                    $grade->grade,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
} 