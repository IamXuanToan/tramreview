@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách vai trò')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 ">Danh sách vai trò</h5>
                <div class="form-search">
                    <form action="{{ url()->current() }}" class="d-flex align-items-center">
                        @if (request()->has('status'))
                            <input type="hidden" name="status" value="{{ request()->get('status') }}">
                        @endif

                        <input type="search" class="form-control me-2" name="search" placeholder="Tìm kiếm"
                            value="{{ old('search', request('search')) }}">

                        <button type="submit" class="btn btn-primary" style="width:45%">Tìm kiếm</button>
                    </form>
                </div>

            </div>
            <form action="" id="action-form" data-name-module="{{ $nameModule }}">
                <div class="card-body">
                    <div>
                        <a href="{{ route('role.index', ['search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất cả<span
                                class="text-muted">({{ $counts['all'] }})</span></a> |

                        <a href="{{ route('role.index', ['status' => 'trash', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng
                            Rác<span class="text-muted">({{ $counts['trash'] }})</span></a>
                    </div>

                    <div class="form-action form-inline py-3 row">
                        <div class="col-4 d-flex">
                            <select class="form-control me-1 action" id="action" name="action">
                                <option value="0">Chọn</option>
                                @if ($status == 'trash')
                                    @if (auth('admin')->user()->hasPermissionTo('role.restore'))
                                        <option value="restore">Khôi phục</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('role.hard_delete'))
                                        <option value="forceDelete">Xóa vĩnh viễn</option>
                                    @endif
                                @else
                                    @if (auth('admin')->user()->hasPermissionTo('role.soft_delete'))
                                        <option value="delete">Xóa</option>
                                    @endif
                                @endif
                            </select>
                            <input type="submit" name="btn-action" value="Áp dụng" class="btn btn-primary">
                        </div>
                    </div>
                    <table class="table table-striped table-checkall">
                        <thead>
                            <tr>
                                <th scope="col">
                                    <input name="checkall" type="checkbox">
                                </th>
                                <th scope="col">#</th>
                                <th scope="col">Tên vai trò</th>
                                <th scope="col">Mô tả</th>
                                <th scope="col">Ngày tạo</th>
                                <th scope="col">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($roles->isNotEmpty())
                                @php
                                    $i = 0;
                                @endphp
                                @foreach ($roles as $role)
                                    @php
                                        $i++;
                                    @endphp
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected" value="{{ $role->id }}">
                                        </td>
                                        <td scope="row">{{ $i }}</td>
                                        @if (Auth::guard('admin')->user()->hasPermissionTo('role.edit', 'admin'))
                                            <td><a href="{{ route('role.edit', $role->id) }}"
                                                    class="text-decoration-none">{{ $role->name }}</a></td>
                                        @else
                                            <td>{{ $role->name }}</td>
                                        @endif
                                        <td>{{ $role->description }}</td>
                                        <td>{{ $role->created_at }}</td>
                                        <td>
                                            @if ($status == 'trash')
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.restore', 'admin'))
                                                    <button class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                        data-toggle="tooltip" title="Khôi phục"
                                                        data-id="{{ $role->id }}" data-name="{{ $role->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.soft_delete', 'admin'))
                                                    <button
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                        data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                        data-id="{{ $role->id }}" data-name="{{ $role->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            @else
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.edit', 'admin'))
                                                    <a href="{{ route('role.edit', $role->id) }}"
                                                        class="btn btn-success btn-sm rounded-0 text-white" type="button"
                                                        data-toggle="tooltip" data-placement="top" title="Sửa"><i
                                                            class="bi bi-pencil-square"></i></a>
                                                @endif
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.hard_delete', 'admin'))
                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-delete"
                                                        data-toggle="tooltip" title="Xóa tạm thời"
                                                        data-id="{{ $role->id }}" data-name="{{ $role->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                            @endif
                        </tbody>
                    </table>
                    {{ $roles->appends(['status' => request('status'), 'search' => request('search')])->onEachSide(1)->links() }}
                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
