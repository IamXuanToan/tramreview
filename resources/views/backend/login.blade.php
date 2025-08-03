<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.ico') }}" type="image/svg+xml" />
    @notifyCss
    <!-- Stylesheets -->
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}" as="style" />
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />

    <link rel="stylesheet" href="{{ asset('frontend/css/login.css') }}" />

    <title>Trang đăng nhập admin</title>
</head>

<body>
    <main class="container">
        <section class="row">
            <section id="form" class="form col-12">
                <img src="{{ asset('watermark.png') }}" alt="logo hệ thống" loading="lazy"
                    class="col-4 d-block mx-auto img-fluid m-5" width="200" height="200" />
                <article class="col-lg-5 col-md-12 m-auto border rounded-3 p-4">
                    <form action="{{ route('admin.login.process') }}" method="post">
                        @csrf
                        <h1 class="text-center title-form mb-3 text-primary fw-bold">Đăng Nhập Hệ Thống</h1>
                        @if (session('code') == 'success')
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {!! session('message') !!}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"
                                    aria-label="Close"></button>

                            </div>
                        @endif
                        <div class="mb-3 form-group">
                            <label for="username" class="form-label">Tên đăng nhập</label>
                            <input type="text" class="form-control" id="username" name="username"
                                placeholder="Nhập tên đăng nhập của bạn" value="{{ old('username') }}" />
                            @error('username')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>
                        <div class="mb-2">
                            <label for="password" class="form-label">Mật Khẩu</label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Nhập mật khẩu của bạn" />
                            @error('password')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>
                        @error('throttle')
                            <div class="text-danger mb-2">{!! $message !!}</div>
                        @enderror

                        <button type="submit" class="btn btn-primary w-100 btn-hover">
                            <span>Đăng Nhập</span>
                        </button>
                    </form>
                </article>
            </section>
        </section>
    </main>
    <x-notify::notify />
    @notifyJs
</body>

</html>
