@extends('layouts.app')
@section('content')
<div class="container">
    {{-- Thêm môn học --}}
    <h3>Thêm môn học</h3>
@if(session('error'))
    <div style="color: white; background-color: #e74c3c; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
        {{ session('error') }}
    </div>
@endif
@if(session('success'))
    <div style="color: white; background-color: #2ecc71; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
        {{ session('success') }}
    </div>
@endif
<form action="{{ route('enrollments.store') }}" method="POST">
    @csrf
    </form>
    @if ($errors->has('course_name') || $errors->has('course_credits'))
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->get('course_name') as $err)
                    <li>{{ $err }}</li>
                @endforeach
                @foreach ($errors->get('course_credits') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('courses.store') }}" class="mb-5">
        @csrf
        <input name="name" class="form-control mb-2" placeholder="Tên môn" required>
        <input name="credits" type="number" class="form-control mb-2" placeholder="Số tín chỉ" required min="1">
        <button class="btn btn-success">Thêm môn học</button>
    </form>
    <hr>
    {{-- Thêm sinh viên --}}
    <h3>Thêm sinh viên</h3>
    @if(session('student_error'))
        <div class="alert alert-danger">{{ session('student_error') }}</div>
    @endif
    @if ($errors->has('student_name'))
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->get('student_name') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('students.store') }}" class="mb-5">
        @csrf
        <input name="name" class="form-control mb-2" placeholder="Tên sinh viên" required>
        <button class="btn btn-success">Thêm sinh viên</button>
    </form>
    <hr>
    {{-- Đăng ký môn học --}}
    <h3>Đăng ký môn học cho sinh viên</h3>
    @if(session('enroll_error'))
        <div class="alert alert-danger">{{ session('enroll_error') }}</div>
    @endif
    @if ($errors->has('student_id') || $errors->has('course_id'))
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->get('student_id') as $err)
                    <li>{{ $err }}</li>
                @endforeach
                @foreach ($errors->get('course_id') as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('enrollments.store') }}">
        @csrf
        {{-- Sinh viên --}}
        <label>Sinh viên</label>
        <select name="student_id" class="form-control mb-3" required>
            <option value="">-- Chọn sinh viên --</option>
            @foreach($students as $s)
                <option value="{{ $s->id }}">
                    {{ $s->name ?? 'Chưa có tên' }}
                </option>
            @endforeach
        </select>
        {{-- Môn học --}}
        <label>Môn học</label>
        <select name="course_id" class="form-control mb-3" required>
            <option value="">-- Chọn môn học --</option>
            @foreach($courses as $c)
                <option value="{{ $c->id }}">
                    {{ $c->name ?? 'Chưa có tên' }} ({{ $c->credits ?? 0 }} tín chỉ)
                </option>
            @endforeach
        </select>
        <button class="btn btn-success">Đăng ký</button>
    </form>

</div>
@endsection
