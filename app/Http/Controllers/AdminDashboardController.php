<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Enrollment;
use App\Models\Student;
use App\Repositories\TracksRepository;

class AdminDashboardController extends Controller
{
    protected $tracksRepository;

    public function __construct(TracksRepository $tracksRepository)
    {
        $this->tracksRepository = $tracksRepository;
    }

    public function index()
    {
        $totalUsers = User::count();
        $totalTracks = \App\Models\Track::where('archived', false)->count();
        $totalStrands = \App\Models\Strand::where('archived', false)->count();
        $totalSubjects = \App\Models\Subject::where('archived', false)->count();
        $pendingRequirements = \App\Models\Requirement::where('archived', false)->count();
        $totalEnrollments = Enrollment::count();
        $pendingEnrollments = Enrollment::where('status', 'pending')->count();
        $approvedEnrollments = Enrollment::where('status', 'approved')->count();
        $rejectedEnrollments = Enrollment::where('status', 'rejected')->count();
        $pendingUsers = User::where('is_approved', false)->where('is_admin', false)->count();

        // Students per strand (update this if you want real-time counts as well)
        $studentsPerStrand = \App\Models\Strand::where('archived', false)
            ->withCount(['students'])
            ->get()
            ->map(function($strand) {
                return [
                    'strand' => $strand->name,
                    'track' => $strand->track,
                    'students' => $strand->students_count . '/50',
                ];
            })->toArray();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalTracks',
            'totalStrands',
            'totalSubjects',
            'pendingRequirements',
            'studentsPerStrand',
            'totalEnrollments',
            'pendingEnrollments',
            'approvedEnrollments',
            'rejectedEnrollments',
            'pendingUsers'
        ));
    }

    public function manageUsers()
    {
        // Get all students (Student model)
        $students = Student::all();

        // Get all users who are instructors but not students or admins
        $teachers = User::where('is_instructor', true)
            ->where('is_student', false)
            ->where('is_admin', false)
            ->get();

        return view('admin.manage-users', compact('students', 'teachers'));
    }

    public function manageTracks()
    {
        $tracks = $this->tracksRepository->getActive();
        $archivedTracks = $this->tracksRepository->getArchived();
        return view('admin.manage-tracks', compact('tracks', 'archivedTracks'));
    }

    public function archivedTracks()
    {
        $archivedTracks = $this->tracksRepository->getArchived();

        // Pass original indexes along with tracks
        $tracksWithIndexes = [];
        foreach ($archivedTracks as $index => $track) {
            $tracksWithIndexes[] = ['id' => $track->id, 'track' => $track];
        }
        return view('admin.archived-tracks', ['tracks' => $tracksWithIndexes]);
    }

    public function manageStrands()
    {
        $strands = \App\Models\Strand::with('track')->where('archived', false)->get();
        $archivedStrands = \App\Models\Strand::with('track')->where('archived', true)->get();
        return view('admin.manage-strands', compact('strands', 'archivedStrands'));
    }

    public function manageArchives()
    {
        $archivedTracks = \App\Models\Track::where('archived', true)->get();
        $archivedStrands = \App\Models\Strand::with('track')->where('archived', true)->get();
        $archivedSubjects = \App\Models\Subject::where('archived', true)->get();
        $archivedStudents = \App\Models\Student::with(['track', 'strand'])->where('archived', true)->get();
        return view('admin.manage-archives', compact('archivedTracks', 'archivedStrands', 'archivedSubjects', 'archivedStudents'));
    }

    public function approveGrades()
    {
        $pendingGrades = \App\Models\Grade::where('status', 'pending')->with(['student', 'subject'])->get();
        return view('admin.approve-grades', compact('pendingGrades'));
    }

    public function approveGrade($gradeId)
    {
        $grade = \App\Models\Grade::findOrFail($gradeId);
        $grade->status = 'approved';
        $grade->save();
        return redirect()->back()->with('success', 'Grade approved successfully.');
    }
}
