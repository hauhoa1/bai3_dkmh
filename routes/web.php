<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;



Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::resource('enrollments', EnrollmentController::class);

Route::resource('courses', CourseController::class);
Route::post('/courses/store', [CourseController::class, 'storeCourse'])->name('courses.store');
Route::post('/students/store', [CourseController::class, 'storeStudent'])->name('students.store');
Route::post('/enrollments/store', [CourseController::class, 'storeEnrollment'])->name('enrollments.store');