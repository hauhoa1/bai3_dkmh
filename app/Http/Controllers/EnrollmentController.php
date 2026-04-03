<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Course;
class EnrollmentController extends Controller
{
    // Hiển thị danh sách
    public function index()
{
    $enrollments = Enrollment::with('student', 'course')->get();
    // 👉 THÊM DÒNG NÀY
    $students = Student::with('enrollments.course')->get();
    return view('enrollments.index', compact('enrollments', 'students'));
}
    // Form đăng ký
  public function create()
{
    $students = Student::all();
    $courses = Course::all();
    return view('enrollments.create', compact('students', 'courses'));
}
    // Lưu đăng ký
   public function store(Request $request)
{
    // 1. Kiểm tra xem người dùng có chọn đủ 2 ô không
    $request->validate([
        'student_id' => 'required',
        'course_id' => 'required',
    ], [
        'student_id.required' => 'Vui lòng chọn sinh viên',
        'course_id.required' => 'Vui lòng chọn môn học',
    ]);
    $student_id = $request->student_id;
    $course_id = $request->course_id;
    // 2. Kiểm tra trùng lặp bằng CODE (để báo lỗi nhẹ nhàng)
    $exists = Enrollment::where('student_id', $student_id)
        ->where('course_id', $course_id)
        ->exists();
    if ($exists) {
        return back()->with('error', 'Sinh viên này đã đăng ký môn học này rồi!');
    }
    // 3. Kiểm tra tổng tín chỉ (Giữ nguyên logic của bạn)
    $totalCredits = Enrollment::where('student_id', $student_id)
        ->join('courses', 'enrollments.course_id', '=', 'courses.id')
        ->sum('courses.credits');
    $course = Course::find($course_id);
    if ($totalCredits + $course->credits > 18) {
        return back()->with('error', 'Không thể đăng ký! Tổng số tín chỉ sẽ vượt quá 18.');
    }
    // 4. Lưu dữ liệu (Dùng try-catch để tránh hiện bảng lỗi SQL)
    try {
        Enrollment::create([
            'student_id' => $student_id,
            'course_id' => $course_id
        ]);
        return redirect()->route('enrollments.index')->with('success', 'Đăng ký thành công!');
    } catch (\Illuminate\Database\QueryException $e) {
        // Nếu database báo lỗi trùng (do Unique key bạn vừa tạo)
        return back()->with('error', 'Dữ liệu đã tồn tại trong hệ thống!');
    }
}
    // Xóa
    public function destroy($id)
    {
        Enrollment::destroy($id);
        return back()->with('success', 'Đã xóa!');
    }
}
