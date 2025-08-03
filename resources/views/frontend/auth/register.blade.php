@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('register.form') }}">

    <meta name="description"
        content="Trang đăng ký tài khoản tại Trạm Review. Hãy đăng ký để nhận các bài viết mới nhất, thông báo và các tính năng hấp dẫn khác. Tạo tài khoản ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Đăng Ký - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Đăng Ký - Trạm Review">
    <meta property="og:description"
        content="Trang đăng ký tài khoản tại Trạm Review. Hãy đăng ký để nhận các bài viết mới nhất, thông báo và các tính năng hấp dẫn khác. Tạo tài khoản ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('register.form') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Đăng Ký - Trạm Review">
    <meta name="twitter:description"
        content="Trang đăng ký tài khoản tại Trạm Review. Hãy đăng ký để nhận các bài viết mới nhất, thông báo và các tính năng hấp dẫn khác. Tạo tài khoản ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('register.form') }}">

    <!-- Schema Markup: JSON-LD for Registration Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Đăng Ký - Trạm Review",
            "description": "Trang đăng ký tài khoản tại Trạm Review. Hãy đăng ký để nhận các bài viết mới nhất, thông báo và các tính năng hấp dẫn khác. Tạo tài khoản ngay hôm nay!",
            "url": "{{ route('register.form') }}",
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
        <section id="form" class="col-md-12 col-12">
            <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="#" class="text-decoration-none text-black fs-6">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Trang đăng ký</span>
                    </li>
                </ol>
            </nav>

            <article class="col-lg-5 col-md-12 mx-auto border rounded-3 p-4">
                <form action="{{ route('register.process') }}" method="post">
                    @csrf
                    <h1 class="text-center title-form mb-3 text-primary fw-bold">Đăng Ký</h1>
                    @if (session('code') == 'success')
                        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                            {!! session('message') !!}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('code') == 'error')
                        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                            {!! session('message') !!}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <!-- Họ tên -->
                    <div class="mb-3 form-group">
                        <label for="name" class="form-label">Họ tên</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}"
                            placeholder="Nhập họ tên của bạn" />
                        @error('name')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Tên người dùng -->
                    <div class="mb-3 form-group">
                        <label for="username" class="form-label">Tên người dùng</label>
                        <input type="text" class="form-control" id="username" name="username"
                            value="{{ old('username') }}" placeholder="Nhập tên người dùng của bạn" />
                        @error('username')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3 form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                            placeholder="Nhập email của bạn" />
                        @error('email')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Mật khẩu -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật khẩu</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Nhập mật khẩu của bạn" />
                        @error('password')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Nhập lại mật khẩu -->
                    <div class="mb-3">
                        <label for="confirm-password" class="form-label">Nhập lại mật khẩu</label>
                        <input type="password" class="form-control" id="confirm-password" name="password_confirmation"
                            placeholder="Nhập lại mật khẩu của bạn" />
                        @error('confirm-password')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Nút Đăng Ký -->
                    <button type="submit" class="btn btn-primary fw-bold p-2 w-100 btn-hover">
                        <span>Đăng Ký</span>
                    </button>

                    <!-- Đường phân cách -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="line"></div>
                        <p class="mx-3 m-0">Bạn đã có tài khoản?</p>
                        <div class="line"></div>
                    </div>

                    <!-- Nút Đăng Nhập -->
                    <a href="{{ route('login.form') }}" type="button"
                        class="btn btn-danger fw-bold p-2 w-100 btn-hover mt-3">
                        <span>Đăng Nhập</span>
                    </a>
                </form>
            </article>
        </section>
    </section>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}" />
@endpush
