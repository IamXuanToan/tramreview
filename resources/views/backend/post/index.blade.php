@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách bài viết')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 ">Danh sách bài viết</h5>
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
                        <a href="{{ route('post.index', ['search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất cả<span
                                class="text-muted">({{ $counts['all'] }})</span></a> |

                        <a href="{{ route('post.index', ['status' => 'check_at', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'check_at' ? 'fw-bolder' : '' }}">Chờ
                            kiểm tra<span class="text-muted">({{ $counts['check_at'] }})</span></a> |
                        <!-- Thêm đường dẫn cho trạng thái check_at -->

                        <a href="{{ route('post.index', ['status' => 'public', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'public' ? 'fw-bolder' : '' }}">Công
                            khai<span class="text-muted">({{ $counts['public'] }})</span></a> |

                        <a href="{{ route('post.index', ['status' => 'pending', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'pending' ? 'fw-bolder' : '' }}">Chờ
                            duyệt<span class="text-muted">({{ $counts['pending'] }})</span></a> |

                        <a href="{{ route('post.index', ['status' => 'scheduled', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'scheduled' ? 'fw-bolder' : '' }}">Đã
                            lên lịch<span class="text-muted">({{ $counts['scheduled'] }})</span></a> |

                        <a href="{{ route('post.index', ['status' => 'archived', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'archived' ? 'fw-bolder' : '' }}">Lưu
                            trữ<span class="text-muted">({{ $counts['archived'] }})</span></a> |

                        <a href="{{ route('post.index', ['status' => 'draft', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'draft' ? 'fw-bolder' : '' }}">Nháp<span
                                class="text-muted">({{ $counts['draft'] }})</span></a> |

                        <a href="{{ route('post.index', ['status' => 'trash', 'search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng
                            Rác<span class="text-muted">({{ $counts['trash'] }})</span></a>
                    </div>

                    <div class="form-action form-inline py-3 row">
                        <div class="col-4 d-flex">
                            <select class="form-control me-1 action" id="action" name="action">
                                <option value="0">Chọn</option>
                                @if ($status == 'trash')
                                    @if (auth('admin')->user()->hasPermissionTo('post.restore'))
                                        <option value="restore">Khôi phục</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('post.hard_delete'))
                                        <option value="forceDelete">Xóa vĩnh viễn</option>
                                    @endif
                                @else
                                    @if (auth('admin')->user()->hasPermissionTo('post.edit'))
                                        <option value="public">Công khai</option>
                                        <option value="pending">Chờ duyệt</option>
                                        <option value="archived">Lưu trữ</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('post.soft_delete'))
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
                                <th scope="col">Ảnh</th>
                                <th scope="col">Tên bài viết</th>
                                <th scope="col">Danh mục</th>
                                <th scope="col">Người tạo</th>
                                @if ($status != 'trash')
                                    <th scope="col">Trạng Thái</th>
                                @endif
                                <th scope="col">Ngày tạo</th>
                                <th scope="col">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($posts->isNotEmpty())
                                @php
                                    $i = 1;
                                @endphp
                                @foreach ($posts as $post)
                                    <tr class="align-middle">
                                        <td>
                                            <input type="checkbox" name="selected" value="{{ $post->id }}">
                                        </td>
                                        <td scope="row">{{ $i++ }}</td>
                                        <td><img src="{{ asset('storage/' . $post->thumbnail) }}"
                                                alt="{{ $post->thumbnail }}" width="80px" class="img-fluid rounded"></td>

                                        <td>
                                            @if (Auth::guard('admin')->user()->hasPermissionTo('role.show', 'admin') && request('status') != 'trash')
                                                <a href="{{ route('post.show', $post->id) }}" target="_blank"
                                                    class="text-decoration-none">{{ Str::limit($post->title, 50, '...') }}</a>
                                            @else
                                                {{ Str::limit($post->title, 50, '...') }}
                                            @endif
                                        </td>

                                        <td>{{ $post->category->name }}</td>
                                        <td>{{ $post->admin->name }}</td>
                                        <td> <span class="{{ $post->class }}">{{ $post->status_label }}</span> </td>
                                        <td>{{ $post->created_at->format('d-m-Y H:i:s') }}</td>

                                        <td>
                                            @if ($status == 'check_at')
                                                <!-- Hiển thị nút "OK" khi trạng thái là 'check_at' -->
                                                <a href="{{ route('post.checkAt', $post->id) }}"
                                                    class="btn btn-success btn-sm rounded-0 text-white"
                                                    type="button" data-toggle="tooltip" data-placement="top"
                                                    title="Ok"><i class="bi bi-check2-square"></i></a>
                                            @else
                                                @if ($status == 'trash')
                                                    @if (Auth::guard('admin')->user()->hasPermissionTo('role.restore', 'admin'))
                                                        <button
                                                            class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                            data-toggle="tooltip" title="Khôi phục"
                                                            data-id="{{ $post->id }}" data-name="{{ $post->title }}"
                                                            data-name-module="{{ $nameModule }}"
                                                            data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                            <i class="bi bi-arrow-clockwise"></i>
                                                        </button>
                                                    @endif

                                                    @if (Auth::guard('admin')->user()->hasPermissionTo('role.hard_delete', 'admin'))
                                                        <button
                                                            class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                            data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                            data-id="{{ $post->id }}"
                                                            data-name="{{ $post->title }}"
                                                            data-name-module="{{ $nameModule }}"
                                                            data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @endif
                                                @else
                                                    @if (Auth::guard('admin')->user()->hasPermissionTo('role.edit', 'admin'))
                                                        <a href="{{ route('post.edit', $post->id) }}"
                                                            class="btn btn-success btn-sm rounded-0 text-white"
                                                            type="button" data-toggle="tooltip" data-placement="top"
                                                            title="Sửa"><i class="bi bi-pencil-square"></i></a>
                                                    @endif

                                                    @if (Auth::guard('admin')->user()->hasPermissionTo('role.soft_delete', 'admin'))
                                                        <button type="submit"
                                                            class="btn btn-danger btn-sm rounded-0 text-white btn-delete"
                                                            data-toggle="tooltip" title="Xóa tạm thời"
                                                            data-id="{{ $post->id }}"
                                                            data-name="{{ $post->title }}"
                                                            data-name-module="{{ $nameModule }}"
                                                            data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    @endif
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
                    {{ $posts->appends(['status' => request('status'), 'search' => request('search')])->onEachSide(1)->links() }}
                </div>
            </form>
        </div>
    </div>
@endsection


@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
