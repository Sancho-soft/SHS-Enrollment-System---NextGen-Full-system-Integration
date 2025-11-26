<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Grade;
use App\Models\Subject;
use App\Models\Enrollment;

class DatabaseConnectionTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function student_registration_and_role_fields_are_saved()
    {
        $student = User::factory()->create(['is_student' => 1, 'is_instructor' => 0]);
        $this->assertDatabaseHas('users', [
            'id' => $student->id,
            'is_student' => 1,
            'is_instructor' => 0,
        ]);
    }

    /** @test */
    public function instructor_registration_and_role_fields_are_saved()
    {
        $instructor = User::factory()->create(['is_student' => 0, 'is_instructor' => 1]);
        $this->assertDatabaseHas('users', [
            'id' => $instructor->id,
            'is_student' => 0,
            'is_instructor' => 1,
        ]);
    }

    /** @test */
    public function student_profile_picture_upload_and_avatar_field()
    {
        Storage::fake('public');
        $student = User::factory()->create(['is_student' => 1]);
        $this->actingAs($student);
        $file = UploadedFile::fake()->image('avatar.jpg');
        $response = $this->post('/student/profile/avatar', [
            'avatar' => $file,
        ]);
        $student->refresh();
        Storage::disk('public')->assertExists('avatars/students/' . $student->avatar);
        $this->assertNotNull($student->avatar);
    }

    /** @test */
    public function instructor_profile_picture_upload_and_avatar_field()
    {
        Storage::fake('public');
        $instructor = User::factory()->create(['is_instructor' => 1]);
        $this->actingAs($instructor);
        $file = UploadedFile::fake()->image('avatar.jpg');
        $response = $this->post('/instructor/profile/avatar', [
            'avatar' => $file,
        ]);
        $instructor->refresh();
        Storage::disk('public')->assertExists('avatars/instructors/' . $instructor->avatar);
        $this->assertNotNull($instructor->avatar);
    }

    /** @test */
    public function student_role_middleware_blocks_instructor()
    {
        $instructor = User::factory()->create(['is_instructor' => 1]);
        $this->actingAs($instructor);
        $response = $this->get('/student/profile');
        $response->assertStatus(403);
    }

    /** @test */
    public function instructor_role_middleware_blocks_student()
    {
        $student = User::factory()->create(['is_student' => 1]);
        $this->actingAs($student);
        $response = $this->get('/instructor/profile');
        $response->assertStatus(403);
    }

    /** @test */
    public function grades_subjects_enrollments_are_connected()
    {
        $student = User::factory()->create(['is_student' => 1]);
        $subject = Subject::factory()->create();
        $enrollment = Enrollment::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
        $grade = Grade::factory()->create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
        $this->assertDatabaseHas('grades', [
            'id' => $grade->id,
            'student_id' => $student->id,
            'subject_id' => $subject->id,
        ]);
    }
} 