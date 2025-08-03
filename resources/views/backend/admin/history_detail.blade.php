@extends('layouts.admin')

@section('title', 'Dashboard - Chi tiết lịch sử thể loại bài viết')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header fw-bold">
                <h5 class="m-0 py-2">Chi tiết lịch sử thể loại bài viết</h5>
            </div>
            <div class="card-body">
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

                <div class="mb-4">
                    <h5 class="fw-bold">
                        <i class="bi bi-person-circle"></i> Người chỉnh sửa:
                        <span class="text-primary">{{ $log->causer->name ?? 'Hệ thống' }}</span>
                    </h5>

                    <h6>
                        <i class="bi bi-alarm"></i></i> Thời gian:
                        <span class="text-muted">
                            {{ $log->created_at->format('d/m/Y H:i:s') }}
                            ({{ $log->created_at->diffForHumans() }})
                        </span>
                    </h6>

                    <h6>
                        <i class="bi bi-tags"></i></i> Hành động:
                        <span class="{{ $log->class }}">{{ $log->event_label }}</span>
                    </h6>
                    <h6>ID và tên vai trò: <span>
                            <a href="{{ route('post-category.show', $log->id) }}" class="text-decoration-none"
                                target="_blank">
                                {{ $log->subject_id }} |
                                {{ $log->subject->name ??
                                    ($log->properties['old_values']['name'] ?? ($log->properties['new_values']['name'] ?? 'Không xác định')) }}

                            </a>
                        </span></h6>
                </div>

                @if (!empty($log))
                    <h4 class="fw-bold"><i class="bi bi-card-checklist"></i> Chi tiết thay đổi:</h4>

                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="text-center">
                                <tr class="fs-5">
                                    <th width="25%"> Trường</th>
                                    <th width="35%">Giá trị cũ</th>
                                    <th width="35%">Giá trị mới</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $valuesToLoop = !empty($log->properties['new_values'])
                                        ? $log->properties['new_values']
                                        : $log->properties['old_values'];
                            
                                    $properties = json_decode($log->properties, true);
                                @endphp
                            
                                @foreach ($valuesToLoop as $field => $value)
                                    <tr>
                                        <td class="fw-bold text-primary">
                                            {{ $log->getAttributeAdminLabel($field) }}
                                        </td>
                                        <td class="text-danger fw-semibold">
                                            @if ($field == 'status' && !empty($properties['old_values'][$field]))
                                                {{ $log->getStatusToVN($properties['old_values'][$field]) ?? 'Không có' }}
                                            @elseif($field == 'icon' && !empty($properties['old_values'][$field]))
                                                {!! $log->properties['old_values'][$field] ?? 'Không có' !!}
                                            @elseif($field == 'admin_id' && !empty($properties['old_values'][$field]))
                                                {{ $properties['old_values'][$field] . ' | ' . $log->causer->name }}
                                            @elseif($field == 'gender' && !empty($properties['old_values'][$field]))
                                                {{ $log->getGenderToVN($properties['old_values'][$field]) }}
                                            @elseif ($field == 'social' && !empty($properties['old_values'][$field]))
                                                @php
                                                    $socials = $properties['old_values'][$field];
                                                    $socialNames = [];
                                                    $socialUrls = [];
                                                    foreach ($socials as $social) {
                                                        $socialNames[] = $social['social_name'];
                                                        $socialUrls[] = $social['url'];
                                                    }
                                                @endphp
                                                {{ implode(' | ', $socialNames) }} <br />
                                                {{ implode(' | ', $socialUrls) }}
                                            @else
                                                {{ $log->properties['old_values'][$field] ?? 'Không có' }}
                                            @endif
                                        </td>
                            
                                        <td class="text-success fw-semibold">
                                            @if ($field == 'status' && !empty($properties['new_values'][$field]))
                                                {{ $log->getStatusToVN($properties['new_values'][$field]) ?? 'Không có' }}
                                            @elseif($field == 'icon' && !empty($properties['new_values'][$field]))
                                                {!! $log->properties['new_values'][$field] ?? 'Không có' !!}
                                            @elseif($field == 'admin_id' && !empty($properties['new_values'][$field]))
                                                {{ $properties['new_values'][$field] . ' | ' . $log->causer->name }}
                                            @elseif($field == 'gender' && !empty($properties['new_values'][$field]))
                                                {{ $log->getGenderToVN($properties['new_values'][$field]) }}
                                            @elseif ($field == 'social' && !empty($properties['new_values'][$field]))
                                                @php
                                                    $socials = $properties['new_values'][$field];
                                                    $socialNames = [];
                                                    $socialUrls = [];
                                                    foreach ($socials as $social) {
                                                        $socialNames[] = $social['social_name'];
                                                        $socialUrls[] = $social['url'];
                                                    }
                                                @endphp
                                                {{ implode(' | ', $socialNames) }} <br />
                                                {{ implode(' | ', $socialUrls) }}
                                            @else
                                                {{ $log->properties['new_values'][$field] ?? 'Không có' }}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            
                        </table>
                    </div>
                @endif

                <div class="d-flex justify-content-center mt-4">
                    {{-- Nút quay lại --}}
                    <a href="{{ route('admin.history') }}" class="btn btn-secondary me-2">
                        <i class="bi bi-arrow-left"></i> Quay lại
                    </a>

                    <button class="btn btn-danger ms-2 delete-log" data-id="{{ $log->id }}">
                        <i class="bi bi-x-circle"></i> Xóa thông báo
                    </button>
                </div>

            </div>
        </div>
    </div>

@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $(document).ready(function() {
                $(".delete-log").click(function() {
                    var log_id = $(this).data("id");
                    var url = `{{ route('log.delete', ':id') }}`.replace(':id', log_id);
                    console.log(url);
                    Swal.fire({
                        title: "Bạn có chắc chắn?",
                        text: "Thông báo sẽ bị xóa vĩnh viễn!",
                        icon: "warning",
                        showCancelButton: true,
                        confirmButtonText: "Xóa ngay!",
                        cancelButtonText: "Hủy"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            $.ajaxSetup({
                                headers: {
                                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]')
                                        .attr("content"),
                                },
                            });
                            $.ajax({
                                type: "DELETE",
                                url: url,
                                data: {},
                                dataType: "json",
                                success: function(response) {
                                    if (response.code === 200) {
                                        Swal.fire({
                                            title: "Thành công!",
                                            text: response.message,
                                            icon: "success",
                                        }).then(() => {
                                            window.location.href =
                                                "{{ route('post-category.history') }}";
                                        });
                                    } else {
                                        Swal.fire({
                                            title: "Lỗi!",
                                            text: response.message,
                                            icon: "error",
                                        });
                                    }
                                },
                                error: function() {
                                    Swal.fire({
                                        title: "Lỗi!",
                                        text: "Không thể xóa thông báo, vui lòng thử lại!",
                                        icon: "error"
                                    });
                                }
                            });
                        }
                    });
                });
            });
        });
    </script>
@endpush
