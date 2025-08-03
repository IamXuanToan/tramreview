@extends('layouts.admin')

@section('title', 'Dashboard - Lịch sử đăng nhập quản trị viên')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 py-2">Lịch sử đăng nhập quản trị viên</h5>

            </div>

            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Admin</th>
                            <th scope="col">Hành động</th>
                            <th scope="col">Địa chỉ IP</th>
                            <th scope="col">Trình duyệt</th>
                            <th scope="col">Thời gian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($loginHistorys->isNotEmpty())
                            @php
                                $i = 1;
                            @endphp
                            @foreach ($loginHistorys as $loginHistory)
                                <tr class="align-middle">
                                    <th scope="row">{{ $i++ }}</th>
                                    <td><a href="{{ route('admin.show', $loginHistory->admin_id) }}"
                                            class="text-decoration-none">{{ $loginHistory->admin->name }}</a></td>
                                    <td>{{ $loginHistory->action_label }}</td>
                                    <td>{{ $loginHistory->ip_address }}</td>
                                    <td>{{ $loginHistory->user_agent }}</td>
                                    <td>{{ $loginHistory->created_at->diffForHumans() }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="5">Không tồn tại dữ liệu</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                {{ $loginHistorys->onEachSide(1)->links() }} <!-- Phân trang -->


            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="{{ asset('backend/js/action.js') }}"></script>
@endpush
