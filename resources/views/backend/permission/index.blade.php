@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách quyền')

@section('content')
    <div id="content" class="container-fluid">
        <div class="row">
            <div class="col-4">
                <div class="card sticky-top" style="top: 5rem;">
                    <div class="card-header fw-bold">
                        <h5 class="m-0 py-2">Thêm quyền</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('permission.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="name">Tên quyền</label>
                                <input class="form-control" type="text" name="name" id="name"
                                    placeholder="Nhập tên quyền. VD: post.add">
                                @error('name')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>
                            <br>
                            <div class="form-group">
                                <label for="description">Mô tả</label>
                                <textarea class="form-control" type="text" name="description" id="description" placeholder="Nhập mô tả"></textarea>
                                @error('description')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>
                            <br>
                            @if (Auth::guard('admin')->user()->hasPermissionTo('permission.add', 'admin'))
                                <button type="submit" class="btn btn-primary">Thêm mới</button>
                            @else
                                <button type="submit" class="btn btn-primary" disabled>Thêm mới</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-8">
                <div class="card">
                    <div class="card-header fw-bold">
                        <h5 class="m-0 py-2">Danh sách quyền</h5>
                    </div>
                    <div class="card-body">
                        <div>
                            <a href="{{ route('permission.index', ['search' => request('search')]) }}"
                                class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất
                                cả<span class="text-muted">({{ $counts['all'] }})</span></a> |

                            <a href="{{ route('permission.index', ['status' => 'trash', 'search' => request('search')]) }}"
                                class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng
                                Rác<span class="text-muted">({{ $counts['trash'] }})</span></a>
                        </div>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Tên quyền</th>
                                    <th>Mô tả</th>
                                    <th>Tác vụ</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($permissions->isNotEmpty())
                                    @foreach ($permissions as $key => $permission)
                                        <tr>
                                            <td></td>
                                            <td colspan="3"><strong> {{ ucfirst($key) }}</strong></td>
                                        </tr>
                                        @foreach ($permission as $item)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>|---{{ $item->name }}</td>
                                                <td>{{ $item->description }}</td>
                                                <td>
                                                    @if ($status == 'trash')
                                                        @if (Auth::guard('admin')->user()->hasPermissionTo('permission.restore', 'admin'))
                                                            <button
                                                                class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                                data-toggle="tooltip" title="Khôi phục"
                                                                data-id="{{ $item->id }}"
                                                                data-name="{{ $item->name }}"
                                                                data-name-module="{{ $nameModule }}"
                                                                data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                                <i class="bi bi-arrow-clockwise"></i>
                                                            </button>
                                                        @endif

                                                        @if (Auth::guard('admin')->user()->hasPermissionTo('permission.soft_delete', 'admin'))
                                                            <button
                                                                class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                                data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                                data-id="{{ $item->id }}"
                                                                data-name="{{ $item->name }}"
                                                                data-name-module="{{ $nameModule }}"
                                                                data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        @endif
                                                    @else
                                                        @if (Auth::guard('admin')->user()->hasPermissionTo('permission.edit', 'admin'))
                                                            <a href="{{ route('permission.edit', $item->id) }}"
                                                                class="btn btn-success btn-sm rounded-0 text-white"
                                                                type="button" data-toggle="tooltip" data-placement="top"
                                                                title="Sửa"><i class="bi bi-pencil-square"></i></a>
                                                        @endif
                                                        @if (Auth::guard('admin')->user()->hasPermissionTo('permission.hard_delete', 'admin'))
                                                            <button type="submit"
                                                                class="btn btn-danger btn-sm rounded-0 text-white btn-delete"
                                                                data-toggle="tooltip" title="Xóa tạm thời"
                                                                data-id="{{ $item->id }}"
                                                                data-name="{{ $item->name }}"
                                                                data-name-module="{{ $nameModule }}"
                                                                data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        @endif
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4">Không có dữ liệu</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
