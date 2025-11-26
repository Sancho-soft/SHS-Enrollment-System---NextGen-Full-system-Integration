<?php

namespace App\Http\Controllers;

use App\Models\Requirement;
use Illuminate\Http\Request;

class AdminRequirementController extends Controller
{
    public function index()
    {
        $requirements = Requirement::where('archived', false)->get();
        $archivedRequirements = Requirement::where('archived', true)->get();
        return view('admin.manage-requirements', compact('requirements', 'archivedRequirements'));
    }

    public function create()
    {
        return view('admin.requirements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        Requirement::create($validated);
        return redirect()->route('admin.manage-requirements')->with('success', 'Requirement added successfully.');
    }

    public function edit(Requirement $requirement)
    {
        return view('admin.requirements.edit', compact('requirement'));
    }

    public function update(Request $request, Requirement $requirement)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $requirement->update($validated);
        return redirect()->route('admin.manage-requirements')->with('success', 'Requirement updated successfully.');
    }

    public function archive(Requirement $requirement)
    {
        $requirement->archived = true;
        $requirement->save();
        \Log::info('Archived requirement: ' . $requirement->id);
        return redirect()->route('admin.manage-requirements')->with('success', 'Requirement archived successfully.');
    }

    public function restore($id)
    {
        $requirement = Requirement::findOrFail($id);
        $requirement->archived = false;
        $requirement->save();
        return redirect()->route('admin.manage-requirements')->with('success', 'Requirement restored successfully.');
    }

    public function destroy(Requirement $requirement)
    {
        $requirement->archived = true;
        $requirement->save();
        return redirect()->route('admin.manage-requirements')->with('success', 'Requirement archived successfully.');
    }
} 