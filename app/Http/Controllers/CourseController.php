<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    // Trang chính hiển thị 3 form
  public function index()
{
    $students = Student::all();
    $courses = Course::all();
    $enrollments = Enrollment::with('student', 'course')->get();
    // Tạo mảng các môn đã đăng ký theo sinh viên
    $studentCourseMap = [];
    foreach ($enrollments as $e) {
        $studentCourseMap[$e->student_id][] = $e->course_id;
    }
    return view('courses.index', compact('students', 'courses', 'enrollments', 'studentCourseMap'));
}
    // Thêm môn học
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'credits' => 'required|integer|min:1',
        ]);
        Course::create([
            'name' => $request->name,
            'credits' => $request->credits,
        ]);
        return redirect()->back()->with('success', 'Thêm môn học thành công!');
    }
    // Thêm sinh viên
    public function storeStudent(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Student::create([
            'name' => $request->name,
        ]);
        return redirect()->back()->with('success', 'Thêm sinh viên thành công!');
    }
    // Đăng ký sinh viên vào môn học
 public function storeEnrollment(Request $request)
{
    $request->validate([
        'student_id' => 'required|exists:students,id',
        'course_id'  => 'required|exists:courses,id',
    ]);
    // Kiểm tra xem sinh viên đã đăng ký môn này chưa
    $exists = Enrollment::where('student_id', $request->student_id)
                        ->where('course_id', $request->course_id)
                        ->exists();
    if ($exists) {
        // Nếu đã tồn tại -> trả về lỗi
        return redirect()->back()->with('enroll_error', 'Sinh viên đã đăng ký môn này!');
    }
    // Nếu chưa tồn tại -> tạo mới
    Enrollment::create([
        'student_id' => $request->student_id,
        'course_id'  => $request->course_id,
    ]);
    return redirect()->back()->with('success', 'Đăng ký môn học thành công!');
}
}
