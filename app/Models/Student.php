<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';

    protected $fillable = [
        'name'
    ];

    // 1 sinh viên có nhiều đăng ký
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    // 1 sinh viên học nhiều môn (quan hệ nhiều-nhiều)
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'enrollments');
    }
}
