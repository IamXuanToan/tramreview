@extends('layouts.admin')

@section('title', 'Dashboard - Danh sách lịch sử thể loại bài viết')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header fw-bold d-flex justify-content-between align-items-center py-2">
                <h5 class="m-0">Danh sách lịch sử thể loại bài viết</h5>
                @if ($unreadLogs->count() > 0)
                    <a href="{{ route('log.read_all', ['model' => 'Category', 'route' => Route::currentRouteName()]) }}"
                        class="btn btn-primary text-capitalize">Đọc tất cả</a>
                @else
                    <button disabled="disabled" class="btn btn-primary text-capitalize ms-auto">Đã đọc tất cả</button>
                @endif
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

                <ul class="list-group">
                    @foreach ($logs as $log)
                        @php
                            // Kiểm tra xem có bản ghi chưa đọc tương ứng với activitylog_id
                            $unread = $unreadLogs->firstWhere('activitylog_id', $log->id);
                        @endphp
                        <li
                            class="list-group-item d-flex justify-content-between align-items-center p-3 border {{ $unread ? '' : 'bg-light' }}">
                            <a href="{{ route('post-category.history.detail', $log->id) }}"
                                class="d-flex text-decoration-none text-dark flex-grow-1">
                                <!-- Nội dung thông báo -->
                                <div class="ms-3">
                                    <p class="mb-1">
                                        <strong><strong>{{ $log->causer->name }}</strong></strong>
                                        đã <b>{{ $log->event_label }}</b> thể loại có tên là
                                        <strong>
                                            {{-- {{dd($log->subject->name);}} --}}
                                            {{ $log->subject->name ??
                                                ($log->properties['old_values']['name'] ?? ($log->properties['new_values']['name'] ?? 'Không xác định')) }}
                                        </strong>

                                        có ID là <strong>{{ $log->subject_id }} </strong>.
                                    </p>
                                    <div class="d-flex align-items-center">
                                        <small class="text-muted ">{{ $log->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                            </a>

                            @if ($unread)
                                <a href="{{ route('log.read', ['id' => $log->id, 'route' => Route::currentRouteName()]) }}"
                                    class="btn btn-primary text-capitalize ms-auto">Đọc</a>
                            @else
                                <button disabled="disabled" class="btn btn-primary text-capitalize ms-auto">Đã đọc</button>
                            @endif

                        </li>
                    @endforeach

                </ul>

                <div class="d-flex justify-content-start mt-3">
                    {{ $logs->onEachSide(1)->links() }}</div>
            </div>
        </div>
    </div>
@endsection
