<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        $tracks = \App\Models\Track::where('archived', false)->get();
        $strands = \App\Models\Strand::where('archived', false)->get();
        return view('auth.register', compact('tracks', 'strands'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', function ($attribute, $value, $fail) {
                if (str_word_count($value) < 2) {
                    $fail('The '.$attribute.' must contain at least first name and last name.');
                }
            }],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'user_type' => ['required', 'array'],
            'user_type.*' => ['in:student,instructor'],
        ];
        if (in_array('student', $request->user_type ?? [])) {
            $rules['track_id'] = ['required', 'exists:tracks,id'];
            $rules['strand_id'] = ['required', 'exists:strands,id'];
        }
        $request->validate($rules);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_student' => in_array('student', $request->user_type) ? 1 : 0,
            'is_instructor' => in_array('instructor', $request->user_type) ? 1 : 0,
            'is_approved' => false, // Set as pending approval
        ]);

        if (in_array('student', $request->user_type)) {
            // Parse full name into first, middle, last names
            $nameParts = explode(' ', $request->name);
            if (count($nameParts) == 1) {
                $firstName = $nameParts[0];
                $lastName = '';
                $middleName = null;
            } else {
                $firstName = $nameParts[0];
                $lastName = $nameParts[count($nameParts) - 1];
                $middleName = count($nameParts) > 2 ? implode(' ', array_slice($nameParts, 1, -1)) : null;
            }

            \App\Models\Student::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'middle_name' => $middleName,
                'email' => $request->email,
                'track_id' => $request->track_id,
                'strand_id' => $request->strand_id,
                // Add other student-specific fields if needed
            ]);
        }

        event(new Registered($user));

        // Don't automatically log in the user
        // Auth::login($user);

        // Redirect to pending approval page
        return redirect()->route('registration.pending')->with('email', $request->email);
    }
}
