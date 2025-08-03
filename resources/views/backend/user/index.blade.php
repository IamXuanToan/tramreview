@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách người dùng')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 ">Danh sách người dùng</h5>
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
                        <a href="{{ route('user.index', ['status' => 'all', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất cả
                            <span class="text-muted">({{ $counts['all'] }})</span></a> |

                        <a href="{{ route('user.index', ['status' => 'active', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'active' ? 'fw-bolder' : '' }}">Hoạt động
                            <span class="text-muted">({{ $counts['active'] }})</span></a> |

                        <a href="{{ route('user.index', ['status' => 'inactive', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'inactive' ? 'fw-bolder' : '' }}">Khóa
                            tạm thời
                            <span class="text-muted">({{ $counts['inactive'] }})</span></a> |

                        <a href="{{ route('user.index', ['status' => 'banned', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'banned' ? 'fw-bolder' : '' }}">Khóa
                            <span class="text-muted">({{ $counts['banned'] }})</span></a> |

                        <a href="{{ route('user.index', ['status' => 'comment_locked', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'comment_locked' ? 'fw-bolder' : '' }}">Khóa
                            bình luận
                            <span class="text-muted">({{ $counts['comment_locked'] }})</span></a> |

                        <a href="{{ route('user.index', ['status' => 'trash', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng Rác
                            <span class="text-muted">({{ $counts['trash'] }})</span></a>


                    </div>
                    <div class="form-action form-inline py-3 row">
                        <div class="col-4 d-flex">
                            <select class="form-control me-1 action" id="action" name="action">
                                <option value="0">Chọn</option>
                                @if ($status == 'trash')
                                    @if (auth('admin')->user()->hasPermissionTo('user.restore'))
                                        <option value="restore">Khôi phục</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('user.hard_delete'))
                                        <option value="forceDelete">Xóa vĩnh viễn</option>
                                    @endif
                                @else
                                    @if (auth('admin')->user()->hasPermissionTo('user.edit'))
                                        <option value="active">Hoạt động</option>
                                        <option value="banned">Khóa</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('user.soft_delete'))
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
                                <th scope="col">Email</th>
                                <th scope="col">Giới tính</th>
                                <th scope="col">Người tạo</th>
                                @if ($status != 'trash' && $status != 'comment_locked')
                                    <th scope="col">Trạng Thái</th>
                                @endif
                                @if ($status == 'comment_locked')
                                    <th scope="col">Khóa bình luận</th>
                                    <th scope="col">Mở khóa vào</th>
                                @endif

                                <th scope="col">Ngày tạo</th>
                                <th scope="col">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($users->isNotEmpty())
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($users as $user)
                                    <tr class="align-middle">
                                        <td>
                                            <input type="checkbox" name="selected" value="{{ $user->id }}">
                                        </td>
                                        <td scope="row">{{ $i++ }}</td>
                                        @if (Auth::guard('admin')->user()->hasPermissionTo('user.show', 'admin'))
                                            <td><a href="{{ route('user.show', $user->id) }}"
                                                    class="text-decoration-none">{{ $user->name }}</a>
                                            </td>
                                        @else
                                            <td>{{ $user->name }} </td>
                                        @endif
                                        <td>{{ $user->username }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->gender_label }}</td>
                                        <td>{{ $user->admin?->name }}</td>
                                        @if ($status != 'comment_locked')
                                            <td> <span class="{{ $user->class }}">{{ $user->status_label }}</span> </td>
                                        @endif
                                        @if ($status == 'comment_locked')
                                            <td>
                                                @if ($user->is_comment_locked)
                                                    <span class="badge bg-danger">Khóa vĩnh viễn</span>
                                                @elseif ($user->comment_locked_until && $user->comment_locked_until > now())
                                                    <span class="badge bg-warning">Khóa tạm thời</span>
                                                @else
                                                    <span class="badge bg-success">Hoạt động</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($user->comment_locked_until)
                                                    {{ $user->comment_locked_until->format('d-m-Y H:i:s') }}
                                                @else
                                                    <span>Không có</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td>{{ $user->created_at->format('d-m-Y H:i:s') }}</td>

                                        <td>
                                            @if ($status == 'trash')
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.restore', 'admin'))
                                                    <button class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                        data-toggle="tooltip" title="Khôi phục"
                                                        data-id="{{ $user->id }}" data-name="{{ $user->title }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.hard_delete', 'admin'))
                                                    <button
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                        data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                        data-id="{{ $user->id }}" data-name="{{ $user->title }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            @else
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.edit', 'admin'))
                                                    <a href="{{ route('user.edit', $user->id) }}"
                                                        class="btn btn-success btn-sm rounded-0 text-white" type="button"
                                                        data-toggle="tooltip" data-placement="top" title="Sửa"><i
                                                            class="bi bi-pencil-square"></i></a>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.soft_delete', 'admin'))
                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-delete"
                                                        data-toggle="tooltip" title="Xóa tạm thời"
                                                        data-id="{{ $user->id }}" data-name="{{ $user->name }}"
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
                                        <td colspan="9">Không tồn tại dữ liệu</td>
                                    @elseif($status == 'comment_locked')
                                        <td colspan="11">Không tồn tại dữ liệu</td>
                                    @else
                                        <td colspan="10">Không tồn tại dữ liệu</td>
                                    @endif
                                </tr>
                            @endif
                        </tbody>
                    </table>


                    {{ $users->appends(['status' => request('status'), 'search' => request('search')])->onEachSide(1)->links() }}

                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
