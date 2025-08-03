@extends('layouts.app')

@push('seo')
    <!-- SEO Meta Tags -->
    {!! seo($category) !!}

    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('user.category.show', ['slug' => $category->slug]) }}">

    <meta name="description"
        content="Xem các bài viết mới nhất và nổi bật nhất trong thể loại '{{ $category->name }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ. Khám phá ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Bài viết trong thể loại {{ $category->name }} - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Bài viết trong thể loại {{ $category->name }} - Trạm Review">
    <meta property="og:description"
        content="Xem các bài viết mới nhất và nổi bật nhất trong thể loại '{{ $category->name }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ. Khám phá ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('user.category.show', ['slug' => $category->slug]) }}">
    <meta property="og:type" content="website">

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Bài viết trong thể loại {{ $category->name }} - Trạm Review">
    <meta name="twitter:description"
        content="Xem các bài viết mới nhất và nổi bật nhất trong thể loại '{{ $category->name }}' tại Trạm Review. Cập nhật tin tức nhanh chóng, chính xác và đầy đủ. Khám phá ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('user.category.show', ['slug' => $category->slug]) }}">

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
                    <span class="fs-6" itemprop="name">{{ $category->name }}</span>
                </li>
            </ol>
        </nav>

        <div class="category-header d-flex align-items-center mb-1">
            <h1 class="fs-3 category-title text-uppercase fw-bold m-0" itemprop="headline">{{ $category->name }}</h1>

            <!-- Liên kết "Mới nhất" và "Xem nhiều nhất" căn phải -->
            <div class="ms-auto fs-6">
                <a href="{{ route('user.category.show', ['slug' => $category->slug, 'sap-xep' => 'moi-nhat']) }}"
                    class="ms-lg-3 me-lg-3 ms-2 me-2 text-decoration-none category-link"
                    aria-label="Xem bài viết mới nhất">Mới nhất</a>

                <a href="{{ route('user.category.show', ['slug' => $category->slug, 'sap-xep' => 'xem-nhieu-nhat']) }}"
                    class="text-decoration-none category-link" aria-label="Xem bài viết xem nhiều nhất">Xem nhiều
                    nhất</a>
            </div>
        </div>

        <div class="line"></div>

        <!-- Kiểm tra nếu không có bài viết -->
        @if ($posts->isEmpty())
            <div class="text-center py-5">
                <h3>Chưa có dữ liệu</h3>
                <p>Hiện tại không có bài viết nào trong thể loại này. Hãy quay lại sau.</p>
            </div>
        @else
            <section class="category-content row mt-4">

                @foreach ($posts as $post)
                    <!-- Lấy 4 bài viết đầu tiên -->
                    <article class="post col-lg-4 col-md-6 col-12 mb-3" itemscope itemtype="https://schema.org/Article">
                        <a href="{{ route('user.post.show', $post->slug) }}" itemprop="url">
                            <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="{{ $post->title }}" width="416"
                                height="234" class="rounded-2 img-fluid post-img-hover" itemprop="image" />
                        </a>
                        <div class="post-info mt-2">
                            <a href="{{ route('user.author.show', ['id' => $post->admin->id]) }}"
                                class="text-decoration-none author text-muted"
                                aria-label="Tác giả: {{ $post->admin->nickname }}" itemprop="author">
                                <span class="author"><i class="bi bi-person me-1"></i>{{ $post->admin->nickname }}</span>
                            </a>
                            <h2 class="fs-5 m-0 post-title my-2" itemprop="headline">
                                <a href="{{ route('user.post.show', $post->slug) }}"
                                    class="text-decoration-none text-black">{{ $post->title }}</a>
                            </h2>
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

        <!-- Phân trang -->
        <div class="d-flex justify-content-center mt-4">
            {{ $posts->onEachSide(1)->links() }}
        </div>
    </section>
@endsection
