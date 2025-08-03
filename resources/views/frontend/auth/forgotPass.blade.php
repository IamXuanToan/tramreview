@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('forgotPass.form') }}">

    <meta name="description"
        content="Trang quên mật khẩu tại Trạm Review. Nếu bạn đã quên mật khẩu, hãy cung cấp email của bạn để nhận hướng dẫn khôi phục mật khẩu và tiếp tục sử dụng tài khoản.">
    <meta name="author" content="Trạm Review">
    <title>Quên Mật Khẩu - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Quên Mật Khẩu - Trạm Review">
    <meta property="og:description"
        content="Trang quên mật khẩu tại Trạm Review. Nếu bạn đã quên mật khẩu, hãy cung cấp email của bạn để nhận hướng dẫn khôi phục mật khẩu và tiếp tục sử dụng tài khoản.">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('forgotPass.form') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Quên Mật Khẩu - Trạm Review">
    <meta name="twitter:description"
        content="Trang quên mật khẩu tại Trạm Review. Nếu bạn đã quên mật khẩu, hãy cung cấp email của bạn để nhận hướng dẫn khôi phục mật khẩu và tiếp tục sử dụng tài khoản.">

    <link rel="alternate" hreflang="vi" href="{{ route('forgotPass.form') }}">

    <!-- Schema Markup: JSON-LD for Forgot Password Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Quên Mật Khẩu - Trạm Review",
            "description": "Trang quên mật khẩu tại Trạm Review. Nếu bạn đã quên mật khẩu, hãy cung cấp email của bạn để nhận hướng dẫn khôi phục mật khẩu và tiếp tục sử dụng tài khoản.",
            "url": "{{ route('forgotPass.form') }}",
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
                        <span class="fs-6">Trang quên mật khẩu</span>
                    </li>
                </ol>
            </nav>

            <article class="col-lg-5 col-md-12 mx-auto border rounded-3 p-4">
                <form action="{{ route('forgotPass.process') }}" method="post">
                    @csrf
                    <h1 class="text-center title-form mb-3 text-primary fw-bold">Quên Mật Khẩu</h1>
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
                    <!-- Email -->
                    <div class="mb-3 form-group">
                        <label for="email" class="form-label">Nhập email của bạn</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="Nhập email để nhận liên kết đặt lại mật khẩu" required />

                        @error('email')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Nút Gửi Yêu Cầu -->
                    <button type="submit" class="btn btn-primary fw-bold p-2 w-100 btn-hover">
                        <span>Gửi Yêu Cầu</span>
                    </button>

                    <span class="d-block text-center mt-3">
                        <a href="{{ route('login.form') }}" class="text-decoration-none">Đăng nhập</a>
                        / <a href="{{ route('register.form') }}" class="text-decoration-none">Đăng ký</a>
                    </span>
                </form>
            </article>
        </section>
    </section>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}" />
@endpush
