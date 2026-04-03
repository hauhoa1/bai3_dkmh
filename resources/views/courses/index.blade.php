@extends('layouts.app')
@section('content')
<div class="container">
    {{-- Nút quay về Trang Chủ --}}
    <a href="{{ url('/') }}" class="btn btn-primary mb-3">Trang Chủ</a>
    {{-- Thông báo thành công --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    {{-- Thêm môn học --}}
    <h3>Thêm môn học</h3>
    @if ($errors->has('name') || $errors->has('credits'))
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->get('name') as $err)
                    <li>{{ $err }}</li>
                @endforeach
                @foreach ($errors->get('credits') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('courses.store') }}" class="mb-4">
        @csrf
        <input type="text" name="name" placeholder="Tên môn học" class="form-control mb-2" required>
        <input type="number" name="credits" placeholder="Số tín chỉ" class="form-control mb-2" min="1" required>
        <button class="btn btn-success">Thêm môn học</button>
    </form>
    <hr>
    {{-- Thêm sinh viên --}}
    <h3>Thêm sinh viên</h3>
    @if ($errors->has('name'))
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->get('name') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('students.store') }}" class="mb-4">
        @csrf
        <input type="text" name="name" placeholder="Tên sinh viên" class="form-control mb-2" required>
        <button class="btn btn-success">Thêm sinh viên</button>
    </form>
    <hr>
    {{-- Đăng ký môn học --}}
    <h3>Đăng ký sinh viên vào môn học</h3>
    @if(session('enroll_error'))
        <div class="alert alert-danger">{{ session('enroll_error') }}</div>
    @endif
    <form method="POST" action="{{ route('enrollments.store') }}">
        @csrf
        <label>Sinh viên</label>
        <select name="student_id" class="form-control mb-2" required>
            <option value="">-- Chọn sinh viên --</option>
            @foreach($students as $s)
                <option value="{{ $s->id }}">{{ $s->name }}</option>
            @endforeach
        </select>
        <label>Môn học</label>
        <select name="course_id" class="form-control mb-2" required>
            <option value="">-- Chọn môn học --</option>
            @foreach($courses as $c)
    @php
        $disabled = false;
        if(old('student_id') && isset($studentCourseMap[old('student_id')])) {
            $disabled = in_array($c->id, $studentCourseMap[old('student_id')]);
        }
    @endphp
    <option value="{{ $c->id }}" {{ $disabled ? 'disabled' : '' }}>
        {{ $c->name }} ({{ $c->credits }} tín chỉ)
        @if($disabled) - Đã đăng ký @endif
    </option>
@endforeach
        </select>
        <button class="btn btn-success">Đăng ký</button>
    </form>
    <hr>
    {{-- Danh sách Môn học --}}
    <h3>Danh sách môn học</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên môn học</th>
                <th>Tín chỉ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($courses as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->credits }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- Danh sách Sinh viên --}}
    <h3>Danh sách sinh viên</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên sinh viên</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{-- Danh sách Đăng ký --}}
    <h3>Danh sách đăng ký môn học</h3>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sinh viên</th>
                <th>Môn học</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $e)
            <tr>
                <td>{{ $e->id }}</td>
                <td>{{ $e->student->name }}</td>
                <td>{{ $e->course->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
