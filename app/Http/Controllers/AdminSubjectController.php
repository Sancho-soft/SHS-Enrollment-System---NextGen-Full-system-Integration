<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class AdminSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subjects = Subject::where('archived', false)->get();
        $archivedSubjects = Subject::where('archived', true)->get();
        return view('admin.manage-subjects', compact('subjects', 'archivedSubjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $instructors = \App\Models\User::where('is_instructor', true)->get();
        $strands = \App\Models\Strand::where('archived', false)->get();
        return view('admin.subjects.create', compact('instructors', 'strands'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'instructor_id' => 'required|exists:users,id',
            'strand_id' => 'required|exists:strands,id',
            'quarter' => 'required|string',
        ]);
        Subject::create($validated);
        return redirect()->route('admin.manage-subjects')->with('success', 'Subject added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $instructors = \App\Models\User::where('is_instructor', true)->get();
        $strands = \App\Models\Strand::where('archived', false)->get();
        return view('admin.subjects.edit', compact('subject', 'instructors', 'strands'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'strand_id' => 'required|exists:strands,id',
            'instructor_id' => 'required|exists:users,id',
            'quarter' => 'required|string',
        ]);
        $subject->update($validated);
        return redirect()->route('admin.manage-subjects')->with('success', 'Subject updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->archived = true;
        $subject->save();
        return redirect()->route('admin.manage-subjects')->with('success', 'Subject archived successfully.');
    }

    public function archive(Subject $subject)
    {
        $subject->archived = true;
        $subject->save();
        \Log::info('Archived subject: ' . $subject->id);
        return redirect()->route('admin.manage-subjects')->with('success', 'Subject archived successfully.');
    }

    public function restore($id)
    {
        $subject = Subject::findOrFail($id);
        $subject->archived = false;
        $subject->save();
        return redirect()->route('admin.manage-subjects')->with('success', 'Subject restored successfully.');
    }

    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);
        \App\Models\Subject::whereIn('id', $ids)->update(['archived' => false]);
        return response()->json(['success' => true]);
    }
}
