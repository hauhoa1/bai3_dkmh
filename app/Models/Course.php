<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'name',
        'credits'
    ];

    // 1 môn có nhiều đăng ký
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // 1 môn có nhiều sinh viên
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }
}
