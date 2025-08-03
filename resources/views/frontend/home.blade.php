@extends('layouts.app')

@push('seo')
    <!-- SEO Meta Tags -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('home') }}">

    <!-- Trang mô tả chính -->
    <meta name="description"
        content="Trạm Review cung cấp các bài viết về đánh giá sản phẩm, thông tin mới nhất về các sản phẩm công nghệ, tiêu dùng, chăm sóc sức khỏe và nhiều lĩnh vực khác. Khám phá các bài viết hữu ích ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Trang chủ - Trạm Review | Đánh Giá Sản Phẩm</title>

    <!-- Image SEO -->
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <!-- Open Graph for social media -->
    <meta property="og:title" content="Trang chủ - Trạm Review">
    <meta property="og:description"
        content="Cập nhật tin tức và bài viết đánh giá sản phẩm chính xác và nhanh chóng từ Trạm Review. Khám phá bài viết mới và nổi bật nhất hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Trang chủ - Trạm Review">
    <meta name="twitter:url" content="{{ route('home') }}">
    <meta name="twitter:description"
        content="Trạm Review - Cung cấp tin tức, đánh giá sản phẩm, giúp bạn đưa ra quyết định mua sắm thông minh. Xem các bài viết mới nhất!">

    <!-- Hreflang -->
    <link rel="alternate" hreflang="vi" href="{{ route('home') }}">

    <!-- Schema: Website -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Trạm Review",
            "url": "{{ route('home') }}",
            "description": "Cập nhật tin tức và bài viết đánh giá sản phẩm chính xác từ Trạm Review.",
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

    <!-- Schema: Article for the Featured Post -->
   

    @if ($featured_posts->isNotEmpty())
        <link rel="preload" href="{{ asset('storage/' . $featured_posts[0]->thumbnail) }}" as="image">
    @endif
@endpush

@section('content')
    <!-- Tiêu đề chính -->
    <h1 class="fs-2 wave-effect text-uppercase fw-bold text-center m-0 main-color" itemprop="headline">
        Trạm Review - Đánh Giá Sản Phẩm
    </h1>

    <!-- PHẦN NỔI BẬT -->
    <section id="featured-section" class="row mt-2" aria-label="Bài viết nổi bật">
        <section class="col-lg-8 col-md-12">
            <div class="featured-title d-flex align-items-center pb-2">
                <h2 class="fs-2 text-uppercase fw-bold me-4" itemprop="name">Nổi Bật</h2>
                <div class="line"></div>
            </div>

            <!-- Bài viết nổi bật lớn -->
            @if ($featured_posts->isNotEmpty())
                <article class="featured-post mb-4" itemscope itemtype="https://schema.org/Article">
                    <a href="{{ route('user.post.show', $featured_posts[0]->slug) }}" class="text-decoration-none"
                        itemprop="url">
                        <img src="{{ asset('storage/' . $featured_posts[0]->thumbnail) }}"
                            alt="{{ $featured_posts[0]->title }}" class="rounded-2 object-fit-fill img-fluid post-img-hover"
                            itemprop="image" width="864" height="486">
                    </a>

                    <div class="post-info mt-2">
                        <a href="{{ route('user.author.show', $featured_posts[0]->admin->id) }}"
                            class="text-decoration-none author text-muted" itemprop="author"
                            aria-label="Tác giả: {{ $featured_posts[0]->admin->nickname }}">
                            <span class="author"><i class="bi bi-person me-1"></i>
                                {{ $featured_posts[0]->admin->nickname }}</span>
                        </a>
                        <h3 class="fs-4 m-0 post-title my-2" itemprop="headline">
                            <a href="{{ route('user.post.show', $featured_posts[0]->slug) }}"
                                class="text-decoration-none text-black">{{ $featured_posts[0]->title }}</a>
                        </h3>
                        <div class="post-meta d-flex gap-3">
                            <a href="{{ route('user.category.show', $featured_posts[0]->category->slug) }}"
                                class="text-decoration-none d-flex category" itemprop="genre"
                                aria-label="Danh mục: {{ $featured_posts[0]->category->name }}">
                                <i class="bi bi-tags me-1"></i> <span
                                    class="category">{{ $featured_posts[0]->category->name }}</span>
                            </a>
                            <time class="date d-flex" itemprop="datePublished"
                                datetime="{{ $featured_posts[0]->created_at->toIso8601String() }}">
                                <i class="bi bi-calendar-heart me-1"></i>
                                {{ $featured_posts[0]->created_at->translatedFormat('d F, Y') }}
                            </time>
                        </div>
                    </div>
                </article>
                <!-- Danh sách bài viết nhỏ -->
                <section class="row featured-list d-flex">
                    @foreach ($featured_posts->slice(1, 3) as $post)
                        <article class="small-featured-post col-md-6" itemscope itemtype="https://schema.org/Article">
                            <a href="{{ route('user.post.show', $post->slug) }}" class="text-decoration-none"
                                itemprop="url">
                                <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                    class="rounded-2 object-fit-fill img-fluid post-img-hover" itemprop="image"
                                    loading="lazy" width="416" height="234">
                            </a>
                            <div class="post-info mt-2">
                                <a href="{{ route('user.author.show', $post->admin->id) }}"
                                    class="text-decoration-none author text-muted" itemprop="author"
                                    aria-label="Tác giả: {{ $post->admin->nickname }}">
                                    <span class="author"><i class="bi bi-person me-1"></i>
                                        {{ $post->admin->nickname }}</span>
                                </a>
                                <h3 class="fs-5 m-0 post-title my-2" itemprop="headline">
                                    <a href="{{ route('user.post.show', $post->slug) }}"
                                        class="text-decoration-none text-black">{{ $post->title }}</a>
                                </h3>
                                <div class="post-meta d-flex gap-3">
                                    <a href="{{ route('user.category.show', $post->category->slug) }}"
                                        class="text-decoration-none d-flex category" itemprop="genre"
                                        aria-label="Danh mục: {{ $post->category->name }}">
                                        <i class="bi bi-tags me-1"></i> <span
                                            class="category">{{ $post->category->name }}</span>
                                    </a>
                                    <time class="date d-flex" itemprop="datePublished"
                                        datetime="{{ $post->created_at->toIso8601String() }}">
                                        <i class="bi bi-calendar-heart me-1"></i>
                                        {{ $post->created_at->translatedFormat('d F, Y') }}
                                    </time>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </section>
            @endif
        </section>

        <!-- PHẦN BÀI VIẾT MỚI NHẤT -->
        <aside class="col-lg-4 col-md-12 latest-posts mt-4 mt-lg-0" aria-label="Bài viết mới nhất">
            <div class="title-bar d-flex align-items-center pb-2">
                <h2 class="fs-2 text-uppercase fw-bold me-4" itemprop="name">Mới nhất</h2>
                <div class="line"></div>
                <a href="{{ route('user.latestPosts') }}" class="see-more text-decoration-none ms-4" itemprop="url">Xem
                    thêm</a>
            </div>
            <ul class="list-unstyled d-none d-md-block">
                @foreach ($latest_posts as $post)
                    <li class="latest-post d-flex row" itemscope itemtype="https://schema.org/Article">
                        <!-- Ảnh bài viết -->
                        <a href="{{ route('user.post.show', $post->slug) }}" class="text-decoration-none col-4"
                            itemprop="url">

                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                class="rounded-2 object-fit-fill img-fluid post-img-hover" itemprop="image"
                                loading="lazy" width="192" height="108">
                        </a>

                        <!-- Nội dung bài viết -->
                        <div class="post-info d-flex flex-column justify-content-start col-8 p-0">
                            <h3 class="mb-2 fs-6 post-title fw-medium" itemprop="headline">
                                <a href="{{ route('user.post.show', $post->slug) }}"
                                    class="text-decoration-none text-black">{{ $post->title }}</a>
                            </h3>
                            <div class="post-meta d-flex fs-6 row">
                                <a href="{{ route('user.category.show', $post->category->slug) }}"
                                    class="text-decoration-none d-flex category col-md-6 col-12 pe-0" itemprop="genre"
                                    aria-label="Danh mục: {{ $post->category->name }}">
                                    <i class="bi bi-tags me-1"></i> <span
                                        class="category">{{ $post->category->name }}</span>
                                </a>
                                <time class="date d-flex col-md-6 col-12 p-md-0" itemprop="datePublished"
                                    datetime="{{ $post->created_at->toIso8601String() }}">
                                    <i class="bi bi-calendar-heart me-1"></i>
                                    {{ $post->created_at->translatedFormat('d F, Y') }}
                                </time>
                            </div>
                        </div>
                    </li>
                    <li class="row">
                        <div class="line my-3 col-12"></div>
                    </li>
                @endforeach
            </ul>

            <section class="row d-flex d-block d-md-none">
                @foreach ($latest_posts as $post)
                    <article class="col-md-6" itemscope itemtype="https://schema.org/Article">
                        <a href="{{ route('user.post.show', $post->slug) }}" class="text-decoration-none"
                            itemprop="url">
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}"
                                class="rounded-2 object-fit-fill img-fluid post-img-hover" itemprop="image"
                                loading="lazy" width="416" height="234">
                        </a>
                        <div class="post-info mt-2">
                            <a href="{{ route('user.author.show', $post->admin->id) }}"
                                class="text-decoration-none author text-muted" itemprop="author"
                                aria-label="Tác giả: {{ $post->admin->nickname }}">
                                <span class="author"><i class="bi bi-person me-1"></i>
                                    {{ $post->admin->nickname }}</span>
                            </a>
                            <h3 class="fs-5 m-0 post-title my-2" itemprop="headline">
                                <a href="{{ route('user.post.show', $post->slug) }}"
                                    class="text-decoration-none text-black">{{ $post->title }}</a>
                            </h3>
                            <div class="post-meta d-flex gap-3">
                                <a href="{{ route('user.category.show', $post->category->slug) }}"
                                    class="text-decoration-none d-flex category" itemprop="genre"
                                    aria-label="Danh mục: {{ $post->category->name }}">
                                    <i class="bi bi-tags me-1"></i> <span
                                        class="category">{{ $post->category->name }}</span>
                                </a>
                                <time class="date d-flex" itemprop="datePublished"
                                    datetime="{{ $post->created_at->toIso8601String() }}">
                                    <i class="bi bi-calendar-heart me-1"></i>
                                    {{ $post->created_at->translatedFormat('d F, Y') }}
                                </time>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        </aside>
    </section>

    <section class="row mt-4 category-section">
        @foreach ($categoriess as $category)
            @if ($category->posts->isNotEmpty())
                <div class="title-bar d-flex align-items-center mb-3">
                    <h2 class="fs-2 text-uppercase fw-bold me-4" itemprop="name">{{ $category->name }}</h2>
                    <div class="line"></div>
                    <a href="{{ route('user.category.show', $category->slug) }}"
                        class="see-more text-decoration-none ms-4" itemprop="url">Xem thêm</a>
                </div>

                <article class="col-lg-8 col-md-12" itemscope itemtype="https://schema.org/Article">
                    @if ($category->posts->isNotEmpty())
                        <div class="category-post mb-4">

                            <a href="{{ route('user.post.show', $category->posts->first()->slug) }}"
                                class="text-decoration-none" itemprop="url">
                                <img src="{{ asset('storage/' . $category->posts->first()->thumbnail) }}"
                                    alt="{{ $category->posts->first()->title }}"
                                    class="rounded-2 object-fit-fill img-fluid post-img-hover" itemprop="image"
                                    loading="lazy" width="864" height="486">
                            </a>

                            <div class="post-info mt-2">

                                <a href="{{ route('user.author.show', $category->posts->first()->admin->id) }}"
                                    class="text-decoration-none author text-muted" itemprop="author"
                                    aria-label="Tác giả: {{ $category->posts->first()->admin->nickname }}">
                                    <span class="author"><i
                                            class="bi bi-person me-1"></i>{{ $category->posts->first()->admin->nickname }}</span>
                                </a>
                                <h3 class="fs-4 m-0 post-title my-2" itemprop="headline">
                                    <a href="{{ route('user.post.show', $category->posts->first()->slug) }}"
                                        class="text-decoration-none text-black">{{ $category->posts->first()->title }}</a>
                                </h3>
                                <div class="post-meta d-flex gap-3">
                                    <a href="{{ route('user.category.show', $category->slug) }}"
                                        class="text-decoration-none d-flex category" itemprop="genre"
                                        aria-label="Danh mục: {{ $category->name }}">
                                        <i class="bi bi-tags me-1"></i> <span
                                            class="category">{{ $category->name }}</span>
                                    </a>
                                    <time class="date d-flex" itemprop="datePublished"
                                        datetime="{{ $category->posts->first()->created_at->toIso8601String() }}">
                                        <i class="bi bi-calendar-heart me-1"></i>
                                        {{ $category->posts->first()->created_at->translatedFormat('d F, Y') }}
                                    </time>
                                </div>
                            </div>
                        </div>
                    @endif
                </article>

                <!-- PHẦN BÀI VIẾT MỚI NHẤT -->
                <aside class="col-lg-4 col-md-12 mt-4 mt-lg-0 latest-posts">
                    <ul class="list-unstyled d-none d-md-block">
                        @foreach ($category->posts->slice(1, 5) as $latestPost)
                            <li class="latest-post d-flex row" itemscope itemtype="https://schema.org/Article">
                                <!-- Ảnh bài viết -->
                                <a href="{{ route('user.post.show', $latestPost->slug) }}"
                                    class="text-decoration-none col-4" itemprop="url">

                                    <img src="{{ asset('storage/' . $latestPost->thumbnail) }}"
                                        alt="{{ $latestPost->title }}"
                                        class="rounded-2 object-fit-fill img-fluid post-img-hover" itemprop="image"
                                        loading="lazy" width="192" height="108">
                                </a>

                                <!-- Nội dung bài viết -->
                                <div class="post-info d-flex flex-column justify-content-start col-8 p-0">
                                    <h3 class="mb-2 fs-6 post-title fw-medium" itemprop="headline">
                                        <a href="{{ route('user.post.show', $latestPost->slug) }}"
                                            class="text-decoration-none text-black">{{ $latestPost->title }}</a>
                                    </h3>
                                    <div class="post-meta d-flex fs-6 row">
                                        <a href="{{ route('user.category.show', $latestPost->category->slug) }}"
                                            class="text-decoration-none d-flex category col-md-6 col-12 pe-0"
                                            itemprop="genre" aria-label="Danh mục: {{ $latestPost->category->name }}">
                                            <i class="bi bi-tags me-1"></i> <span
                                                class="category">{{ $latestPost->category->name }}</span>
                                        </a>
                                        <time class="date d-flex col-md-6 col-12 p-md-0" itemprop="datePublished"
                                            datetime="{{ $latestPost->created_at->toIso8601String() }}">
                                            <i class="bi bi-calendar-heart me-1"></i>
                                            {{ $latestPost->created_at->translatedFormat('d F, Y') }}
                                        </time>
                                    </div>
                                </div>
                            </li>
                            <li class="row">
                                <div class="line my-3 col-12"></div>
                            </li>
                        @endforeach
                    </ul>

                    <section class="row d-flex d-block d-md-none">
                        @foreach ($category->posts->slice(1, 5) as $latestPost)
                            <article class="col-md-12" itemscope itemtype="https://schema.org/Article">
                                <a href="{{ route('user.post.show', $latestPost->slug) }}" class="text-decoration-none"
                                    itemprop="url">
                                    <img src="{{ asset('storage/' . $latestPost->thumbnail) }}"
                                        alt="{{ $latestPost->title }}"
                                        class="rounded-2 object-fit-fill img-fluid post-img-hover" itemprop="image"
                                        loading="lazy" width="416" height="234">
                                </a>
                                <div class="post-info mt-2">
                                    <a href="{{ route('user.author.show', $latestPost->admin->id) }}"
                                        class="text-decoration-none author text-muted" itemprop="author"
                                        aria-label="Tác giả: {{ $latestPost->admin->nickname }}">
                                        <span class="author"><i class="bi bi-person me-1"></i>
                                            {{ $latestPost->admin->nickname }}</span>
                                    </a>
                                    <h3 class="fs-5 m-0 post-title my-2" itemprop="headline">
                                        <a href="{{ route('user.post.show', $latestPost->slug) }}"
                                            class="text-decoration-none text-black">{{ $latestPost->title }}</a>
                                    </h3>
                                    <div class="post-meta d-flex gap-3">
                                        <a href="{{ route('user.category.show', $latestPost->category->slug) }}"
                                            class="text-decoration-none d-flex category" itemprop="genre"
                                            aria-label="Danh mục: {{ $latestPost->category->name }}">
                                            <i class="bi bi-tags me-1"></i> <span
                                                class="category">{{ $latestPost->category->name }}</span>
                                        </a>
                                        <time class="date d-flex" itemprop="datePublished"
                                            datetime="{{ $latestPost->created_at->toIso8601String() }}">
                                            <i class="bi bi-calendar-heart me-1"></i>
                                            {{ $latestPost->created_at->translatedFormat('d F, Y') }}
                                        </time>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>
                </aside>
            @endif
        @endforeach
    </section>
@endsection

