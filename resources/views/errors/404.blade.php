{{-- resources/views/errors/404.blade.php --}}
@extends('layouts.app')

@section('title', '404 - Không tìm thấy trang')

@section('content')
<div class="container text-center">
    <h1 class="display-1 text-danger fw-bold">404</h1>
    <h2>Oops! Trang bạn tìm kiếm không tồn tại.</h2>
    <p>Có thể trang này đã bị xóa hoặc bạn nhập sai địa chỉ.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Quay về trang chính</a>
</div>
@endsection
