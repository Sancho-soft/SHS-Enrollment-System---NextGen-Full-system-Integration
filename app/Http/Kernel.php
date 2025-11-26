<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     *
     * These middleware may be assigned to groups or used individually.
     *
     * @var array<string, class-string|string>
     */
    protected $routeMiddleware = [
        // ... existing middleware ...
        'studentrole' => \App\Http\Middleware\StudentMiddleware::class,
        'instructorrole' => \App\Http\Middleware\InstructorMiddleware::class,
        'check.approval' => \App\Http\Middleware\CheckUserApproval::class,
    ];
} 