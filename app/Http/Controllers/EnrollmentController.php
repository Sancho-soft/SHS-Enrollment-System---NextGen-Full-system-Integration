<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['student', 'course'])->get();
        return view('enrollments.Enroll', compact('enrollments'));
    }

    public function create()
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.create', compact('students', 'courses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'status' => 'required|in:pending,approved,rejected',
            'birth_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'report_card' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        if ($request->hasFile('birth_certificate')) {
            $validated['birth_certificate'] = $request->file('birth_certificate')->store('documents/birth_certificates', 'public');
        }
        if ($request->hasFile('report_card')) {
            $validated['report_card'] = $request->file('report_card')->store('documents/report_cards', 'public');
        }

        Enrollment::create($validated);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment created successfully.');
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['student', 'course']);
        return view('enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::all();
        $courses = Course::all();
        return view('enrollments.edit', compact('enrollment', 'students', 'courses'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $enrollment->update($validated);

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()->route('enrollments.index')->with('success', 'Enrollment deleted successfully.');
    }

    public function approve(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'approved']);
        // Notify the student
        $studentUser = $enrollment->student->user ?? null;
        if ($studentUser) {
            $studentUser->notify(new \App\Notifications\EnrollmentStatusChanged('approved', $enrollment->id));
        }
        return redirect()->route('enrollments.index')->with('success', 'Enrollment approved successfully.');
    }

    public function reject(Enrollment $enrollment)
    {
        $enrollment->update(['status' => 'rejected']);
        // Notify the student
        $studentUser = $enrollment->student->user ?? null;
        if ($studentUser) {
            $studentUser->notify(new \App\Notifications\EnrollmentStatusChanged('rejected', $enrollment->id));
        }
        return redirect()->route('enrollments.index')->with('success', 'Enrollment rejected successfully.');
    }
}
