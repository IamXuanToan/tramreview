@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('bookmark.index') }}">

    <meta name="description"
        content="Xem các bài viết đã lưu tại Trạm Review. Cập nhật tin tức mới nhất và những bài viết nổi bật nhất mà bạn đã đánh dấu để đọc sau. Khám phá ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Danh sách các bài viết đã lưu - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Danh sách các bài viết đã lưu - Trạm Review">
    <meta property="og:description"
        content="Xem các bài viết đã lưu tại Trạm Review. Cập nhật tin tức mới nhất và những bài viết nổi bật nhất mà bạn đã đánh dấu để đọc sau. Khám phá ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('bookmark.index') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Danh sách các bài viết đã lưu - Trạm Review">
    <meta name="twitter:description"
        content="Xem các bài viết đã lưu tại Trạm Review. Cập nhật tin tức mới nhất và những bài viết nổi bật nhất mà bạn đã đánh dấu để đọc sau. Khám phá ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('bookmark.index') }}">

    <!-- Schema Markup cho trang WebPage -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Danh sách các bài viết đã lưu - Trạm Review",
            "url": "{{ route('bookmark.index') }}",
            "description": "Xem các bài viết đã lưu tại Trạm Review. Cập nhật tin tức mới nhất và những bài viết nổi bật nhất mà bạn đã đánh dấu để đọc sau. Khám phá ngay hôm nay!",
            "publisher": {
                "@type": "Organization",
                "name": "Trạm Review",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('storage/images/logo.png') }}"
                }
            },
            "image": "{{ asset('storage/images/logo.png') }}"
        }
    </script>
@endpush

@section('content')
    <section class="row" itemscope itemtype="https://schema.org/WebPage">
        <section id="profile" class="profile col-12">
            <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6" itemprop="url">Trang
                            chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Danh sách bài viết đã lưu</span>
                    </li>
                </ol>
            </nav>

            <div class="row">
                <!-- Bên trái: Menu cá nhân -->
                @include('layouts.profile-aside')

                <!-- Bên phải: Danh sách bài viết đã lưu -->
                <section class="col-lg-8 col-md-7 col-12">
                    <div class="card shadow-sm p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h1 class="fs-3 text-primary m-0" itemprop="headline">Bài Viết Đã Lưu</h1>
                            @if ($bookmarks->isNotEmpty())
                                <form action="{{ route('bookmark.deleteBookmarkAllProfile', auth()->user()->id) }}"
                                    method="post">
                                    @csrf
                                    @method('DELETE')
                                    <!-- Nút Xóa -->
                                    <button type="submit" class="btn btn-danger btn-hover"
                                        aria-label="Xóa tất cả bài viết đã lưu">Xóa Tất Cả</button>
                                </form>
                            @endif
                        </div>
                        <ul class="list-group">
                            @if ($bookmarks->isNotEmpty())
                                @foreach ($bookmarks as $bookmark)
                                    <li class="list-group-item p-3" itemscope itemtype="https://schema.org/Article">
                                        <a href="{{ route('user.post.show', $bookmark->post->slug) }}"
                                            class="d-flex align-items-center text-decoration-none text-dark w-100"
                                            itemprop="url">
                                            <!-- Thumbnail -->
                                            <img src="{{ asset('storage/' . $bookmark->post->thumbnail) }}"
                                                class="rounded img-fluid" width="120" alt="{{ $bookmark->post->slug }}"
                                                loading="lazy" itemprop="image" />

                                            <!-- Nội dung bài viết -->
                                            <div class="ms-3 flex-grow-1 fs-5">
                                                <p class="mb-1 fw-medium" itemprop="name">{{ $bookmark->post->title }}</p>
                                                <small class="text-muted" itemprop="datePublished">Lưu ngày:
                                                    {{ $bookmark->created_at->translatedFormat('d F, Y') }}</small>
                                            </div>
                                        </a>
                                        <form action="{{ route('bookmark.deleteBookmarkProfile', $bookmark->id) }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <!-- Nút Xóa -->
                                            <button type="submit" class="btn btn-outline-danger btn-sm ms-2"
                                                aria-label="Xóa bài viết đã lưu">Xóa</button>
                                        </form>
                                    </li>
                                @endforeach
                            @else
                                <li class="list-group-item p-0 py-3">
                                    Không có dữ liệu
                                </li>
                            @endif

                        </ul>

                        {{ $bookmarks->onEachSide(1)->links() }}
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
