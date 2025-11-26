<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\AccountApproved;
use App\Notifications\AccountRejected;

class AdminUserApprovalController extends Controller
{
    public function pendingUsers()
    {
        $pendingUsers = User::where('is_approved', false)
            ->where('is_admin', false)
            ->with('student')
            ->get();

        return view('admin.pending-users', compact('pendingUsers'));
    }

    public function approveUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->is_approved = true;
        $user->save();

        // Send approval notification
        $user->notify(new AccountApproved());

        return redirect()->back()->with('success', 'User approved successfully. An email notification has been sent.');
    }

    public function rejectUser(Request $request, $userId)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500'
        ]);

        $user = User::findOrFail($userId);
        
        // Send rejection notification
        $user->notify(new AccountRejected($request->rejection_reason));

        // Delete the user and associated student record
        if ($user->student) {
            $user->student->delete();
        }
        $user->delete();

        return redirect()->back()->with('success', 'User rejected and deleted. A rejection email has been sent.');
    }

    public function viewUser($userId)
    {
        $user = User::with('student')->findOrFail($userId);
        return view('admin.view-user', compact('user'));
    }
} 