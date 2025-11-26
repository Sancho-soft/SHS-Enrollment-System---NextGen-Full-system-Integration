<?php

namespace App\Policies;

use App\Models\Grade;
use App\Models\User;

class GradePolicy
{
    public function update(User $user, Grade $grade)
    {
        // Allow if the user is the instructor for the subject
        return $grade->subject && $grade->subject->instructor_id === $user->id;
    }
} 