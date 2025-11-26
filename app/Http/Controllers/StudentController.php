<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function restore($id)
    {
        $student = \App\Models\Student::findOrFail($id);
        $student->archived = false;
        $student->save();
        return redirect()->back()->with('success', 'Student restored successfully.');
    }

    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);
        \App\Models\Student::whereIn('id', $ids)->update(['archived' => false]);
        return response()->json(['success' => true]);
    }
} 