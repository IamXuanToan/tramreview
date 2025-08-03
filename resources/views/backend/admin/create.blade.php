@extends('layouts.admin')

@section('title', 'Dashboard - Thêm quản trị viên')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header fw-bold py-2">
                <h5 class="m-0 py-2">Thêm quản trị viên</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.store') }}" method="post">
                    @csrf

                    @if (session('code') == 'success')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {!! session('message') !!}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('code') == 'error')
                        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                            {!! session('message') !!}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="form-group mb-3">
                        <label for="name">Họ tên</label>
                        <input class="form-control" type="text" name="name" id="name" placeholder="Nhập họ tên"
                            value="{{ old('name') }}">
                        @error('name')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="username">Tên đăng nhập</label>
                        <input class="form-control" type="text" name="username" id="username" placeholder="Nhập họ tên"
                            value="{{ old('username') }}">
                        @error('username')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">Mật khẩu</label>
                        <input class="form-control" type="password" name="password" id="password"
                            placeholder="Nhập mật khẩu" value="{{ old('password') }}">
                        @error('password')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="role">Vai trò</label>
                        <select class="js-example-basic-multiple form-select" name="roles[]" multiple="multiple"
                            id="role">
                            <option value="">Chọn vai trò</option>
                            @foreach ($roles as $role)
                                <option value="{{ $role->id }}"
                                    {{ in_array($role->id, old('roles', [])) ? 'selected' : '' }}>{{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('roles')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Thêm mới</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endpush


@push('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                placeholder: "Chọn vai trò",
            });
        });
    </script>
@endpush
