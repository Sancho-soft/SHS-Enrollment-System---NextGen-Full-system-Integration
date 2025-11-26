<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegistrationPendingController extends Controller
{
    public function show()
    {
        return view('auth.registration-pending');
    }
} 