{{-- resources/views/errors/403.blade.php --}}
@extends('layouts.app')

@section('title', '403 - Không có quyền truy cập')

@section('content')
<div class="container text-center">
    <h1 class="display-3 text-danger fw-bold">403</h1>
    <h2>Oops! Bạn không có quyền truy cập trang này.</h2>
    <p>Hãy liên hệ với quản trị viên nếu bạn nghĩ đây là lỗi.</p>
    <a href="{{ url('/admin') }}" class="btn btn-primary">Quay về trang chính</a>
</div>
@endsection
