@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Danh sách đăng ký</h3>
    <a href="{{ route('enrollments.create') }}" class="btn btn-primary mb-3">
        + Đăng ký môn
    </a>
    {{-- Thông báo --}}
   @if(session('success'))
    <div style="background-color: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
@endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    {{-- Bảng danh sách --}}
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Sinh viên</th>
                <th>Môn</th>
                <th>Tín chỉ</th>
                <th width="120">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @forelse($enrollments as $e)
            <tr>
                <td>{{ $e->student->name }}</td>
                <td>{{ $e->course->name }}</td>
                <td>{{ $e->course->credits }}</td>
                <td>
                    <form action="{{ route('enrollments.destroy', $e->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Xóa đăng ký này?')" 
                                class="btn btn-danger btn-sm">
                            Xóa
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center text-muted">
                    Chưa có đăng ký nào
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    {{-- 🔥 Tổng tín chỉ --}}
    <h4 class="mt-4">Tổng tín chỉ theo sinh viên</h4>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Sinh viên</th>
                <th>Tổng tín chỉ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $s)
            <tr>
                <td>{{ $s->name }}</td>
                <td>
                    {{
                        $s->enrollments->sum(function($e){
                            return $e->course->credits;
                        })
                    }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
