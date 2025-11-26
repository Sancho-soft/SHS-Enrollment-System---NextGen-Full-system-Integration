<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentProfileController extends Controller
{
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|max:2048',
        ]);

        $user = Auth::user();
        $path = $request->file('avatar')->store('avatars/students', 'public');
        $user->avatar = basename($path);
        $user->save();

        return back()->with('success', 'Profile picture updated!');
    }
} 