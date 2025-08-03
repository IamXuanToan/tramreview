@extends('layouts.app')

@push('seo')
     <!-- SEO Meta Tags -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('user.search', ['q' => $query]) }}">

    <meta name="description"
        content="Kết quả tìm kiếm cho từ khóa '{{ $query }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các bài viết liên quan đến {{ $query }}. Khám phá ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Kết quả tìm kiếm: {{ $query }} - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Kết quả tìm kiếm: {{ $query }} - Trạm Review">
    <meta property="og:description"
        content="Kết quả tìm kiếm cho từ khóa '{{ $query }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các bài viết liên quan đến {{ $query }}. Khám phá ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('user.search', ['q' => $query]) }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Kết quả tìm kiếm: {{ $query }} - Trạm Review">
    <meta name="twitter:description"
        content="Kết quả tìm kiếm cho từ khóa '{{ $query }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các bài viết liên quan đến {{ $query }}. Khám phá ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('user.search', ['q' => $query]) }}">

    <!-- Schema Markup for WebPage -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Kết quả tìm kiếm: {{ $query }} - Trạm Review",
            "url": "{{ route('user.search', ['q' => $query]) }}",
            "description": "Kết quả tìm kiếm cho từ khóa '{{ $query }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các bài viết liên quan đến {{ $query }}.",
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
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Trang chủ",
                    "item": "{{ route('home') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Kết quả tìm kiếm: {{ $query }}",
                    "item": "{{ route('user.search', ['q' => $query]) }}"
                }
            ]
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
                    <span class="fs-6" itemprop="name">Kết quả tìm kiếm: "{{ $query }}"</span>
                </li>
            </ol>
        </nav>

        <!-- Category header with search and sort options -->
        <div class="category-header d-flex align-items-center">
            <h1 class="fs-3 category-title text-uppercase fw-bold" itemprop="headline">Tìm kiếm</h1>

            <!-- Sorting options -->
            <div class="ms-auto fs-6 fw-bold">
                <a href="{{ route('user.search', ['sap-xep' => 'moi-nhat', 'q' => $query]) }}"
                    class="ms-lg-3 me-lg-3 ms-2 me-2 text-decoration-none category-link" aria-label="Tìm kiếm mới nhất">Mới
                    nhất</a>

                <a href="{{ route('user.search', ['sap-xep' => 'xem-nhieu-nhat', 'q' => $query]) }}"
                    class="text-decoration-none category-link" aria-label="Tìm kiếm bài viết xem nhiều nhất">Xem nhiều
                    nhất</a>
            </div>
        </div>

        <div class="line"></div>

        <!-- Check if there are results -->
        @if ($posts->isEmpty())
            <div class="text-center py-5">
                <h3>Không có kết quả tìm kiếm</h3>
                <p>Không có bài viết nào phù hợp với từ khóa "{{ $query }}". Hãy thử lại với từ khóa khác.</p>
            </div>
        @else
            <section class="category-content row mt-4">
                @foreach ($posts as $post)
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
            {{ $posts->appends(['q' => request('q')])->onEachSide(1)->links() }}
        </div>
    </section>
@endsection
