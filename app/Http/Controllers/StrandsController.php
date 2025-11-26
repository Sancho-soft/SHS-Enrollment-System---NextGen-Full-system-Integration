<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Strand;

class StrandsController extends Controller
{
    public function index()
    {
        $strands = Strand::where('archived', false)->get();
        return view('strands.index', compact('strands'));
    }

    public function create()
    {
        $tracks = \App\Models\Track::where('archived', false)->get();
        return view('strands.create', compact('tracks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'track_id' => 'required|exists:tracks,id',
        ]);

        Strand::create([
            'name' => $validated['name'],
            'track_id' => $validated['track_id'],
        ]);

        return redirect()->route('admin.manage-strands')->with('success', 'Strand created successfully.');
    }

    public function edit($id)
    {
        $strand = Strand::findOrFail($id);
        $tracks = \App\Models\Track::where('archived', false)->get();
        return view('strands.edit', compact('strand', 'tracks'));
    }

    public function update(Request $request, $id)
    {
        $strand = Strand::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'track_id' => 'required|exists:tracks,id',
        ]);

        $strand->update([
            'name' => $validated['name'],
            'track_id' => $validated['track_id'],
        ]);

        return redirect()->route('admin.manage-strands')->with('success', 'Strand updated successfully.');
    }

    public function archive($id)
    {
        $strand = Strand::findOrFail($id);
        $strand->archived = true;
        $strand->save();
        return redirect()->route('admin.manage-strands')->with('success', 'Strand archived successfully.');
    }

    public function restore($id)
    {
        $strand = Strand::findOrFail($id);
        $strand->archived = false;
        $strand->save();
        return redirect()->route('admin.manage-strands')->with('success', 'Strand restored successfully.');
    }

    public function destroy($id)
    {
        $strand = Strand::findOrFail($id);
        $strand->archived = true;
        $strand->save();
        return redirect()->route('admin.manage-strands')->with('success', 'Strand archived successfully.');
    }

    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);
        \App\Models\Strand::whereIn('id', $ids)->update(['archived' => false]);
        return response()->json(['success' => true]);
    }
}
