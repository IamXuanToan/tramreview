<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    {{-- SEO --}}

    @stack('seo')
    <!-- Google tag (gtag.js) -->
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.ico') }}" type="image/svg+xml" />
    @notifyCss
    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.2.0/css/all.css"
    integrity="sha384-hWVjflwFxL6sNzntih27bfxkr27PmbbK/iSvJ+a4+0owXq79v+lsFkW54bOGbiDQ" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Các CSS không quan trọng (trì hoãn) -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">

    @stack('css')

    <!-- Google Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto:ital,wdth,wght@0,75..100,100..900;1,75..100,100..900&display=swap"
        rel="stylesheet">

</head>

<body>
    <div id="wrapper">
        <header id="header" class="container-fluid py-3 px-0 shadow">
            <div class="container d-flex justify-content-between align-items-center">
                <!-- Logo -->
                <div class="logo fs-5">
                    <a href="{{ route('home') }}" class="text-decoration-none" title="Trang chủ Trạm Review">TRẠM
                        REVIEW</a>
                </div>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form action="{{ route('user.search') }}" method="get" class="d-flex justify-content-between"
                        role="search" aria-label="Tìm kiếm sản phẩm">
                        <div class="input-group">
                            <!-- Ô tìm kiếm -->
                            <input type="search" name="q" class="form-control rounded-start-pill"
                                placeholder="Nhập từ khóa tìm kiếm..." aria-label="Tìm kiếm sản phẩm"
                                aria-describedby="search" />

                            <!-- Nút tìm kiếm -->
                            <button class="btn btn-search rounded-end-pill" type="submit" id="search"
                                aria-label="Tìm kiếm">
                                Tìm Kiếm
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Icons: Bookmark & Account -->
                <div class="user-actions d-flex align-items-center gap-3 fs-3">
                    <a href="{{ route('notification.index') }}" class="icon-bell mx-3" aria-label="Thông báo">
                        <i class="bi bi-bell"></i>
                        <span
                            class="bell-count badge bg-custom rounded-circle fs-6">{{ $countNotifications ?? 0 }}</span>
                    </a>
                    <a href="{{ route('bookmark.index') }}" class="icon-bookmark me-3" aria-label="Bài viết đã lưu">
                        <i class="bi bi-bookmark-heart"></i>
                        <span
                            class="bookmark-count badge bg-custom rounded-circle fs-6">{{ $countBookmarks ?? 0 }}</span>
                    </a>
                    @if (auth()->check())
                        <!-- Show avatar image if user is logged in -->
                        <a href="{{ route('profile.index') }}" class="icon-person" aria-label="Tài khoản cá nhân">
                            <img id="avatarImage"
                                src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('storage/avatars/user.jpg') }}"
                                alt="Avatar của người dùng" class="rounded-circle img-fluid border border-2"
                                style="max-width: 35px; max-height: 35px; width: auto; height: auto;" />
                        </a>
                    @else
                        <!-- Show user icon if not logged in -->
                        <a href="{{ route('login.form') }}" class="icon-person" aria-label="Tài khoản cá nhân">
                            <i class="bi bi-person-circle"></i> <!-- Using a user icon for non-logged-in state -->
                        </a>
                    @endif

                    <button class="menu-toggle btn fs-3 p-0" aria-label="Mở menu điều hướng">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav id="menu" class="container mt-3">
                <ul id="main-menu" class="list-unstyled d-flex justify-content-between">
                    <li><a href="{{ route('home') }}" class="text-decoration-none" title="Trang chủ Trạm Review">Trang
                            Chủ</a></li>
                    @foreach ($categories->whereNull('parent_id') as $category)
                        <li>
                            <a href="{{ route('user.category.show', $category->slug) }}" class="text-decoration-none"
                                title="Danh mục: {{ $category->name }}">
                                {{ $category->name }} <!-- Hiển thị tên danh mục chính -->
                                @if ($category->children->isNotEmpty())
                                    <i class="bi bi-caret-down"></i>
                                @endif
                            </a>
                            <!-- Kiểm tra xem danh mục này có danh mục con không -->
                            @if ($category->children->isNotEmpty())
                                <ul class="sub-menu list-unstyled">
                                    @foreach ($category->children as $child)
                                        <li><a href="{{ route('user.category.show', $child->slug) }}"
                                                class="text-decoration-none"
                                                title="Danh mục con: {{ $child->name }}">{{ $child->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
        </header>

        <!-- Mobile Menu -->
        <nav id="menu-responsive" aria-label="Menu điều hướng di động">
            <div id="menu-toggle-close" class="menu-toggle-close d-flex justify-content-evenly align-items-center">
                <div id="search-bar-responsive">
                    <form method="get" action="{{ route('user.search') }}" class="d-flex justify-content-between"
                        role="search" aria-label="Tìm kiếm sản phẩm">
                        <div class="input-group">
                            <!-- Ô tìm kiếm -->
                            <label for="search-query" class="visually-hidden">Nhập từ khóa tìm kiếm</label>
                            <input type="search" id="search-query" name="q"
                                class="form-control rounded-start-pill" placeholder="Nhập từ khóa tìm kiếm..."
                                aria-label="Tìm kiếm sản phẩm" aria-describedby="search" />

                            <!-- Nút tìm kiếm -->
                            <button class="btn btn-search rounded-end-pill" type="submit" id="search"
                                aria-label="Tìm kiếm">
                                Tìm Kiếm
                            </button>
                        </div>
                    </form>
                </div>
                <i class="bi bi-x-circle" aria-label="Đóng tìm kiếm"></i>
            </div>

            <ul class="list-unstyled justify-content-between">
                <li><a href="{{ route('home') }}" class="text-decoration-none fs-5"
                        title="Trang chủ Trạm Review">Trang Chủ</a></li>
                @foreach ($categories->whereNull('parent_id') as $category)
                    @if ($category->children->isEmpty())
                        <li><a href="{{ route('user.category.show', $category->slug) }}"
                                class="text-decoration-none fs-5"
                                title="Danh mục: {{ $category->name }}">{{ $category->name }}</a></li>
                    @else
                        <li class="sub-menu-toggle">
                            <a href="{{ route('user.category.show', $category->slug) }}"
                                class="d-flex justify-content-between align-items-center text-decoration-none fs-5"
                                title="Danh mục: {{ $category->name }}">
                                <span>{{ $category->name }}</span>
                                <i class="bi bi-caret-down ms-2 toggle-caret p-2"></i>
                            </a>

                            <!-- Sub-menu -->
                            @if ($category->children->isNotEmpty())
                                <ul class="sub-menu-responsive list-unstyled" style="display: none;">
                                    @foreach ($category->children as $child)
                                        <li><a href="{{ route('user.category.show', $child->slug) }}"
                                                class="text-decoration-none fs-5"
                                                title="Danh mục con: {{ $child->name }}">{{ $child->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>

        <main class="container mt-lg-3 mt-md-2">
            @yield('content')
        </main>

        <footer class="mt-5 pb-2">
            <section class="container">
                <section class="row">
                    <div class="footer-container d-flex justify-content-between pt-5 col-12 row">
                        <!-- Logo & Giới thiệu -->
                        <section class="footer-section col-lg-6 col-md-12 col-12 pe-lg-5 mb-md-3">
                            <h2 class="footer-logo-text main-color">TRẠM REVIEW</h2>
                            <p class="footer-description">
                                Trạm Review là trang web chuyên đánh giá đa dạng về các lĩnh vực như công nghệ, phim
                                ảnh, đồ gia dụng, du lịch và dịch vụ. Với nội dung khách quan và chi tiết, Trạm
                                Review giúp người dùng có thông tin hữu ích để đưa ra quyết định mua sắm và trải
                                nghiệm dịch vụ tốt hơn.
                            </p>
                        </section>

                        <!-- Về chúng tôi -->
                        <section class="footer-section col-lg-3 col-md-6 col-12 py-lg-0 py-md-0 py-4">
                            <h3 class="fs-3 fw-bold">Về Chúng Tôi</h3>
                            <ul class="list-unstyled">
                                <li>
                                    <a href="{{ route('about-us') }}" class="text-decoration-none d-block p-2 ps-0"
                                        title="Giới thiệu">Giới Thiệu</a>
                                </li>
                                <li>
                                    <a href="{{ route('cookie') }}" class="text-decoration-none d-block p-2 ps-0"
                                        title="Cookie">Cookie</a>
                                </li>
                                <li>
                                    <a href="{{ route('privacy-policy') }}"
                                        class="text-decoration-none d-block p-2 ps-0" title="Chính sách bảo mật">Chính
                                        sách bảo mật</a>
                                </li>
                            </ul>
                        </section>

                        <!-- Thông tin liên hệ -->
                        <section class="footer-section col-lg-3 col-md-6 col-12">
                            <h3 class="fs-3 fw-bold">Thông Tin Liên Hệ</h3>
                            <address>
                                <p class="p-2 m-0">
                                    <a href="mailto:tramreviewofficial@gmail.com" rel="nofollow" class="text-decoration-none"
                                        title="Gửi email">Email:
                                        tramreviewofficial@gmail.com</a>
                                </p>
                                <p class="p-2 m-0">
                                    <a href="https://facebook.com/tramreviewdotvn" target="_blank"
                                        class="text-decoration-none" rel="nofollow" title="Truy cập Fanpage Trạm Review">Fanpage:
                                        Trạm Review</a>
                                </p>
                            </address>
                        </section>
                    </div>
                    <div class="line"></div>
                    <!-- Bản quyền -->
                    <div class="footer-bottom text-center mt-2 col-12">
                        <p class="m-0">&copy; 2025 – All Rights Reserved. Designed and Developed by <a href="{{ route('home') }}" class="main-color fw-bold text-decoration-none pulse-effect">Trạm Review</a>.</p>
                        <p class="m-0">
                            Mọi hình thức sao chép nội dung trên website này mà chưa được sự đồng ý đều là trái
                            phép.
                        </p>
                    </div>
                </section>
            </section>
        </footer>
    </div>

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-ZT137N0GVM"></script>

    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-ZT137N0GVM');
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="{{ asset('frontend/js/responsive.js') }}"></script>
  
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <x-notify::notify />
    @notifyJs
    @stack('js')
</body>

</html>
