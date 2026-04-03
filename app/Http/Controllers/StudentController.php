<?php
use App\Models\Student;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        Student::create([
            'name' => $request->name
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Thêm sinh viên thành công');
    }
}
