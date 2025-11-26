<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'description', 'archived', 'instructor_id', 'strand_id', 'quarter'];

    protected $casts = [
        'archived' => 'boolean',
    ];

    public function instructor()
    {
        return $this->belongsTo(\App\Models\User::class, 'instructor_id');
    }

    public function course()
    {
        return $this->belongsTo(\App\Models\Course::class, 'course_id');
    }

    public function strand()
    {
        return $this->belongsTo(\App\Models\Strand::class, 'strand_id');
    }

    public function students()
    {
        return $this->belongsToMany(\App\Models\Student::class, 'student_subject')
            ->withPivot('status')
            ->withTimestamps();
    }

    //
}
