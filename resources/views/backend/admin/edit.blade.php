@extends('layouts.admin')

@section('title', 'Dashboard - Sửa quản trị viên')


@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold d-flex justify-content-between align-items-center">
                <h5 class="m-0 py-2">Sửa quản trị viên</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.update', $admin->id) }}">
                    <div class="row">
                        @csrf
                        @method('put')
                        <div class="col-6 d-flex flex-column justify-content-center align-items-center mb-4">
                            <div id="avatarContainer" class="mb-2 text-center">
                                <img id="avatarImage"
                                    src="{{ $admin->avatar ? asset('storage/' . $admin->avatar) : asset('storage/avatars/user.jpg') }}"
                                    alt="Avatar" class="img-thumbnail" />
                                <input type="file" id="fileInput" accept="image/png, image/jpg, image/jpeg" hidden />
                            </div>
                            <button id="changeAvatar" type="button" class="btn btn-primary btn-hover">Chọn ảnh</button>
                        </div>

                        <!-- Personal Information -->
                        <div class="col-6 mb-3">
                            <div class="mb-3">
                                <label class="form-label" for="name">Họ và tên</label>
                                <input type="text" class="form-control" name="name" id="name"
                                    value="{{ old('name', $admin->name) }}" />
                                @error('name')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="username">Tên người dùng</label>
                                <input type="text" class="form-control" name="username" id="username"
                                    value="{{ old('username', $admin->username) }}" readonly />
                                @error('username')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="nickname">Biệt danh</label>
                                <input type="text" class="form-control" name="nickname" id="nickname"
                                    value="{{ old('nickname', $admin->nickname) }}" />
                                @error('nickname')
                                    <div class="text-danger">{!! $message !!}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control" name="email" id="email"
                                        value="{{ old('email', $admin->email) }}" />
                                    @error('email')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="date_of_birth">Ngày sinh</label>
                                    <input type="date" class="form-control" name="date_of_birth" id="date_of_birth"
                                        value="{{ old('date_of_birth', $admin->date_of_birth) }}" />
                                    @error('date_of_birth')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <div class="col-12 mb-3">
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label" for="gender">Giới tính</label>
                                    <select class="form-control" id="gender" name="gender">
                                        <option value="male" {{ $admin->gender == 'male' ? 'selected' : '' }}>Nam</option>
                                        <option value="female" {{ $admin->gender == 'female' ? 'selected' : '' }}>Nữ
                                        </option>
                                        <option value="other" {{ $admin->gender == 'other' ? 'selected' : '' }}>Khác
                                        </option>
                                    </select>
                                    @error('gender')
                                        <div class="text-danger">{!! $message !!}</div>
                                    @enderror
                                </div>

                                <div class="col-6">
                                    <div>
                                        <label class="form-label" for="address">Địa chỉ</label>
                                        <input type="text" class="form-control" name="address" id="address"
                                            value="{{ old('address', $admin->address) }}" />
                                        @error('address')
                                            <div class="text-danger">{!! $message !!}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label" for="role">Chức vụ</label>
                            <select class="js-example-basic-multiple form-select" name="roles[]" multiple="multiple"
                                id="role">
                                <option value="">Chọn vai trò</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}"
                                        {{ $admin->roles->contains($role->id) ? 'selected' : '' }}>{{ $role->name }}
                                        {{-- {{ in_array($role->id, old('roles', ['admin'])) ? 'selected' : '' }}>{{ $role->name }} --}}
                                    </option>
                                @endforeach
                            </select>
                            @error('roles')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        <!-- Additional Fields -->
                        <div class="col-12 mb-3">
                            <label class="form-label" for="slogan">Slogan</label>
                            <input type="text" class="form-control" placeholder="Nhập slogan cá nhân" name="slogan"
                                id="slogan" value="{{ old('slogan', $admin->slogan) }}" />
                            @error('slogan')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label" for="short_description">Mô tả ngắn</label>
                            <textarea class="form-control" name="short_description" id="short_description"
                                placeholder="Giới thiệu ngắn về bản thân">{{ old('short_description', $admin->short_description) }}</textarea>
                            @error('short_description')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label" for="detailed_description">Mô tả chi tiết</label>
                            <textarea class="form-control" name="detailed_description" id="detailed_description"
                                placeholder="Mô tả chi tiết về bản thân...">{{ old('detailed_description', $admin->detailed_description) }}</textarea>
                            @error('detailed_description')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        @if (!is_null($socials) && $socials->isNotEmpty())
                            <div class="col-12">
                                <label class="form-label">Mạng xã hội</label>
                                @foreach ($socials as $social)
                                    @php
                                        // Tìm kiếm socialLink tương ứng với social hiện tại
                                        $socialLink = $socialLinks->where('social_type_id', $social->id)->first();
                                    @endphp

                                    <div class="row align-items-center mb-3">
                                        <div class="col-1">
                                            <label>{{ $social->name }}:</label>
                                        </div>
                                        <div class="col-3">
                                            <input type="text" class="form-control"
                                                name="socials[{{ $social->id }}][name]" placeholder="Tên hiển thị"
                                                value="  {{ $socialLink->name ?? '' }}" />
                                        </div>
                                        <div class="col-8">
                                            <input type="url" class="form-control"
                                                name="socials[{{ $social->id }}][url]"
                                                placeholder="Nhập đường dẫn {{ $social->name }}"
                                                value="{{ $socialLink->url ?? '' }}" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        <!-- Action Button -->
                        <div class="text-center mt-3">
                            <button type="submit" class="btn btn-primary btn-hover">
                                Cập nhật thông tin
                            </button>
                        </div>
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.js-example-basic-multiple').select2({
                placeholder: "Chọn vai trò",
            });
        });
    </script>
    <script>
        $(document).ready(function() {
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
                                    url: "{{ route('admin.profile.updateAvatar') }}", // Laravel Route xử lý ảnh
                                    type: "POST",
                                    data: {
                                        _token: "{{ csrf_token() }}",
                                        avatar: croppedImage
                                    },
                                    success: function(response) {
                                        // console.log(response);
                                        if (response.status === "success") {
                                            var avatar_url = response.avatar_url
                                            console.log(response.status);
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
