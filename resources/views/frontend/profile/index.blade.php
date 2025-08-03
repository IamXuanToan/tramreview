@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('profile.index') }}">

    <meta name="description"
        content="Trang thông tin cá nhân của bạn tại Trạm Review. Cập nhật thông tin tài khoản, mật khẩu và các cài đặt cá nhân khác. Quản lý thông tin tài khoản của bạn ngay hôm nay!">
    <meta name="author" content="Trạm Review">
    <title>Thông Tin Người Dùng - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Thông Tin Người Dùng - Trạm Review">
    <meta property="og:description"
        content="Trang thông tin cá nhân của bạn tại Trạm Review. Cập nhật thông tin tài khoản, mật khẩu và các cài đặt cá nhân khác. Quản lý thông tin tài khoản của bạn ngay hôm nay!">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('profile.index') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Thông Tin Người Dùng - Trạm Review">
    <meta name="twitter:description"
        content="Trang thông tin cá nhân của bạn tại Trạm Review. Cập nhật thông tin tài khoản, mật khẩu và các cài đặt cá nhân khác. Quản lý thông tin tài khoản của bạn ngay hôm nay!">

    <link rel="alternate" hreflang="vi" href="{{ route('profile.index') }}">

    <!-- Schema Markup: JSON-LD for User Profile Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Person",
            "name": "{{ $user->name }}",
            "email": "{{ $user->email }}",
            "url": "{{ route('profile.index') }}",
            "image": "{{ asset('storage/' . ($user->avatar ?? 'avatars/user.jpg')) }}",
            "sameAs": [
                "https://www.facebook.com/{{ $user->username }}",
                "https://twitter.com/{{ $user->username }}"
            ],
            "jobTitle": "User at Trạm Review",
            "worksFor": {
                "@type": "Organization",
                "name": "Trạm Review"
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
                        <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6">Trang chủ</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="fs-6">Thông tin cá nhân</span>
                    </li>
                </ol>
            </nav>

            <div class="row">
                <!-- Bên trái: Menu cá nhân (ẩn trên màn hình nhỏ) -->
                @include('layouts.profile-aside')
                <!-- Bên phải: Thông tin cá nhân -->
                <section class="col-md-8 col-12">
                    <div class="card shadow-sm p-4">
                        <h1 class="m-0 text-primary fs-2">Thông tin cá nhân</h1>
                        <hr>
                        <div class="col-12 d-flex flex-column justify-content-center align-items-center mb-4">
                            <div id="avatarContainer" class="mb-2 text-center">
                                <img id="avatarImage"
                                    src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('storage/avatars/user.jpg') }}"
                                    alt="Avatar" class="img-thumbnail" />
                                <input type="file" id="fileInput" accept="image/png, image/jpg, image/jpeg" hidden />
                            </div>
                            <button id="changeAvatar" type="button" class="btn btn-primary btn-hover">Chọn ảnh</button>
                        </div>
                        <!-- Form thông tin cá nhân -->
                        <form action="{{ route('profile.update') }}" method="post">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Họ và tên</label>
                                    <input type="text" name="name" class="form-control" id="name"
                                        value="{{ old('name', $user->name) }}" />

                                    @error('name')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" name="email" class="form-control" id="email"
                                        value="{{ old('email', $user->email) }}" />

                                    @if (!is_null($user->email) && is_null($user->email_verified_at))
                                        <div class="text-danger">
                                            Bạn chưa xác thực email,
                                            <a href="{{ route('user.verification.send', $user->id) }}">bấm vào đây</a> để
                                            xác thực.
                                        </div>
                                    @endif
                                    @error('email')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="username">Tên người dùng</label>
                                    <input type="text" name="username" class="form-control" id="username"
                                        value="{{ old('username', $user->username) }}" />
                                    @error('username')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="date_of_birth">Ngày sinh</label>
                                    <input type="date" name="date_of_birth" class="form-control" id="date_of_birth"
                                        value="{{ old('date_of_birth', $user->date_of_birth) }}" />
                                    @error('date_of_birth')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="gender">Giới tính</label>
                                    <select name="gender" class="form-control" id="gender">
                                        <option value="male"
                                            {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Nam</option>
                                        <option value="female"
                                            {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Nữ</option>
                                        <option value="other"
                                            {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Khác</option>
                                    </select>

                                    @error('gender')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="address">Địa chỉ</label>
                                    <input type="text" name="address" class="form-control" id="address"
                                        value="{{ old('address', $user->address) }}" />

                                    @error('address')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Nút chỉnh sửa -->
                            <div class="text-center mt-3">
                                <button type="submit" class="btn btn-primary btn-hover">
                                    Cập nhật thông tin
                                </button>
                            </div>
                        </form>

                    </div>
                </section>
            </div>
        </section>
    </section>
@endsection

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css"
        integrity="sha512-UtLOu9C7NuThQhuXXrGwx9Jb/z9zPQJctuAgNUBK3Z6kkSYT9wJ+2+dh6klS+TDBCV9kNPBbAxbVD+vCcfGPaA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/css/profile.css') }}" />
@endpush

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"
        integrity="sha512-JyCZjCOZoyeQZSd5+YEAcFgz2fowJ1F1hyJOXgtKu4llIa0KneLcidn5bwfutiehUTiOuK87A986BZJMko0eWQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"
        integrity="sha256-AlTido85uXPlSyyaZNsjJXeCs07eSv3r43kyCVc8ChI=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.2.47/es2015/jodit.min.js"
        integrity="sha512-2Hj1y9sKG6obQC5XFZBjuWmAYFVE4XFXlGwJjKBYs9FC+Rx6VHNdboF2wIG8QC0GPBwSx5SWKLDYLT3L1l36PA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('backend/js/profile.js') }}"></script>
    <script>
        $(document).ready(function() {
            let cropper;

            // Khi nhấn nút "Chọn ảnh"
            $("#changeAvatar").on("click", function() {
                $("#fileInput").click(); // Mở hộp thoại chọn file
            });

            // Khi người dùng chọn file ảnh
            $("#fileInput").on("change", function(event) {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Tạo một popup SweetAlert2
                        Swal.fire({
                            title: "Chỉnh sửa ảnh",
                            text: "Cắt ảnh của bạn trước khi xác nhận.",
                            html: `
                    <div class="cropper-container">
                        <img id="popupImage" src="${e.target.result}" style="width: 100%;" />
                    </div>
                `,
                            showCancelButton: true,
                            confirmButtonText: "Cắt ảnh",
                            cancelButtonText: "Hủy",
                            allowOutsideClick: false,
                            allowEscapeKey: false,
                            didOpen: () => {
                                // Khởi tạo Cropper.js sau khi SweetAlert2 hiển thị
                                const imageElement = document.getElementById("popupImage");
                                cropper = new Cropper(imageElement, {
                                    aspectRatio: 1, // Tỷ lệ cắt (1:1 cho ảnh vuông)
                                    viewMode: 3, // Chế độ xem
                                    zoom: null,
                                    dragMode: "crop", // Cắt bằng kéo thả
                                    movable: true,
                                    cropBoxMovable: true,
                                    cropBoxResizable: true,
                                    autoCropArea: 1,
                                    ready() {
                                        // Khi ảnh đã sẵn sàng, lấy thông tin khung cắt
                                        const cropBoxData = this.cropper
                                            .getCropBoxData();
                                        const canvasData = this.cropper
                                            .getCanvasData();

                                        // Tính toán vị trí và kích thước khung cắt
                                        const minOffset = 10;
                                        const newWidth = Math.min(cropBoxData.width,
                                            canvasData.width - minOffset * 2);
                                        const newHeight = cropBoxData.height;

                                        const left = (canvasData.width - newWidth) /
                                            2;
                                        const top = (canvasData.height -
                                            newHeight) / 2;

                                        // Cập nhật khung cắt với vị trí và kích thước mới
                                        this.cropper.setCropBoxData({
                                            left: Math.max(left, minOffset),
                                            top: Math.max(top, minOffset),
                                            width: newWidth,
                                            height: newHeight,
                                        });
                                    },
                                });
                            },
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Cắt ảnh
                                const canvas = cropper.getCroppedCanvas({
                                    width: 200, // Chiều rộng ảnh cắt
                                    height: 200, // Chiều cao ảnh cắt
                                });

                                const croppedImage = canvas.toDataURL("image/png");
                                // Cập nhật hình ảnh đại diện bằng dữ liệu từ canvas
                                // Gửi ảnh lên server bằng AJAX
                                $.ajax({
                                    url: "{{ route('profile.updateAvatar') }}", // Laravel Route xử lý ảnh
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        avatar: croppedImage
                                    },
                                    success: function(response) {
                                        // console.log(response);
                                        if (response.status == "success") {
                                            var avatar_url = response.avatar_url
                                            // console.log(response.status);
                                            $("#avatarImage").attr("src",
                                                avatar_url); // Cập nhật ảnh mới
                                            Swal.fire("Thành công!",
                                                "Ảnh đại diện đã được cập nhật.",
                                                "success").then(function() {
                                                // Sau khi thông báo được đóng, reload lại trang
                                                window.location.reload();
                                            });
                                        } else {
                                            Swal.fire("Lỗi!", response.message,
                                                "error");
                                        }
                                    },
                                    error: function() {
                                        Swal.fire("Lỗi!",
                                            "Không thể cập nhật ảnh đại diện.",
                                            "error");
                                    }
                                });

                            }
                        });
                    };
                    reader.readAsDataURL(file); // Đọc file ảnh dưới dạng URL
                }
            });
        });
    </script>
@endpush
