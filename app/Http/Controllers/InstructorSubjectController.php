<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorSubjectController extends Controller
{
    public function index()
    {
        $subjects = Subject::where('instructor_id', Auth::id())
            ->where('archived', false)
            ->get();
        return view('instructor.subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('instructor.subjects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $validated['instructor_id'] = Auth::id();
        Subject::create($validated);
        return redirect()->route('instructor.subjects.index')->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        $this->authorize('update', $subject);
        return view('instructor.subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $this->authorize('update', $subject);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $subject->update($validated);
        return redirect()->route('instructor.subjects.index')->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject)
    {
        $this->authorize('delete', $subject);
        $subject->delete();
        return redirect()->route('instructor.subjects.index')->with('success', 'Subject deleted successfully.');
    }
} 