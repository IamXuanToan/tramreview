@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('notification.index') }}">

    <meta name="description"
        content="Danh sách thông báo của bạn tại Trạm Review. Cập nhật các thông tin quan trọng và các thông báo liên quan đến tài khoản và hoạt động của bạn. Xem chi tiết thông báo ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Danh sách Thông Báo - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Danh sách Thông Báo - Trạm Review">
    <meta property="og:description"
        content="Danh sách thông báo của bạn tại Trạm Review. Cập nhật các thông tin quan trọng và các thông báo liên quan đến tài khoản và hoạt động của bạn. Xem chi tiết thông báo ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('notification.index') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Danh sách Thông Báo - Trạm Review">
    <meta name="twitter:description"
        content="Danh sách thông báo của bạn tại Trạm Review. Cập nhật các thông tin quan trọng và các thông báo liên quan đến tài khoản và hoạt động của bạn. Xem chi tiết thông báo ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('notification.index') }}">

    <!-- Schema Markup: JSON-LD for User Notifications Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Danh sách Thông Báo - Trạm Review",
            "description": "Danh sách thông báo của bạn tại Trạm Review. Cập nhật các thông tin quan trọng và các thông báo liên quan đến tài khoản và hoạt động của bạn. Xem chi tiết thông báo ngay hôm nay!",
            "url": "{{ route('notification.index') }}",
            "publisher": {
                "@type": "Organization",
                "name": "Trạm Review",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('storage/images/logo.png') }}"
                }
            }
        }
    </script>
@endpush

@section('content')
    <section class="row">
        <section id="profile" class="profile col-12">
            <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Danh sách thông báo</span>
                    </li>
                </ol>
            </nav>

            <div class="row">
                <!-- Bên trái: Menu cá nhân -->
                @include('layouts.profile-aside')

                <!-- Bên phải: Danh sách thông báo -->
                <section class="col-lg-8 col-md-7 col-12">
                    <div class="card shadow-sm p-4">
                        <div class="d-flex justify-content-between mb-3 align-items-center">
                            <h1 class="fs-3 text-primary m-0">Thông Báo</h1>
                            <div class="d-flex">
                                @if ($countNotifications > 0)
                                    <form action="{{ route('notification.readAllNotification', auth()->user()->id) }}"
                                        method="post">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-primary btn-hover">Đọc Tất Cả</button>
                                    </form>
                                @endif

                                @if ($notifications->isNotEmpty())
                                    <form action="{{ route('notification.deleteAllNotification', auth()->user()->id) }}"
                                        method="post" class="ms-2">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-hover">Xóa Tất Cả</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <ul class="list-group">
                            @if ($notifications->isNotEmpty())
                                @foreach ($notifications as $notification)
                                    <li class="list-group-item p-0 {{ $notification->is_read == true ? 'read' : '' }}">
                                        <a href="{{ route('user.post.show', $notification->comment->post->slug) }}"
                                            class="d-flex align-items-center text-decoration-none text-dark w-100 p-3">
                                            <!-- Thumbnail -->
                                            <img src="{{ asset('storage/' . $notification->comment->post->thumbnail) }}"
                                                class="rounded img-fluid" width="120"
                                                alt="{{ $notification->comment->post->slug }}" loading="lazy" />

                                            <!-- Nội dung bài viết -->
                                            <div class="ms-3 flex-grow-1 fs-5">
                                                <p class="mb-1"><span
                                                        class="fw-medium">{{ $notification->user->name }}</span> đã trả lời
                                                    bình luận của bạn</p>
                                                <small class="text-muted">
                                                    {{ $notification->created_at->diffForHumans() }}</small>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <li class="list-group-item p-0 py-3">
                                    Không có dữ liệu
                                </li>
                            @endif

                        </ul>

                        {{ $notifications->onEachSide(1)->links() }}
                    </div>
                </section>
            </div>
        </section>
    </section>
@endsection

@push('notify')
    @notifyCss
@endpush

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/profile.css') }}" />
@endpush
