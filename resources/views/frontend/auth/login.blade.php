@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('login.form') }}">

    <meta name="description"
        content="Trang đăng nhập vào tài khoản Trạm Review. Nhập thông tin tài khoản của bạn để truy cập các bài viết, thông báo và các chức năng khác. Đăng nhập ngay để tiếp tục sử dụng dịch vụ.">
    <meta name="author" content="Trạm Review">
    <title>Đăng Nhập - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Đăng Nhập - Trạm Review">
    <meta property="og:description"
        content="Trang đăng nhập vào tài khoản Trạm Review. Nhập thông tin tài khoản của bạn để truy cập các bài viết, thông báo và các chức năng khác. Đăng nhập ngay để tiếp tục sử dụng dịch vụ.">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('login.form') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Đăng Nhập - Trạm Review">
    <meta name="twitter:description"
        content="Trang đăng nhập vào tài khoản Trạm Review. Nhập thông tin tài khoản của bạn để truy cập các bài viết, thông báo và các chức năng khác. Đăng nhập ngay để tiếp tục sử dụng dịch vụ.">

    <link rel="alternate" hreflang="vi" href="{{ route('login.form') }}">

    <!-- Schema Markup: JSON-LD for Login Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Đăng Nhập - Trạm Review",
            "description": "Trang đăng nhập vào tài khoản Trạm Review. Nhập thông tin tài khoản của bạn để truy cập các bài viết, thông báo và các chức năng khác. Đăng nhập ngay để tiếp tục sử dụng dịch vụ.",
            "url": "{{ route('login.form') }}",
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
        <section id="form" class="form col-12">
            <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="#" class="text-decoration-none text-black fs-6">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Trang đăng nhập</span>
                    </li>
                </ol>
            </nav>

            <article class="col-lg-5 col-md-12 mx-auto border rounded-3 p-4">
                <form action="{{ route('login.process') }}" method="post">
                    @csrf
                    <h1 class="text-center title-form mb-3 text-primary fw-bold">Đăng Nhập</h1>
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
                    <div class="mb-3 form-group">
                        <label for="login" class="form-label">Tên đăng nhập hoặc Email</label>
                        <input type="text" class="form-control" id="login" name="login"
                            placeholder="Nhập tên đăng nhập hoặc email của bạn" />
                        @error('login')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mật Khẩu</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Nhập mật khẩu của bạn" />
                        @error('password')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <div class="action d-flex justify-content-between align-items-center">
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember" />
                            <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
                        </div>

                        <p class="mt-3">
                            <a href=" {{ route('forgotPass.form') }}" class="text-decoration-none text-primary">Quên mật
                                khẩu?</a>
                        </p>
                    </div>

                    <button type="submit" class="btn btn-primary fw-bold w-100 p-2 btn-hover">
                        <span>Đăng Nhập</span>
                    </button>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="line"></div>
                        <p class="mx-3 m-0">Bạn chưa có tài khoản?</p>
                        <div class="line"></div>
                    </div>
                    <a href="{{ route('register.form') }}" type="button"
                        class="btn btn-danger fw-bold p-2 w-100 btn-hover mt-3">
                        <span>Đăng Ký</span>
                    </a>
                </form>
            </article>
        </section>
    </section>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}" />
@endpush
