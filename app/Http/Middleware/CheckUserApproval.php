<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserApproval
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->is_admin) {
            if (!Auth::user()->is_approved) {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Your account is pending approval. You will receive an email notification once it is approved or rejected.');
            }
        }

        return $next($request);
    }
} 