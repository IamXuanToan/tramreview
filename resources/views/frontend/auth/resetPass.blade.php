@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('resetPass.form') }}">

    <meta name="description"
        content="Trang đặt lại mật khẩu của bạn tại Trạm Review. Nếu bạn đã yêu cầu thay đổi mật khẩu, hãy nhập mật khẩu mới để tiếp tục sử dụng tài khoản của bạn.">
    <meta name="author" content="Trạm Review">
    <title>Đặt Lại Mật Khẩu - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Đặt Lại Mật Khẩu - Trạm Review">
    <meta property="og:description"
        content="Trang đặt lại mật khẩu của bạn tại Trạm Review. Nếu bạn đã yêu cầu thay đổi mật khẩu, hãy nhập mật khẩu mới để tiếp tục sử dụng tài khoản của bạn.">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('resetPass.form') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Đặt Lại Mật Khẩu - Trạm Review">
    <meta name="twitter:description"
        content="Trang đặt lại mật khẩu của bạn tại Trạm Review. Nếu bạn đã yêu cầu thay đổi mật khẩu, hãy nhập mật khẩu mới để tiếp tục sử dụng tài khoản của bạn.">

    <link rel="alternate" hreflang="vi" href="{{ route('resetPass.form') }}">

    <!-- Schema Markup: JSON-LD for Reset Password Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Đặt Lại Mật Khẩu - Trạm Review",
            "description": "Trang đặt lại mật khẩu của bạn tại Trạm Review. Nếu bạn đã yêu cầu thay đổi mật khẩu, hãy nhập mật khẩu mới để tiếp tục sử dụng tài khoản của bạn.",
            "url": "{{ route('resetPass.form') }}",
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
                        <span class="fs-6">Trang đặt lại mật khẩu</span>
                    </li>
                </ol>
            </nav>

            <article class="col-lg-5 col-md-12 mx-auto border rounded-3 p-4">
                <form action="{{ route('resetPass.process', ['token' => request('token'), 'email' => request('email')]) }}"
                    method="post">
                    @csrf
                    <h1 class="text-center title-form mb-3 text-primary fw-bold">Đặt lại mặt khẩu</h1>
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
                    <div class="mb-3">
                        <label for="new-password" class="form-label">Mật khẩu mới</label>
                        <input type="password" class="form-control" id="new-password" name="password"
                            placeholder="Nhập mật khẩu mới của bạn" required />
                        @error('password')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Xác nhận mật khẩu mới -->
                    <div class="mb-3">
                        <label for="confirm-password" class="form-label">Xác nhận mật khẩu</label>
                        <input type="password" class="form-control" id="confirm-password" name="password_confirmation"
                            placeholder="Nhập lại mật khẩu mới" required />
                        @error('password_confirmation')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <!-- Nút Gửi Yêu Cầu -->
                    <button type="submit" class="btn btn-primary fw-bold p-2 w-100 btn-hover">
                        <span>Đặt lại mật khẩu</span>
                    </button>

                    <span class="d-block text-center mt-3">
                        <a href="{{ route('login.form') }}" class="text-decoration-none">Quay lại trang đăng nhập</a>
                    </span>
                </form>
            </article>
        </section>
    </section>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}" />
@endpush
