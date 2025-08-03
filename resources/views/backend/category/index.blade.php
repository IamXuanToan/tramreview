@extends('layouts.admin')

@section('title', 'Danh sách thể loại bài viết')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 ">Danh sách thể loại bài viết</h5>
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
                        <a href="{{ route('post-category.index', ['search' => request('search')]) }}"
                            class="text-primary text-decoration-none {{ $status == 'all' ? 'fw-bolder' : '' }}">Tất cả<span
                                class="text-muted">({{ $counts['all'] }})</span></a> |

                        <a href="{{ route('post-category.index', ['status' => 'trash']) }}"
                            class="text-primary text-decoration-none {{ $status == 'trash' ? 'fw-bolder' : '' }}">Thùng
                            rác<span class="text-muted">({{ $counts['trash'] }})</span></a> |

                        <p class="badge text-bg-primary d-inline">Chờ duyệt<span>({{ $counts['pending'] }})</span></p> |

                        <p class="badge text-bg-success d-inline">Hoạt động<span>({{ $counts['public'] }})</span></p> |

                        <p class="badge text-bg-secondary d-inline">Lưu trữ<span>({{ $counts['archived'] }})</span></p>
                    </div>

                    <div class="form-action form-inline py-3 row">
                        <div class="col-4 d-flex">
                            <select class="form-control me-1 action" id="action" name="action">
                                <option value="0">Chọn</option>
                                @if ($status == 'trash')
                                    @if (auth('admin')->user()->hasPermissionTo('category.restore'))
                                        <option value="restore">Khôi phục</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('category.hard_delete'))
                                        <option value="forceDelete">Xóa vĩnh viễn</option>
                                    @endif
                                @else
                                    @if (auth('admin')->user()->hasPermissionTo('category.edit'))
                                        <option value="public">Công khai</option>
                                        <option value="pending">Chờ duyệt</option>
                                        <option value="archived">Lưu trữ</option>
                                    @endif

                                    @if (auth('admin')->user()->hasPermissionTo('category.soft_delete'))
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
                                <th scope="col">Tên thể loại</th>
                                @if ($status != 'trash')
                                    <th scope="col">Trạng thái</th>
                                @endif
                                <th scope="col">Vị trí</th>
                                <th scope="col">Ngày tạo</th>
                                <th scope="col">Tác vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $index = 0;
                                // dd($categoriess)
                            @endphp

                            @foreach ($categoriess as $category)

                                @if ($category->parent_id === null)
                                    <!-- Kiểm tra danh mục cha -->
                                    <tr class="align-middle">
                                        <td><input type="checkbox" name="selected" value="{{ $category->id }}"></td>
                                        <td>{{ ++$index }}</td>
                                        <td>
                                            @if (Auth::guard('admin')->user()->hasPermissionTo('category.show', 'admin'))
                                                <a href="{{ route('post-category.show', $category->id) }}"
                                                    class="text-decoration-none">
                                                    {{ $category->name }}
                                                </a>
                                            @else
                                                {{ $category->name }}
                                            @endif
                                        </td>

                                        @if ($status != 'trash')
                                            <td>
                                                <span class="{{ $category->class }}">{{ $category->status_label }}</span>
                                            </td>
                                        @endif

                                        <td>{{ $category->sort_order }}</td>
                                        <td>{{ $category->created_at }}</td>

                                        @if ($status == 'trash')
                                            <td>
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.restore', 'admin'))
                                                    <button class="btn btn-success btn-sm rounded-0 text-white btn-restore"
                                                        data-toggle="tooltip" title="Khôi phục"
                                                        data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.hard_delete', 'admin'))
                                                    <button
                                                        class="btn btn-danger btn-sm rounded-0 text-white btn-force-delete"
                                                        data-toggle="tooltip" title="Xóa vĩnh viễn"
                                                        data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        @else
                                            <td>
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.edit', 'admin'))
                                                    <a href="{{ route('post-category.edit', $category->id) }}"
                                                        class="btn btn-success btn-sm rounded-0" data-toggle="tooltip"
                                                        data-placement="top" title="Chỉnh sửa">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.soft_delete', 'admin'))
                                                    <button class="btn btn-danger btn-delete btn-sm rounded-0"
                                                        type="button" data-toggle="tooltip" data-placement="top"
                                                        title="Xóa tạm thời" data-id="{{ $category->id }}"
                                                        data-name="{{ $category->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        @endif

                                    </tr>

                                    @foreach ($category->children as $child)
                                        <tr class="align-middle">
                                            <td><input type="checkbox" name="selected" value="{{ $child->id }}"></td>
                                            <td>{{ ++$index }}</td>
                                            <td>
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.show', 'admin'))
                                                    <a href="{{ route('post-category.show', $child->id) }}"
                                                        class="text-decoration-none">
                                                        {{ '-- ' . $child->name }}
                                                    </a>
                                                @else
                                                    {{ '-- ' . $child->name }}
                                                @endif
                                            </td>

                                            @if ($status != 'trash')
                                                <td>
                                                    <span class="{{ $child->class }}">{{ $child->status_label }}</span>
                                                </td>
                                            @endif

                                            <td>{{ $child->sort_order }}</td>
                                            <td>{{ $child->created_at }}</td>

                                            <td>
                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.edit', 'admin'))
                                                    <a href="{{ route('post-category.edit', $child->id) }}"
                                                        class="btn btn-success btn-sm rounded-0" data-toggle="tooltip"
                                                        data-placement="top" title="Chỉnh sửa">
                                                        <i class="fa fa-edit"></i>
                                                    </a>
                                                @endif

                                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.soft_delete', 'admin'))
                                                    <button class="btn btn-danger btn-delete btn-sm rounded-0"
                                                        type="button" data-toggle="tooltip" data-placement="top"
                                                        title="Xóa tạm thời" data-id="{{ $child->id }}"
                                                        data-name="{{ $child->name }}"
                                                        data-name-module="{{ $nameModule }}"
                                                        data-name-module-vietnamese="{{ $nameModuleVietnamese }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            @endforeach
                        </tbody>

                    </table>

                </div>
            </form>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
