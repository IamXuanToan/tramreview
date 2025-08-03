@extends('layouts.admin')

@section('title', 'Dashboard - Thêm mới vai trò')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 py-2">Thêm mới vai trò</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('role.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label class="text-strong" for="name">Tên vai trò</label>
                        <input class="form-control" type="text" name="name" id="name">
                        @error('name')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <br>
                    <div class="form-group">
                        <label class="text-strong" for="description">Mô tả</label>
                        <textarea class="form-control" type="text" name="description" id="description"></textarea>
                        @error('description')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <br>
                    <strong>Vai trò này có quyền gì?</strong><br>
                    <small class="form-text text-muted pb-2">Check vào module hoặc các hành động bên dưới để chọn
                        quyền.</small>
                    <!-- List Permission  -->
                    @foreach ($permissions as $key => $permission)
                        <div class="card my-4 border">
                            <div class="card-header">
                                <input type="checkbox" class="check-all" name="" id="{{ $key }}">
                                <label for="{{ $key }}" class="m-0">{{ $key }}</label>
                            </div>
                            <div class="card-body d-flex justify-content-evenly">
                                @foreach ($permission as $item)
                                    <div>
                                        <input type="checkbox" class="permission" value="{{ $item->id }}"
                                            name="permission_id[]" id="{{ $item->name }}"
                                            {{ in_array($item->id, old('permission_id', $item->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                                        <label for="{{ $item->name }}">{{ $item->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    @error('permission_id')
                        <div class="text-danger">{!! $message !!}</div>
                    @enderror
                    <br>
                    @if (Auth::guard('admin')->user()->hasPermissionTo('role.add', 'admin'))
                        <input type="submit" name="btn-add" class="btn btn-primary" value="Thêm mới">
                    @else
                        <button type="submit" class="btn btn-primary" disabled>Thêm mới</button>
                    @endif

                </form>
            </div>
        </div>
    </div>


@endsection

@push('js')
    <script>
        $(document).ready(function() {
            function updateCheckAllStatus(card) {
                let allPermissions = card.find('.permission');
                let checkedPermissions = card.find('.permission:checked');
                let checkAll = card.find('.check-all');

                checkAll.prop('checked', allPermissions.length === checkedPermissions.length);
            }

            // Khi click vào checkbox .check-all, tất cả .permission sẽ được check/uncheck
            $('.check-all').on('click', function() {
                let card = $(this).closest('.card');
                card.find('.permission').prop('checked', this.checked);
            });

            // Khi một checkbox .permission được check/uncheck, kiểm tra lại trạng thái của .check-all
            $('.permission').on('click', function() {
                let card = $(this).closest('.card');
                updateCheckAllStatus(card);
            });

            // Cập nhật trạng thái checkbox "check-all" khi trang được tải
            $('.card').each(function() {
                updateCheckAllStatus($(this));
            });
        });
    </script>
@endpush
