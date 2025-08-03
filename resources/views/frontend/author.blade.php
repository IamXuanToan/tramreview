@extends('layouts.app')


@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('user.author.show', $author->id) }}">

    <meta name="description"
        content="Các bài viết của tác giả '{{ $author->name }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các chủ đề mà tác giả {{ $author->name }} viết. Khám phá ngay hôm nay!">
    <meta name="author" content="{{ $author->name }}">
    <title>Tác giả: {{ $author->name }} - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/' . $author->avatar) }}">

    <meta property="og:title" content="Tác giả: {{ $author->name }} - Trạm Review">
    <meta property="og:description"
        content="Các bài viết của tác giả '{{ $author->name }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các chủ đề mà tác giả {{ $author->name }} viết. Khám phá ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/' . $author->avatar) }}">
    <meta property="og:url" content="{{ route('user.author.show', $author->id) }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/' . $author->avatar) }}">
    <meta name="twitter:title" content="Tác giả: {{ $author->name }} - Trạm Review">
    <meta name="twitter:description"
        content="Các bài viết của tác giả '{{ $author->name }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ nhất về các chủ đề mà tác giả {{ $author->name }} viết. Khám phá ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('user.author.show', $author->id) }}">

    <!-- Schema Markup: JSON-LD for Author Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Person",
            "name": "{{ $author->name }}",
            "image": "{{ asset('storage/' . $author->avatar) }}",
            "url": "{{ route('user.author.show', $author->id) }}",
            "sameAs": [
                "https://www.facebook.com/{{ $author->nickname }}",
                "https://twitter.com/{{ $author->nickname }}"
            ],
            "jobTitle": "Author at Trạm Review",
            "worksFor": {
                "@type": "Organization",
                "name": "Trạm Review"
            },
            "birthDate": "{{ \Carbon\Carbon::parse($author->date_of_birth)->toDateString() }}",
            "description": "{{ $author->detailed_description }}"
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
                    "name": "Tác giả",
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "{{ $author->name }}",
                    "item": "{{ route('user.author.show', $author->id) }}"
                }
            ]
        }
        </script>
@endpush

@section('content')
    <section class="row">
        <section id="detail-author" class="detail-author col-12">
            <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6"
                            aria-label="Trang chủ">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Tác giả</span>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">{{ $author->nickname }}</span>
                    </li>
                </ol>
            </nav>
            <article class="author-info p-4 border border-2 rounded-2">
                <div class="row align-items-center d-flex justify-content-between">
                    <!-- Cột Avatar -->
                    <div class="author-avatar col-xl-4 col-md-4 col-12 d-flex flex-column align-items-center">
                        {{-- Avatar --}}
                        <img src="{{ $author->avatar ? asset('storage/' . $author->avatar) : asset('storage/avatars/user.jpg') }}"
                            alt="Ảnh đại diện tác giả {{ $author->nickname }}" class="img-fluid rounded-circle my-2"
                            width="192" height="108" />

                        {{-- Social Links --}}
                        @if ($author->socialLinks->isNotEmpty())
                            <div class="author-socials mt-1 d-flex flex-wrap justify-content-center">
                                @foreach ($author->socialLinks as $social)
                                    <a href="{{ $social->url }} "
                                        class="text-decoration-none fs-3 text-black d-flex align-items-center mb-2 mx-3 social-link">
                                        {!! $social->social->icon !!}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Cột Thông tin tác giả -->
                    <div class="author-bio col-xl-8 col-md-8 col-12 text-md-start text-center">
                        <h1 class="author-fullname fs-2 fw-bold">{{ $author->name }}</h1>
                        <h2 class="author-nickname fs-3 text-secondary fst-italic main-color">
                            ({{ $author->nickname }})
                        </h2>

                        <h3 class="author-role fs-4 my-3 text-dark fw-medium">
                            <i class="fas fa-medal me-2 main-color"></i>{{ $nameRoles }}
                        </h3>

                        <h4 class="fs-4 my-3 text-dark">
                            <i class="fas fa-birthday-cake me-2 main-color"></i>
                            Ngày sinh: <span
                                class="fw-normal">{{ \Carbon\Carbon::parse($author->date_of_birth)->format('d-m-Y') }}</span>
                        </h4>
                        <h5 class="fs-4 my-3 text-dark">
                            <i class="fas fa-calendar-alt me-2 main-color"></i>
                            Ngày tham gia: <span class="fw-normal">{{ $author->created_at->format('d-m-Y') }}</span>
                        </h5>
                        <h5 class="fs-4 my-3 text-dark">
                            <i class="fas fa-pen-fancy me-2 main-color"></i>
                            Tổng số bài viết: <span class="fw-normal">{{ $author->post->count() }}</span>
                        </h5>
                    </div>

                    <div class="col-12 slogan text-center">
                        <blockquote class=" fst-italic main-color">
                            "{{ $author->slogan }}"
                        </blockquote>
                    </div>
                </div>
                <div class="line"></div>
                <!-- Mô tả chi tiết về tác giả -->
                <div class="author-description col-12 mt-4">

                    <h3 class="fs-3">Giới thiệu ngắn về {{ $author->nickname }}</h3>
                    <div class="fs-5">
                        {!! $author->detailed_description !!}
                    </div>
                </div>
            </article>
        </section>

        @if ($authorPosts->isNotEmpty())
            <section class="col-12">
                <div class="title-bar d-flex align-items-center my-4">
                    <h2 class="fs-2 text-uppercase fw-bold me-4">Cùng tác giả</h2>
                    <div class="line"></div>
                </div>
                <div class="list-post row">
                    @foreach ($authorPosts as $authorPost)
                        <article class="post col-xl-3 col-lg-4 col-md-6 col-12 mb-3" itemscope
                            itemtype="https://schema.org/Article">
                            <a href="{{ route('user.post.show', $authorPost->slug) }}" itemprop="url">
                                <img src="{{ asset('storage/' . $authorPost->thumbnail) }}"
                                    alt="{{ $authorPost->title }} " width="416" height="234"
                                    class="rounded-2 img-fluid post-img-hover" loading="lazy" itemprop="image" />
                            </a>
                            <div class="post-info mt-2">
                                <a href="{{ route('user.author.show', $authorPost->admin->id) }}"
                                    class="text-decoration-none author text-muted"
                                    aria-label="Tác giả: {{ $authorPost->admin->nickname }}">
                                    <span class="author"><i
                                            class="bi bi-person me-1"></i>{{ $authorPost->admin->nickname }}</span>
                                </a>
                                <h3 class="fs-5 fw-medium m-0 post-title my-2" itemprop="headline">
                                    <a href="{{ route('user.post.show', $authorPost->slug) }}"
                                        class="text-decoration-none text-black">{{ $authorPost->title }}</a>
                                </h3>
                                <div class="post-meta d-flex gap-3">
                                    <a href="{{ route('user.category.show', $authorPost->category->slug) }}"
                                        class="text-decoration-none d-flex category"
                                        aria-label="Danh mục: {{ $authorPost->category->name }}">
                                        <i class="bi bi-tags me-1"></i> <span
                                            class="category">{{ $authorPost->category->name }}</span>
                                    </a>
                                    <span class="date d-flex" itemprop="datePublished"
                                        content="{{ $authorPost->created_at->toIso8601String() }}">
                                        <i class="bi bi-calendar-heart me-1"></i>
                                        {{ $authorPost->created_at->translatedFormat('d F, Y') }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <!-- Phân trang -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $authorPosts->onEachSide(1)->links() }}
                </div>
            </section>
        @endif

    </section>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/author.css') }}" />
@endpush
