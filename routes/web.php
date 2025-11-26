<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Middleware\AdminMiddleware;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentDashboardController;

Route::view('/', 'welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');

    Route::get('/student/subjects', [\App\Http\Controllers\StudentSubjectController::class, 'index'])->name('student.subjects');

    Route::get('/student/grades', [\App\Http\Controllers\StudentGradeController::class, 'index'])->name('student.grades');

    Route::resource('enrollments', EnrollmentController::class);
    Route::post('/enrollments/{enrollment}/approve', [App\Http\Controllers\EnrollmentController::class, 'approve'])->name('enrollments.approve');
    Route::post('/enrollments/{enrollment}/reject', [App\Http\Controllers\EnrollmentController::class, 'reject'])->name('enrollments.reject');

    Route::post('/notifications/{id}/read', function($id) {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back();
    })->name('notifications.read');

    Route::get('/instructor/dashboard', [App\Http\Controllers\InstructorDashboardController::class, 'index'])->name('instructor.dashboard');

    Route::resource('instructor/students', App\Http\Controllers\InstructorStudentController::class, ['as' => 'instructor']);
    Route::resource('instructor/subjects', App\Http\Controllers\InstructorSubjectController::class, ['as' => 'instructor']);
    Route::resource('instructor/grades', App\Http\Controllers\InstructorGradeController::class, ['as' => 'instructor']);
    Route::get('instructor/students/{student}', [App\Http\Controllers\InstructorStudentController::class, 'show'])->name('instructor.students.show');
    Route::get('instructor/grades-export', [App\Http\Controllers\InstructorGradeController::class, 'export'])->name('instructor.grades.export');

    // Student Profile
    Route::middleware(['auth'])->group(function () {
        Route::get('/student/profile', function() {
            return view('student.profile.edit');
        })->name('student.profile.edit');
        Route::post('/student/profile/avatar', [\App\Http\Controllers\StudentProfileController::class, 'updateAvatar'])->name('student.profile.avatar');
    });

    // Instructor Profile
    Route::middleware(['auth'])->group(function () {
        Route::get('/instructor/profile', function() {
            if (!auth()->user() || !auth()->user()->is_instructor) {
                abort(403);
            }
            return view('instructor.profile.edit');
        })->name('instructor.profile.edit');
        Route::post('/instructor/profile/avatar', function() {
            if (!auth()->user() || !auth()->user()->is_instructor) {
                abort(403);
            }
            return app(\App\Http\Controllers\InstructorProfileController::class)->updateAvatar(request());
        })->name('instructor.profile.avatar');
    });

    Route::get('/student/enroll-subjects', [\App\Http\Controllers\StudentSubjectController::class, 'enrollSubjectsPage'])->name('student.enroll.subjects');
    Route::post('/student/enroll-subjects', [\App\Http\Controllers\StudentSubjectController::class, 'enrollSubjects']);
});

Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/manage-users', [AdminDashboardController::class, 'manageUsers'])->name('manage-users');
    Route::get('/manage-tracks', [AdminDashboardController::class, 'manageTracks'])->name('manage-tracks');
    Route::get('/manage-strands', [AdminDashboardController::class, 'manageStrands'])->name('manage-strands');
    
    // User Approval Routes
    Route::get('/users/pending', [\App\Http\Controllers\AdminUserApprovalController::class, 'pendingUsers'])->name('users.pending');
    Route::post('/users/{user}/approve', [\App\Http\Controllers\AdminUserApprovalController::class, 'approveUser'])->name('users.approve');
    Route::post('/users/{user}/reject', [\App\Http\Controllers\AdminUserApprovalController::class, 'rejectUser'])->name('users.reject');
    Route::get('/users/{user}/view', [\App\Http\Controllers\AdminUserApprovalController::class, 'viewUser'])->name('users.view');
    
    Route::post('/tracks/{track}/archive', [App\Http\Controllers\TracksController::class, 'archive'])->name('tracks.archive');
    Route::post('/tracks/{track}/restore', [App\Http\Controllers\TracksController::class, 'restore'])->name('tracks.restore');
    
    Route::resource('tracks', \App\Http\Controllers\TracksController::class)->except(['show']);
    Route::resource('strands', \App\Http\Controllers\StrandsController::class);
    Route::post('strands/{strand}/archive', [\App\Http\Controllers\StrandsController::class, 'archive'])->name('strands.archive');
    Route::post('strands/{strand}/restore', [\App\Http\Controllers\StrandsController::class, 'restore'])->name('strands.restore');

    Route::get('manage-requirements', [\App\Http\Controllers\AdminRequirementController::class, 'index'])->name('manage-requirements');
    Route::resource('requirements', \App\Http\Controllers\AdminRequirementController::class)->except(['index', 'show', 'destroy']);
    Route::post('requirements/{requirement}/archive', [\App\Http\Controllers\AdminRequirementController::class, 'archive'])->name('requirements.archive');
    Route::post('requirements/{id}/restore', [\App\Http\Controllers\AdminRequirementController::class, 'restore'])->name('requirements.restore');

    Route::get('manage-subjects', [\App\Http\Controllers\AdminSubjectController::class, 'index'])->name('manage-subjects');
    Route::resource('subjects', \App\Http\Controllers\AdminSubjectController::class)->except(['index', 'show', 'destroy']);
    Route::post('subjects/{subject}/archive', [\App\Http\Controllers\AdminSubjectController::class, 'archive'])->name('subjects.archive');
    Route::post('subjects/{id}/restore', [\App\Http\Controllers\AdminSubjectController::class, 'restore'])->name('subjects.restore');

    Route::post('students/{student}/restore', [\App\Http\Controllers\StudentController::class, 'restore'])->name('students.restore');

    Route::post('archives/bulk-restore/track', [\App\Http\Controllers\TracksController::class, 'bulkRestore'])->name('archives.bulk-restore.track');
    Route::post('archives/bulk-restore/strand', [\App\Http\Controllers\StrandsController::class, 'bulkRestore'])->name('archives.bulk-restore.strand');
    Route::post('archives/bulk-restore/subject', [\App\Http\Controllers\AdminSubjectController::class, 'bulkRestore'])->name('archives.bulk-restore.subject');
    Route::post('archives/bulk-restore/student', [\App\Http\Controllers\StudentController::class, 'bulkRestore'])->name('archives.bulk-restore.student');

    Route::get('/approve-grades', [AdminDashboardController::class, 'approveGrades'])->name('approve-grades');
    Route::post('/approve-grades/{grade}', [\App\Http\Controllers\AdminDashboardController::class, 'approveGrade'])->name('approve-grades.approve');
});

Route::get('/api/strands-by-track/{track}', function($trackId) {
    $strands = \App\Models\Strand::where('track_id', $trackId)->where('archived', false)->get(['id', 'name']);
    return response()->json($strands);
});
Route::get('/api/subjects-by-strand/{strand}', function($strandId) {
    $subjects = \App\Models\Subject::where('strand_id', $strandId)->where('archived', false)->get(['id', 'name']);
    return response()->json($subjects);
});

// Registration pending page (no auth required)
Route::get('/registration/pending', [\App\Http\Controllers\RegistrationPendingController::class, 'show'])->name('registration.pending');

// Temporary route to approve existing users (remove after testing)
Route::get('/approve-existing-users', function() {
    $count = \App\Models\User::where('is_approved', false)->update(['is_approved' => true]);
    return "Approved {$count} existing users.";
})->name('approve.existing.users');

require __DIR__.'/auth.php';
