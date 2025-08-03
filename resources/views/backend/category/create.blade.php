@extends('layouts.admin')

@section('title', 'Dashboard - Thêm thể loại bài viết')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header fw-bold py-2">
                <h5 class="m-0 py-2">Thêm thể loại bài viết</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('post-category.store') }}" method="post">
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
                        <label for="name">Tên thể loại</label>
                        <input class="form-control" type="text" name="name" id="name"
                            value="{{ old('name') }}">
                        @error('name')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    {{-- <div class="form-group mb-3">
                        <label for="parent_id">Danh mục cha</label>
                        <select class="form-control" id="parent_id" name="parent_id">
                            <option value="">Chọn danh mục</option>
                            {!! renderCategoryOptions($categories, '', old('parent_id')) !!}
                        </select>
                    </div> --}}

                    <div class="form-group mb-3">
                        <label for="parent_id">Danh mục cha</label>
                        <select class="form-control" id="parent_id" name="parent_id">
                            <option value="">Chọn danh mục</option>

                            @foreach ($categories as $category)
                                @if ($category->parent_id === null)
                                    <!-- Chỉ lấy danh mục cha (parent_id = null) -->
                                    <option value="{{ $category->id }}"
                                        {{ old('parent_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>

                                    <!-- Kiểm tra xem có danh mục con không -->
                                    @foreach ($category->children as $child)
                                        <option value="{{ $child->id }}"
                                            {{ old('parent_id') == $child->id ? 'selected' : '' }}>
                                            - {{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group mb-3">
                        <label for="description">Mô tả</label>
                        <textarea name="description" class="form-control" id="description" cols="30" rows="3"
                            placeholder="Ghi rõ danh mục dành cho những bài viết gì VD: Công Nghệ (review điện thoại, ...)">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="status">Trạng thái</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_pending"
                                value="pending" {{ old('status', 'pending') == 'pending' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_pending">
                                Chờ duyệt
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_public" value="public"
                                {{ old('status') == 'public' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_public">
                                Công khai
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_archived"
                                value="archived" {{ old('status') == 'archived' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_archived">
                                Lưu trữ
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Thêm mới</button>
                </form>
            </div>
        </div>
    </div>
@endsection
