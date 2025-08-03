@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách quản trị viên')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 ">Danh sách quản trị viên</h5>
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

            <form action="" id="action-form" data-name-module="{{ $nameModule }}"
                data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                <div class="card-body">
                    <div>
                        <a href="{{ route('admin.index', ['search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất cả<span
                                class="text-muted">({{ $counts['all'] }})</span></a> |

                        <a href="{{ route('admin.index', ['status' => 'active', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'active' ? 'fw-bolder' : '' }}">Hoạt
                            động<span class="text-muted">({{ $counts['active'] }})</span></a> |

                        <a href="{{ route('admin.index', ['status' => 'banned', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'banned' ? 'fw-bolder' : '' }}">Khóa<span
                                class="text-muted">({{ $counts['banned'] }})</span></a> |

                        <a href="{{ route('admin.index', ['status' => 'active_admin', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'active_admin' ? 'fw-bolder' : '' }}">Đang online<span class="text-muted">({{ $counts['active_admin'] }})</span></a> |

                        <a href="{{ route('admin.index', ['status' => 'trash', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng
                            Rác<span class="text-muted">({{ $counts['trash'] }})</span></a>


                    </div>
                    <div class="form-action form-inline py-3 row">
                        <div class="col-4 d-flex">
                            <select class="form-control me-1 action" id="action" name="action">
                                <option value="0">Chọn</option>
                                @if ($status == 'trash')
                                    @if (auth('admin')->user()->hasPermissionTo('admin.restore'))
                                        <option value="restore">Khôi phục</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('admin.hard_delete'))
                                        <option value="forceDelete">Xóa vĩnh viễn</option>
                                    @endif
                                @else
                                    @if (auth('admin')->user()->hasPermissionTo('admin.edit'))
                                        <option value="active">Hoạt động</option>
                                        <option value="banned">Khóa</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('admin.soft_delete'))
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
                                <th scope="col">Họ tên</th>
                                <th scope="col">Username</th>
                                <th scope="col">Nickname</th>
                                <th scope="col">Giới tính</th>
                                <th scope="col">Người tạo</th>
                                @if ($status != 'trash')
                                    <th scope="col">Trạng Thái</th>
                                @endif
                                <th scope="col">Ngày tạo</th>
                                <th scope="col">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($admins->isNotEmpty())
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($admins as $admin)
                                    <tr class="align-middle">
                                        <td>
                                            <input type="checkbox" name="selected" value="{{ $admin->id }}">
                                        </td>
                                        <td scope="row">{{ $i++ }}</td>
                                        @if (Auth::guard('admin')->user()->hasPermissionTo('admin.edit', 'admin'))
                                            <td><a href="{{ route('admin.show', $admin->id) }}"
                                                    class="text-decoration-none">{{ $admin->name }}</a>
                                            </td>
                                        @else
                                            <td>{{ $admin->name }} </td>
                                        @endif
                                        <td>{{ $admin->username }}</td>
                                        <td>{{ $admin->nickname }}</td>
                                        <td>{{ $admin->gender_label }}</td>
                                        {{-- $admin->admin?->name '?' dùng để kiểm tra admin có tồn tại khồn nếu không thì hiện giá trị trống --}}
                                        <td>{{ $admin->admin?->name }}</td>
                                        <td> <span class="{{ $admin->class }}">{{ $admin->status_label }}</span>
                                            {!! $admin->isAdminActive($admin->id) ? "<span class='badge text-bg-success'>Online</span> " : '' !!} </td>
                                        <td>{{ $admin->created_at->format('d-m-Y H:i:s') }}</td>

                                        <td>
                                            @if ($status == 'trash')
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.restore', 'admin'))
                                                    <button class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                        data-toggle="tooltip" title="Khôi phục"
                                                        data-id="{{ $admin->id }}" data-name="{{ $admin->title }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.hard_delete', 'admin'))
                                                    <button
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                        data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                        data-id="{{ $admin->id }}" data-name="{{ $admin->title }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            @else
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.edit', 'admin'))
                                                    <a href="{{ route('admin.edit', $admin->id) }}"
                                                        class="btn btn-success btn-sm rounded-0 text-white" type="button"
                                                        data-toggle="tooltip" data-placement="top" title="Sửa"><i
                                                            class="bi bi-pencil-square"></i></a>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.soft_delete', 'admin'))
                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-delete"
                                                        data-toggle="tooltip" title="Xóa tạm thời"
                                                        data-id="{{ $admin->id }}" data-name="{{ $admin->name }}"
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
                                <tr>
                                    @if ($status == 'trash')
                                        <td colspan="8">Không tồn tại dữ liệu</td>
                                    @else
                                        <td colspan="9">Không tồn tại dữ liệu</td>
                                    @endif
                                </tr>
                            @endif
                        </tbody>
                    </table>
                    {{ $admins->appends(['status' => request('status'), 'search' => request('search')])->onEachSide(1)->links() }}

                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
