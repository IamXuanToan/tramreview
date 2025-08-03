@extends('layouts.admin')

@section('title', 'Dashboard - Sửa thể loại bài viết')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header fw-bold py-2">
                <h5 class="m-0 py-2">Sửa thể loại bài viết</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('post-category.update', $category->id) }}" method="post">
                    @csrf
                    @method('PUT')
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

                    <div class="form-group">
                        <label for="name">Tên thể loại</label>
                        <input class="form-control" type="text" name="name" id="name"
                            value="{{ old('name', $category->name) }}">
                        @error('name')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <br>

                    <div class="form-group">
                        <label for="parent_id">Danh mục cha</label>
                        <select class="form-control" id="parent_id" name="parent_id">
                            <option value="">Chọn danh mục</option>

                            @foreach ($categories as $c)
                                @if ($c->parent_id === null)
                                    <!-- Chỉ lấy danh mục cha (parent_id = null) -->
                                    <option value="{{ $c->id }}"
                                        {{ old('parent_id', $category->parent_id) == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}
                                    </option>

                                    <!-- Kiểm tra xem có danh mục con không -->
                                    @foreach ($c->children as $child)
                                        <option value="{{ $child->id }}"
                                            {{ old('parent_id',$category->parent_id) == $child->id ? 'selected' : '' }}>
                                            - {{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <br>
                    <div class="form-group">
                        <label for="sort_order">Vị trí</label>
                        <input class="form-control" type="number" name="sort_order" id="sort_order"
                            value="{{ old('sort_order', $category->sort_order) }}">
                        @error('sort_order')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="description">Mô tả</label>
                        <textarea name="description" class="form-control" id="description" cols="30" rows="3"
                            placeholder="Ghi rõ danh mục dành cho những bài viết gì VD: Công Nghệ (review điện thoại, ...)">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="status">Trạng thái</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_pending"
                                value="pending" {{ old('status', $category->status) == 'pending' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_pending">
                                Chờ duyệt
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_public" value="public"
                                {{ old('status', $category->status) == 'public' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_public">
                                Công khai
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_archived"
                                value="archived" {{ old('status', $category->status) == 'archived' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_archived">
                                Lưu trữ
                            </label>
                        </div>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
@endsection
