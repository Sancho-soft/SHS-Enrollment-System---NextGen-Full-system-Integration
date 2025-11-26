<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'phone',
        'birthdate',
        'address',
        'strand_id',
    ];

    protected $table = 'students';

    /**
     * Get the user associated with the student.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function enrollments()
    {
        return $this->hasMany(\App\Models\Enrollment::class, 'student_id');
    }

    public function strand()
    {
        return $this->belongsTo(\App\Models\Strand::class, 'strand_id');
    }

    public function subjects()
    {
        return $this->belongsToMany(\App\Models\Subject::class, 'student_subject')
            ->withPivot('status')
            ->withTimestamps();
    }
}
