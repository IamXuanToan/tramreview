@extends('layouts.app')

@push('seo')
    <!-- SEO Meta Tags -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('user.latestPosts') }}">

    <meta name="description"
        content="Bài viết mới nhất tại Trạm Review. Cập nhật nhanh, chính xác và đầy đủ những thông tin nổi bật nhất. Đọc ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Bài viết mới nhất - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Bài viết mới nhất - Trạm Review">
    <meta property="og:description"
        content="Bài viết mới nhất tại Trạm Review. Cập nhật nhanh, chính xác và đầy đủ những thông tin nổi bật nhất. Đọc ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('user.latestPosts') }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Bài viết mới nhất - Trạm Review">
    <meta name="twitter:description"
        content="Bài viết mới nhất tại Trạm Review. Cập nhật nhanh, chính xác và đầy đủ những thông tin nổi bật nhất. Đọc ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('user.latestPosts') }}">

    <!-- Schema Markup for WebPage -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Bài viết mới nhất - Trạm Review",
            "url": "{{ route('user.latestPosts') }}",
            "description": "Xem các bài viết mới nhất tại Trạm Review. Cập nhật nhanh, chính xác và đầy đủ những thông tin nổi bật nhất.",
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
    <section id="category" class="category" itemscope itemtype="https://schema.org/CollectionPage">
        <!-- Breadcrumbs -->
        <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6" aria-label="Trang chủ">Trang
                        chủ</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <span class="fs-6" itemprop="name">Bài Viết Mới Nhất</span>
                </li>
            </ol>
        </nav>

        <!-- Category header with sorting options -->
        <div class="category-header d-flex align-items-center">
            <h1 class="fs-3 category-title text-uppercase fw-bold" itemprop="headline">Bài Viết Mới Nhất</h1>
        </div>

        <div class="line"></div>

        <!-- Check if there are results -->
        @if ($latestPosts->isEmpty())
            <div class="text-center py-5">
                <h3>Không có bài viết mới nhất</h3>
                <p>Hiện tại không có bài viết nào mới nhất. Hãy quay lại sau.</p>
            </div>
        @else
            <section class="category-content row mt-4">
                @foreach ($latestPosts as $post)
                    <article class="post col-lg-4 col-md-6 col-12 mb-3" itemscope itemtype="https://schema.org/Article">
                        <a href="{{ route('user.post.show', $post->slug) }}" itemprop="url">
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" width="416"
                                height="234" class="rounded-2 img-fluid post-img-hover" loading="lazy" itemprop="image" />
                        </a>
                        <div class="post-info mt-2">
                            <a href="{{ route('user.author.show', $post->admin->id) }}"
                                class="text-decoration-none author text-muted"
                                aria-label="Tác giả: {{ $post->admin->nickname }}" itemprop="author">
                                <span class="author"><i class="bi bi-person me-1"></i>{{ $post->admin->nickname }}</span>
                            </a>
                            <h3 class="fs-5 m-0 post-title my-2" itemprop="headline">
                                <a href="{{ route('user.post.show', $post->slug) }}"
                                    class="text-decoration-none text-black">{{ $post->title }}</a>
                            </h3>
                            <div class="post-meta d-flex gap-3">
                                <a href="{{ route('user.category.show', $post->category->slug) }}"
                                    class="text-decoration-none d-flex category"
                                    aria-label="Danh mục: {{ $post->category->name }}" itemprop="genre">
                                    <i class="bi bi-tags me-1"></i> <span
                                        class="category">{{ $post->category->name }}</span>
                                </a>
                                <span class="date d-flex" itemprop="datePublished"
                                    content="{{ $post->created_at->toIso8601String() }}">
                                    <i class="bi bi-calendar-heart me-1"></i>
                                    {{ $post->created_at->translatedFormat('d F, Y') }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        @endif

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $latestPosts->onEachSide(1)->links() }}
        </div>
    </section>
@endsection
