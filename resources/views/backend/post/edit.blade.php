@extends('layouts.admin')

@section('title', 'Dashboard - Sửa bài viết')

@section('content')
    <div id="content" class="container-fluid">
        <div class="card">
            <div class="card-header font-weight-bold">
                Sửa bài viết
            </div>
            <div class="card-body">
                <form action="{{ route('post.update', $post->id) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @if (session('code') == 'success')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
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

                    <div class="form-group mb-3">
                        <label for="title">Tiêu đề bài viết</label>
                        <input class="form-control" type="text" name="title" id="title"
                            value="{{ old('title', $post->title) }}" placeholder="Nhập tiêu đề bài viết (từ 40 - 100 kí tự)"
                            minlength="40" maxlength="100" required>

                        <small id="char-count-title" class="form-text text-muted">0/100 ký tự</small>

                        <!-- Thêm alert để hiển thị lỗi -->
                        <div id="alert-title" class="alert alert-danger mt-2 p-2" style="display: none;"></div>

                        @error('title')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="meta_description">Mô tả ngắn meta</label>
                        <input type="text" class="form-control" name="meta_description" id="meta_description"
                            placeholder="Nhập mô tả ngắn về bài viết (từ 140 - 160 kí tự)"
                            value="{{ old('meta_description', $post->meta_description) }}" minlength="140" maxlength="160"
                            required>

                        <small id="char-count-meta_description" class="form-text text-muted">0/160 ký tự</small>

                        <!-- Thêm alert để hiển thị lỗi -->
                        <div id="alert-meta_description" class="alert alert-danger mt-2 p-2" style="display: none;"></div>

                        @error('meta_description')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="editor_description">Mô tả ngắn</label>
                        <textarea class="form-control" name="short_description" id="editor_description" placeholder="Nhập mô tả ngắn bài viết">{{ old('short_description', $post->short_description) }}</textarea>
                        @error('short_description')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>


                    <div class="form-group mb-3">
                        <label for="editor">Nội dung</label>
                        <textarea class="form-control" name="content" id="editor" placeholder="Nhập nội dung bài viết">{{ old('content', $post->content) }}</textarea>
                        @error('content')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="category_id">Danh mục cha</label>
                        <select class="form-control" id="category_id" name="category_id">
                            <option value="">Chọn danh mục</option>

                            @foreach ($categories as $category)
                                @if ($category->parent_id === null)
                                    <!-- Chỉ lấy danh mục cha (parent_id = null) -->
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>

                                    <!-- Kiểm tra xem có danh mục con không -->
                                    @foreach ($category->children as $child)
                                        <option value="{{ $child->id }}"
                                            {{ old('category_id', $post->category_id) == $child->id ? 'selected' : '' }}>
                                            - {{ $child->name }}
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>


                    <div class="form-group mb-3">
                        <label for="thumbnail" class="form-label">Chọn hình ảnh</label>
                        <input class="form-control" type="file" id="thumbnail" name="thumbnail" accept="image/*">
                        @error('thumbnail')
                            <div class="text-danger">{!! $message !!}</div>
                        @enderror
                    </div>
                    <div class="form-group  mb-3" id="preview">
                        <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="" class="img-preview">
                    </div>

                    <div class="form-group my-3">
                        <label for="status">Trạng thái</label>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_draft" value="draft"
                                {{ old('status', $post->status) == 'draft' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_draft">
                                Nháp
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_pending"
                                value="pending" {{ old('status', $post->status) == 'pending' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_pending">
                                Chờ duyệt
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_scheduled"
                                value="scheduled" {{ old('status', $post->status) == 'scheduled' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_scheduled">
                                Lên lịch
                            </label>
                        </div>

                        <div class="form-group" id="form_scheduled_at">
                            {{-- <label for="scheduled_at">Lên lịch ngày đăng</label> --}}
                            <input class="form-control" type="datetime-local" name="scheduled_at" id="scheduled_at"
                                value="{{ old('scheduled_at', $post->scheduled_at) }}">
                            @error('scheduled_at')
                                <div class="text-danger">{!! $message !!}</div>
                            @enderror
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_public"
                                value="public" {{ old('status', $post->status) == 'public' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_public">
                                Công khai
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_archived"
                                value="archived" {{ old('status', $post->status) == 'archived' ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_archived">
                                Lưu trữ
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('css')
    {{-- <link rel="stylesheet" href="{{ asset('backend/css/jquery-ui.css') }}"> --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.2.47/es2015/jodit.min.css"
        integrity="sha512-4n1ZHIw+LCuhnUPRKGYqCzMFW6UQ9Y9+UVBUpaYtmHD1S/MrGMEJyGveB9OrpnMg/aq1nfO8gw6XmHwwjx+/mQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('frontend/css/btn.css') }}" />

    <style>
        .btn-shopee::before {
            background-image: url("{{ asset('storage/images/logo-shopee.png') }}");
        }

        .btn-shopee::after {
            background-image: url("{{ asset('storage/images/logo-shopee.png') }}");
        }

        .btn-lazada::before {
            background-image: url("{{ asset('storage/images/logo-lazada.png') }}");
        }

        .btn-lazada::after {
            background-image: url("{{ asset('storage/images/logo-lazada.png') }}");
        }

        .btn-tiki::before {
            background-image: url("{{ asset('storage/images/logo-tiki.png') }}");
        }

        .btn-tiki::after {
            background-image: url("{{ asset('storage/images/logo-tiki.png') }}");
        }

        .btn-tiktok::before {
            background-image: url("{{ asset('storage/images/logo-tiktok.png') }}");
        }

        .btn-tiktok::after {
            background-image: url("{{ asset('storage/images/logo-tiktok.png') }}");
        }
    </style>
@endpush

@push('js')
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.min.js"
        integrity="sha256-AlTido85uXPlSyyaZNsjJXeCs07eSv3r43kyCVc8ChI=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jodit/4.2.47/es2015/jodit.min.js"
        integrity="sha512-2Hj1y9sKG6obQC5XFZBjuWmAYFVE4XFXlGwJjKBYs9FC+Rx6VHNdboF2wIG8QC0GPBwSx5SWKLDYLT3L1l36PA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        function updateCharCount(id, min, max) {
            let inputField = $("#" + id); // Lấy input
            let charCount = inputField.val().length; // Đếm số ký tự
            let charCountDisplay = $("#char-count-" + id); // Phần hiển thị số ký tự
            let alertMessage = $("#alert-" + id); // Phần hiển thị cảnh báo lỗi

            // Cập nhật số ký tự
            charCountDisplay.text(charCount + "/" + max + " ký tự");

            // Kiểm tra điều kiện nhập và hiển thị cảnh báo
            if (charCount < min) {
                charCountDisplay.css("color", "orange"); // Màu cam nếu chưa đủ ký tự
                inputField.removeClass("is-valid").addClass("is-invalid"); // Bootstrap lỗi
                alertMessage.text("Tiêu đề cần ít nhất " + min + " ký tự.").show();
            } else if (charCount > max) {
                charCountDisplay.css("color", "red"); // Màu đỏ nếu quá số ký tự
                inputField.removeClass("is-valid").addClass("is-invalid"); // Bootstrap lỗi
                alertMessage.text("Tiêu đề không được vượt quá " + max + " ký tự.").show();
            } else {
                charCountDisplay.css("color", "green"); // Màu xanh nếu hợp lệ
                inputField.removeClass("is-invalid").addClass("is-valid"); // Bootstrap hợp lệ
                alertMessage.hide(); // Ẩn thông báo lỗi
            }
        }
        $(document).ready(function() {
            updateCharCount("title", 40, 100);
            updateCharCount("meta_description", 140, 160);

            // Lắng nghe sự kiện nhập liệu trên input
            $("#title, #meta_description").on("input", function() {
                updateCharCount(this.id,
                    this.id === "title" ? 40 : 140,
                    this.id === "title" ? 100 : 160
                );
            });

            var editor_description = new Jodit("#editor_description", {
                toolbarButtonSize: "small", // Kích thước nhỏ gọn
                buttons: "bold,italic,underline", // Chỉ giữ lại 3 nút
                toolbarAdaptive: false, // Không ẩn khi responsive
                height: 100, // Chiều cao editor
                showXPathInStatusbar: false, // Ẩn đường dẫn HTML
                showCharsCounter: false, // Ẩn bộ đếm ký tự
                showWordsCounter: false, // Ẩn bộ đếm từ
                showPlaceholder: true,
                placeholder: "Nhập mô tả chi tiết...",
            });


            var editor = new Jodit('#editor', {
                height: 600,
                toolbarAdaptive: false,
                toolbarSticky: true,

                // Giữ nguyên các nút toolbar mặc định (hoặc tự khai báo)
                buttons: Jodit.defaultOptions.buttons,
                // Ghi đè control formatblock để xóa h1
                toolbarAdaptive: false,
                toolbarSticky: true,

                // Xóa plugin heading (nếu bạn không cần nút heading riêng)
                removePlugins: ['heading'],
                controls: {
                    formatblock: {
                        list: {
                            p: 'Paragraph',
                            h2: 'Heading 2',
                            h3: 'Heading 3',
                            h4: 'Heading 4',
                            blockquote: 'Quote',
                            code: 'Code'
                        }
                    }
                },
                extraButtons: [{
                    name: 'Open elFinder',
                    tooltip: 'Mở elFinder',
                    exec: function(editor) {
                        let elfinderUrl = '/elfinder/elfinder.html';
                        let elfinderWindow = window.open(
                            elfinderUrl,
                            'elfinderWindow',
                            'width=900,height=500,resizable=yes,scrollbars=yes'
                        );

                        if (elfinderWindow) {
                            elfinderWindow.focus();
                        } else {
                            alert("Vui lòng cho phép mở cửa sổ popup!");
                        }
                    }
                }],
            });


            // Lắng nghe thông điệp từ cửa sổ elFinder
            window.addEventListener('message', function(event) {
                if (event.data.type === 'file') {
                    var file = event.data.file;

                    // Giải mã URL
                    var decodedUrl = decodeURIComponent(file.url);

                    // Lấy tên file mà không có phần mở rộng
                    var baseFileName = file.name.split('.').slice(0, -1).join(
                    '.'); // Lấy phần tên file, không có phần mở rộng

                    // Chèn hình ảnh vào Jodit Editor mà không lưu ngay
                    var imageUrl = decodedUrl;
                    editor.selection.insertHTML('<img class="url_img img-fluid" src="' + imageUrl +
                        '" alt="' + baseFileName + '">');
                }
            });
            //========================
            //SCHEDULED
            //========================

            if ($('#status_scheduled').prop('checked')) {
                $('#form_scheduled_at').stop().slideDown(300);
            } else {
                $('#form_scheduled_at').hide();
            }

            $('input[name="status"]').change(function() {
                if ($('#status_scheduled').prop('checked')) {
                    $('#form_scheduled_at').stop().slideDown(300);
                } else {
                    $('#form_scheduled_at').stop().slideUp(300);
                }
            });

            $('#thumbnail').change(function(event) {
                let input = event.target;

                if (input.files && input.files[0]) {
                    let reader = new FileReader();

                    reader.onload = function(e) {
                        $('#preview').html(`
                    <img src="${e.target.result}" class="img-preview">
                `);
                    };

                    reader.readAsDataURL(input.files[0]); // Đọc file dưới dạng URL
                }
            });

        });
    </script>
@endpush
