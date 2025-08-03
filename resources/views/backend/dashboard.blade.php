@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div id="content" class="container-fluid">
        <div class="row">
            <div class="col">
                <div class="card text-white bg-primary mb-3" style="max-width: 18rem;">
                    <div class="card-header">Tổng số bài viết</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $totalPost ?? 0 }}</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-white bg-danger mb-3" style="max-width: 18rem;">
                    <div class="card-header">Tổng số người dùng</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $totalUser ?? 0 }}</h5>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card text-white bg-success mb-3" style="max-width: 18rem;">
                    <div class="card-header">Tổng số bình luận</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $totalComment ?? 0 }}</h5>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card text-white bg-dark mb-3" style="max-width: 18rem;">
                    <div class="card-header">Tổng số lượt xem</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $totalView ?? 0 }}</h5>
                    </div>
                </div>
            </div>
        </div>


        <!-- Thời gian lọc -->
        {{-- <div class="time-analytics py-2">
            <a href="{{ route('dashboard', ['filter' => 'today']) }}" class="btn btn-primary">Hôm nay</a>
            <a href="{{ route('dashboard', ['filter' => '1_week']) }}" class="btn btn-primary">1 Tuần</a>
            <a href="{{ route('dashboard', ['filter' => '1_month']) }}" class="btn btn-primary">1 Tháng</a>
            <a href="{{ route('dashboard', ['filter' => '3_months']) }}" class="btn btn-primary">3 Tháng</a>
            <a href="{{ route('dashboard', ['filter' => '6_months']) }}" class="btn btn-primary">6 Tháng</a>
            <a href="{{ route('dashboard', ['filter' => '1_year']) }}" class="btn btn-primary">1 Năm</a>
        </div> --}}

        <!-- Thống kê quốc gia và trang web -->
        {{-- <div class="row my-4">
            <div class="col-md-6">
                <h5>Top 5 Quốc Gia</h5>
                <ul>
                    @foreach ($analyticsData as $country)
                        <li>{{ $country['country'] }}: {{ $country['sessions'] }} lượt truy cập</li>
                    @endforeach
                </ul>
            </div>
            <div class="col-md-6">
                <h5>Top 5 Trang Web</h5>
                <ul>
                    @foreach ($pageViews as $page)
                        <li>{{ $page['url'] }}: {{ $page['pageviews'] }} lượt xem</li>
                    @endforeach
                </ul>
            </div>
        </div> --}}
    </div>
@endsection

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.1/Chart.min.js" charset="utf-8"></script>
    {!! $chart->script() !!}
@endpush
