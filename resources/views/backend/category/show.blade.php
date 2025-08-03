@extends('layouts.admin')

@section('title', 'Dashboard - Xem thông tin thể loại bài viết')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold">
                Xem thông tin thể loại bài viết
            </div>
            <div class="card-body">

                <div class="form-group">
                    <label for="name">Tên thể loại</label>
                    <input class="form-control" type="text" name="name" id="name"
                        value="{{ old('name', $category->name) }}" readonly>
                    @error('name')
                        <div class="text-danger">{!! $message !!}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="parent_id">Danh mục cha</label>
                    <select class="form-control" id="parent_id" name="parent_id" disabled >
                        <option value="">Chọn danh mục</option>
                        {!! renderCategoryOptions($categories, '', old('parent_id', $category->parent_id)) !!}
                    </select>
                </div>

                <div class="form-group">
                    <label for="sort_order">Vị trí</label>
                    <input class="form-control" type="number" name="sort_order" id="sort_order"
                        value="{{ old('sort_order', $category->sort_order) }}" readonly>
                    @error('sort_order')
                        <div class="text-danger">{!! $message !!}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Mô tả</label>
                    <textarea name="description" class="form-control" id="description" cols="30" rows="3"
                        placeholder="Ghi rõ danh mục dành cho những bài viết gì VD: Công Nghệ (review điện thoại, ...)" readonly>{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="text-danger">{!! $message !!}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Trạng thái</label>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_pending" value="pending"
                            {{ old('status', $category->status) == 'pending' ? 'checked' : '' }} disabled >
                        <label class="form-check-label" for="status_pending">
                            Chờ duyệt
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_public" value="public"
                            {{ old('status', $category->status) == 'public' ? 'checked' : '' }} disabled >
                        <label class="form-check-label" for="status_public">
                            Công khai
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="status" id="status_archived" value="archived"
                            {{ old('status', $category->status) == 'archived' ? 'checked' : '' }} disabled >
                        <label class="form-check-label" for="status_archived">
                            Lưu trữ
                        </label>
                    </div>
                </div>
                <br>
                <a class="btn btn-primary" href="{{ url()->previous() }}">Quay lại</a>
            </div>
        </div>
    </div>
@endsection
