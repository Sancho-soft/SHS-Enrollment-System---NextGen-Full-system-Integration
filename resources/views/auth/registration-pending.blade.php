@extends('layouts.guest')

@section('content')
<div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
    <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
        <div class="text-center">
            <div class="mb-4">
                <svg class="mx-auto h-12 w-12 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            
            <h2 class="text-2xl font-bold text-gray-900 mb-4">
                Registration Pending
            </h2>
            
            <p class="text-gray-600 mb-6">
                Thank you for registering! Your account is currently pending approval by an administrator.
            </p>
            
            @if(session('email'))
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-blue-800 text-sm">
                    <strong>Email:</strong> {{ session('email') }}
                </p>
                <p class="text-blue-800 text-sm mt-2">
                    We'll send you an email notification once your account is approved or rejected.
                </p>
            </div>
            @endif
            
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-gray-800 mb-2">What happens next?</h3>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• An administrator will review your registration</li>
                    <li>• You'll receive an email notification with the decision</li>
                    <li>• If approved, you can log in to your account</li>
                    <li>• If rejected, you may re-register with corrected information</li>
                </ul>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Back to Login
                </a>
                
                <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    Register Another Account
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 