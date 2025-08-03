@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('profile.changePass.form') }}">

    <meta name="description"
        content="Trang đổi mật khẩu của bạn tại Trạm Review. Cập nhật mật khẩu mới để bảo vệ tài khoản của bạn an toàn hơn. Hãy đổi mật khẩu ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Đổi Mật Khẩu - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Đổi Mật Khẩu - Trạm Review">
    <meta property="og:description"
        content="Trang đổi mật khẩu của bạn tại Trạm Review. Cập nhật mật khẩu mới để bảo vệ tài khoản của bạn an toàn hơn. Hãy đổi mật khẩu ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('profile.changePass.form') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Đổi Mật Khẩu - Trạm Review">
    <meta name="twitter:description"
        content="Trang đổi mật khẩu của bạn tại Trạm Review. Cập nhật mật khẩu mới để bảo vệ tài khoản của bạn an toàn hơn. Hãy đổi mật khẩu ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('profile.changePass.form') }}">

    <!-- Schema Markup: JSON-LD for Change Password Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebPage",
            "name": "Đổi Mật Khẩu - Trạm Review",
            "description": "Trang đổi mật khẩu của bạn tại Trạm Review. Cập nhật mật khẩu mới để bảo vệ tài khoản của bạn an toàn hơn. Hãy đổi mật khẩu ngay hôm nay!",
            "url": "{{ route('profile.changePass.form') }}",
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
        <section id="profile" class="profile col-12">
            <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="#" class="text-decoration-none text-black fs-6">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Đổi Mật Khẩu</span>
                    </li>
                </ol>
            </nav>

            <div class="row">
                <!-- Bên trái: Menu cá nhân -->
                @include('layouts.profile-aside')

                <!-- Bên phải: Đổi mật khẩu -->
                <section class="col-lg-8 col-md-7 col-12">
                    <div class="card shadow-sm p-4">
                        <h1 class="m-0 text-primary fs-2">Đổi Mật Khẩu</h1>
                        <hr>
                        <form action="{{ route('profile.changePass') }}" method="post">
                            @csrf

                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" id="current_password" 
                                    class="form-control" 
                                    placeholder="Nhập mật khẩu hiện tại" required />

                                @error('current_password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">Mật khẩu mới</label>
                                <input type="password" name="new_password" id="new_password" 
                                    class="form-control" 
                                    placeholder="Nhập mật khẩu mới" required />

                                @error('new_password')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
                                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                    class="form-control"
                                    placeholder="Nhập lại mật khẩu mới" required />

                                @error('new_password_confirmation')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-primary btn-hover">
                                    Đổi Mật Khẩu
                                </button>
                            </div>
                        </form>
                    </div>
                </section>
            </div>
        </section>
    </section>
@endsection

@push('notify')
    @notifyCss
@endpush

@push('css')
    <link rel="stylesheet" href="{{ asset('frontend/css/profile.css') }}" />
@endpush
