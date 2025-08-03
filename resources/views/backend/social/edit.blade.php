@extends('layouts.admin')

@section('title', 'Dashboard - Sửa mạng xã hội')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header fw-bold py-2">
                <h5 class="m-0 py-2">Sửa mạng xã hội</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('social.update', $social->id) }}" method="post">
                    @csrf
                    @method('put')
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
                        <label for="name">Tên mạng xã hội</label>
                        <input class="form-control" type="text" name="name" id="name"
                            placeholder="Ví dụ: Facebook, Instagram, .." value="{{ old('name', $social->name) }}">
                        @error('name')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="icon">Icon</label>
                        <input class="form-control" type="text" name="icon" id="icon"
                            placeholder="Ví dụ: <i class='bi bi-facebook'></i> | Chú ý: lấy icon từ bootstrap 5"
                            value="{{ old('icon',$social->icon) }}">
                        @error('icon')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="description">Mô tả</label>
                        <textarea name="description" class="form-control" id="description" cols="30" rows="3"
                            placeholder="Nhập mô tả">{{ old('description',$social->description) }}</textarea>
                        @error('description')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="status">Trạng thái</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_draft" value="draft"
                                {{ old('status',$social->status) == 'draft' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_draft">
                                Nháp
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_pending"
                                value="pending" {{ old('status',$social->status) == 'pending' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_pending">
                                Chờ duyệt
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_public" value="public"
                                {{ old('status',$social->status) == 'public' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_public">
                                Công khai
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_archived"
                                value="archived" {{ old('status',$social->status) == 'archived' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_archived">
                                Lưu trữ
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
@endsection
