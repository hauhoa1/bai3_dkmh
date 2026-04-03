<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $table = 'enrollments';

    protected $fillable = [
        'student_id',
        'course_id'
    ];

    // thuộc về sinh viên
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    // thuộc về môn học
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
