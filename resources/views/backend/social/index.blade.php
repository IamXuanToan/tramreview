@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách mạng xã hội')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 ">Danh sách mạng xã hội</h5>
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
                        <a href="{{ route('social.index', ['search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất cả<span
                                class="text-muted">({{ $counts['all'] }})</span></a> |

                        <a href="{{ route('social.index', ['status' => 'public', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'public' ? 'fw-bolder' : '' }}">Công
                            khai<span class="text-muted">({{ $counts['public'] }})</span></a> |

                        <a href="{{ route('social.index', ['status' => 'pending', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'pending' ? 'fw-bolder' : '' }}">Chờ
                            duyệt<span class="text-muted">({{ $counts['pending'] }})</span></a> |

                        <a href="{{ route('social.index', ['status' => 'archived', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'archived' ? 'fw-bolder' : '' }}">Lưu
                            trữ<span class="text-muted">({{ $counts['archived'] }})</span></a> |

                        <a href="{{ route('social.index', ['status' => 'draft', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'draft' ? 'fw-bolder' : '' }}">Nháp<span
                                class="text-muted">({{ $counts['draft'] }})</span></a> |

                        <a href="{{ route('social.index', ['status' => 'trash', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng
                            Rác<span class="text-muted">({{ $counts['trash'] }})</span></a>
                    </div>
                    <div class="form-action form-inline py-3 row">
                        <div class="col-4 d-flex">
                            <select class="form-control me-1 action" id="action" name="action">
                                <option value="0">Chọn</option>
                                @if ($status == 'trash')
                                    @if (auth('admin')->user()->hasPermissionTo('social.restore'))
                                        <option value="restore">Khôi phục</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('social.hard_delete'))
                                        <option value="forceDelete">Xóa vĩnh viễn</option>
                                    @endif
                                @else
                                    @if (auth('admin')->user()->hasPermissionTo('social.edit'))
                                        <option value="public">Công khai</option>
                                        <option value="pending">Chờ duyệt</option>
                                        <option value="archived">Lưu trữ</option>
                                        <option value="draft">Nháp</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('social.soft_delete'))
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
                                <th scope="col">Tên mạng xã hội</th>
                                <th scope="col">Icon</th>
                                <th scope="col">Mô tả</th>
                                <th scope="col">Người tạo</th>
                                @if ($status != 'trash')
                                    <th scope="col">Trạng Thái</th>
                                @endif
                                <th scope="col">Ngày tạo</th>
                                <th scope="col">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($socials->isNotEmpty())
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($socials as $social)
                                    <tr class="align-middle">
                                        <td>
                                            <input type="checkbox" name="selected" value="{{ $social->id }}">
                                        </td>
                                        <td scope="row">{{ $i++ }}</td>
                                        @if (Auth::guard('admin')->user()->hasPermissionTo('role.show', 'admin'))
                                            <td><a href="{{ route('social.show', $social->id) }}"
                                                    class="text-decoration-none">{{ $social->name }}</a>
                                            </td>
                                        @else
                                            <td>{{ $social->name }} </td>
                                        @endif
                                        <td>{!! $social->icon !!}</td>
                                        <td>{{ $social->description }}</td>
                                        <td>{{ $social->admin->name }}</td>
                                        <td> <span class="{{ $social->class }}">{{ $social->status_label }}</span> </td>
                                        <td>{{ $social->created_at->format('d-m-Y H:i:s') }}</td>

                                        <td>
                                            @if ($status == 'trash')
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.restore', 'admin'))
                                                    <button class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                        data-toggle="tooltip" title="Khôi phục"
                                                        data-id="{{ $social->id }}" data-name="{{ $social->title }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.hard_delete', 'admin'))
                                                    <button
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                        data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                        data-id="{{ $social->id }}" data-name="{{ $social->title }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            @else
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.edit', 'admin'))
                                                    <a href="{{ route('social.edit', $social->id) }}"
                                                        class="btn btn-success btn-sm rounded-0 text-white" type="button"
                                                        data-toggle="tooltip" data-placement="top" title="Sửa"><i
                                                            class="bi bi-pencil-square"></i></a>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.soft_delete', 'admin'))
                                                    <button type="submit"
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-delete"
                                                        data-toggle="tooltip" title="Xóa tạm thời"
                                                        data-id="{{ $social->id }}" data-name="{{ $social->name }}"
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
                    {{ $socials->appends(['status' => request('status'), 'search' => request('search')])->onEachSide(1)->links() }}

                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
