@extends('layouts.admin')

@section('title', 'Dashboard - Sửa người dùng')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 py-2">Sửa người dùng</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('user.update', $user->id) }}" method="post">
                    @csrf
                    @method('put')
                    <div class="row mb-3">
                        <div class="col-12 d-flex flex-column justify-content-center align-items-center mb-4">
                            <div id="avatarContainer" class="mb-2 text-center">
                                <img id="avatarImage"
                                    src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('storage/avatars/user.jpg') }}"
                                    alt="Avatar" class="img-thumbnail" />
                                <input type="file" id="fileInput" accept="image/png, image/jpg, image/jpeg" hidden />
                            </div>
                            <button id="changeAvatar" type="button" class="btn btn-primary btn-hover">Chọn ảnh</button>
                        </div>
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
                                <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Nam
                                </option>
                                <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Nữ
                                </option>
                                <option value="other" {{ old('gender', $user->gender) == 'other' ? 'selected' : '' }}>Khác
                                </option>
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

                    <div class="form-group my-3">
                        <!-- Trạng thái -->
                        <label for="status">Trạng thái</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_active" value="active"
                                {{ old('status', $user->status) == 'active' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_active">
                                Hoạt động
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_inactive"
                                value="inactive" {{ old('status', $user->status) == 'inactive' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_inactive">
                                Khóa tạm thời
                            </label>
                        </div>

                        <div class="form-group" id="form_status_inactive">
                            <input class="form-control" type="datetime-local" name="inactive_check_at"
                                id="form_status_inactive"
                                value="{{ old('inactive_check_at', $user->inactive_check_at) }}">
                            @error('inactive_check_at')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_banned"
                                value="banned" {{ old('status', $user->status) == 'banned' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_banned">
                                Khóa tài khoản vĩnh viễn
                            </label>
                        </div>
                    </div>

                    <div class="form-group my-3">
                        <!-- Khóa bình luận -->
                        <label for="comment_status">Khóa bình luận</label>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="comment_status"
                                id="comment_locked_until" value="scheduled"
                                {{ old('comment_status', $user->comment_locked_until) != null ? 'checked' : '' }}>
                            <label class="form-check-label" for="comment_locked_until">
                                Khóa bình luận tạm thời
                            </label>
                        </div>

                        <div class="form-group" id="form_comment_locked_until">
                            <input class="form-control" type="datetime-local" name="comment_locked_until"
                                id="form_comment_locked_until"
                                value="{{ old('comment_locked_until', $user->comment_locked_until) }}">
                            @error('comment_locked_until')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="comment_status" id="is_comment_locked"
                                value="banned"
                                {{ old('comment_status', $user->is_comment_locked) == true ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_comment_locked">
                                Khóa bình luận vĩnh viễn
                            </label>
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
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css"
        integrity="sha512-UtLOu9C7NuThQhuXXrGwx9Jb/z9zPQJctuAgNUBK3Z6kkSYT9wJ+2+dh6klS+TDBCV9kNPBbAxbVD+vCcfGPaA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.2.47/es2015/jodit.min.css"
        integrity="sha512-4n1ZHIw+LCuhnUPRKGYqCzMFW6UQ9Y9+UVBUpaYtmHD1S/MrGMEJyGveB9OrpnMg/aq1nfO8gw6XmHwwjx+/mQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('backend/css/profile.css') }}">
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
    <script src="{{ asset('backend/js/profile.js') }}"></script>
    <script>
        $(document).ready(function() {

            if ($('#status_inactive').prop('checked')) {
                $('#form_status_inactive').stop().slideDown(300);
            } else {
                $('#form_status_inactive').hide();
            }

            $('input[name="status"]').change(function() {
                if ($('#status_inactive').prop('checked')) {
                    $('#form_status_inactive').stop().slideDown(300);
                } else {
                    $('#form_status_inactive').stop().slideUp(300);
                }
            });
            // Kiểm tra trạng thái ban đầu của các checkbox
            toggleCommentStatus();

            // Khi thay đổi checkbox, chỉ cho phép chọn 1 trong 2 checkbox
            $('input[name="comment_status"]').change(function() {
                toggleCommentStatus();
            });

            function toggleCommentStatus() {
                // Nếu "Khóa bình luận tạm thời" được chọn, "Khóa bình luận vĩnh viễn" sẽ bị bỏ chọn
                if ($('#comment_locked_until').prop('checked')) {
                    $('#is_comment_locked').prop('checked', false);
                    $('#form_comment_locked_until').stop().slideDown(300);
                }
                // Nếu "Khóa bình luận vĩnh viễn" được chọn, "Khóa bình luận tạm thời" sẽ bị bỏ chọn
                else if ($('#is_comment_locked').prop('checked')) {
                    $('#comment_locked_until').prop('checked', false);
                    $('#form_comment_locked_until').stop().slideUp(300);
                }
                // Nếu không chọn gì, ẩn tất cả
                else {
                    $('#form_comment_locked_until').stop().slideUp(300);
                }
            }

            //   $(document).ready(function() {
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
                                    url: "{{ route('user.profile.updateAvatar') }}", // Laravel Route xử lý ảnh
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        avatar: croppedImage,
                                        user_id: "{{ $user->id }}",
                                    },
                                    success: function(response) {
                                        console.log(response);
                                        if (response.status == "success") {
                                            var avatar_url = response.avatar_url
                                            // console.log(response.status);
                                            $("#avatarImage").attr("src",
                                                avatar_url); // Cập nhật ảnh mới
                                            Swal.fire("Thành công!",
                                                "Ảnh đại diện đã được cập nhật.",
                                                "success");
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
