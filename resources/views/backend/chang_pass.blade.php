@extends('layouts.admin')

@section('title', 'Dashboard - Đổi mật khẩu')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 py-2">Đổi mật khẩu</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.chang-pass.process') }}">
                    @csrf
                    <div class="row">
                        <!-- Current Password -->
                        <div class="col-12 mb-3">
                            <div class="mb-3">
                                <label class="form-label" for="current_password">Mật khẩu hiện tại</label>
                                <input type="password" class="form-control" name="current_password" id="current_password" />
                                @error('current_password')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- New Password -->
                        <div class="col-12 mb-3">
                            <div class="mb-3">
                                <label class="form-label" for="new_password">Mật khẩu mới</label>
                                <input type="password" class="form-control" name="new_password" id="new_password" />
                                @error('new_password')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm New Password (Nhập lại mật khẩu) -->
                        <div class="col-12 mb-3">
                            <div class="mb-3">
                                <label class="form-label" for="new_password_confirmation">Nhập lại mật khẩu mới</label>
                                <input type="password" class="form-control" name="new_password_confirmation" id="new_password_confirmation" />
                                @error('new_password_confirmation')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary btn-hover">
                                Cập nhật mật khẩu
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
