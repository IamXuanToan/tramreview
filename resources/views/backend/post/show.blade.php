@extends('layouts.app')

{{-- @section('title', $post->title . ' - Trạm Review') --}}

@section('content')
    <main class="container mx-md-auto mx-1">
        <section class="row">
            <section id="detail-post" class="detail-post col-xl-8">
                <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                    <ol class="breadcrumb pe-none">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6">Trang Chủ</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('user.category.show', $post->category->slug) }}"
                                class="text-decoration-none text-black fs-6">{{ $post->category->name }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <span class="fs-6">{{ $post->title }}</span>
                        </li>
                    </ol>
                </nav>

                <article class="post-header row pe-none">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="Hình ảnh bài viết"
                        class="img-fluid rounded-4 col-md-5 col-12" loading="lazy" width="260" />

                    <div class="post-info col-md-7 col-12 mt-xl-0 mt-4">
                        <h1 class="post-title fs-3">{{ $post->title }}</h1>
                        <div class="post-meta fs-6 my-3">
                            <div class="post-meta-top mb-2">
                                <span class="post-views text-muted me-2"><i class="bi bi-eye"></i>
                                    <span id="post-views">{{ $post->views_count }}</span></span>
                                <span class="post-comments text-muted"><i class="bi bi-chat-right-dots"></i>
                                    {{ $num_comment }}</span>
                            </div>
                            <div class="post-meta-bottom fs-6">
                                <a href="{{ route('user.author.show', [$post->admin->nickname, $post->admin->id]) }}"
                                    class="author text-decoration-none text-muted me-2"><span class="author"><i
                                            class="bi bi-person-circle me-1"></i>
                                        {{ $post->admin->nickname }}</span></a>
                                <span class="post-date text-muted">
                                    <i class="bi bi-calendar-heart me-1"></i>
                                    {{ $post->created_at->translatedFormat('d F, Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="post-actions fs-6">
                            <button class="btn btn-share text-muted me-2 p-0">
                                <i class="bi bi-share"></i> Chia sẻ

                            </button>
                            <button class="btn btn-bookmark text-muted p-0 ms-2"
                                data-bookmarked="{{ $post->bookmark(1)->first() !== null ? 'true' : 'false' }}">
                                <i
                                    class="{{ $post->bookmark(1)->first() !== null ? 'bi bi-bookmark-check-fill main-color' : 'bi bi-bookmark' }}"></i>
                                <span>{{ $post->bookmark(1)->first() !== null ? 'Đã đánh dấu' : 'Đánh dấu' }}</span>
                            </button>
                        </div>
                    </div>
                </article>

                <article class="post-description mt-md-5 mt-3">
                    {{ $post->description }}
                </article>

                <article class="post-toc mb-5">

                    <div id="toc-main" class="table-of-contents">
                        <h2 class="fs-3">Nội dung</h2>
                        <div class="toc toc-top" id="toc"></div>
                    </div>
                </article>

                <article class="post-main-content" id="post-main-content">
                    {!! $post->content !!}
                </article>

            </section>

            <!-- Sidebar: Bài viết mới nhất -->
            <aside class="col-xl-4 latest-posts pt-4 mt-xl-0">
                <div class="title-bar d-flex align-items-center justify-content-between d-xl-flex d-none mb-3 pe-none">
                    <h2 class="fs-4 m-0 text-uppercase fw-bold me-4">Bài viết mới nhất</h2>
                    <div class="line"></div>
                    <a href="{{ route('user.latestPosts') }}" class="see-more text-decoration-none ms-4 main-color">Xem
                        thêm</a>
                </div>
                <ul class="list-unstyled d-xl-block d-none pe-none">
                    @foreach ($latestPosts as $latestPost)
                        <li class="latest-post d-flex gap-3">
                            <a href="{{ route('user.post.show', $latestPost->slug) }}" class="flex-shrink-0">
                                <img src="{{ asset('storage/' . $latestPost->thumbnail) }}" alt="{{ $latestPost->title }}"
                                    class="rounded-3 img-fluid" loading="lazy" width="110" />
                            </a>
                            <div class="post-info d-flex flex-column justify-content-start">
                                <h4 class="mb-2 fw-medium post-title fs-6">
                                    <a href="{{ route('user.post.show', $latestPost->slug) }}"
                                        class="text-decoration-none text-black">{{ $latestPost->title }}</a>
                                </h4>
                                <div class="post-meta d-flex gap-3 fs-6">
                                    <a href="{{ route('user.category.show', $latestPost->category->slug) }}"
                                        class="text-decoration-none d-flex category">
                                        <i class="bi bi-tags me-1"></i> <span
                                            class="category">{{ $latestPost->category->name }}</span>
                                    </a>
                                    <span class="date d-flex">
                                        <i class="bi bi-calendar-heart me-1"></i>
                                        {{ $latestPost->created_at->translatedFormat('d F, Y') }}
                                    </span>
                                </div>
                            </div>
                        </li>
                        <div class="line my-3"></div>
                    @endforeach
                </ul>

                <div class="toc-container d-xl-block d-none">
                    <div class="toc-small sticky-toc">
                        <div class="table-of-contents">
                            <h2 class="fs-3">Nội dung</h2>
                            <div class="toc toc-right" id="toc-right"></div>
                        </div>
                    </div>
                </div>
            </aside>
            <div class="post-actions pe-none">
                <button class="btn btn-share text-muted me-2 p-0">
                    <i class="bi bi-share"></i> Chia sẻ
                </button>
                <button class="btn btn-bookmark text-muted p-0 ms-2"
                    data-bookmarked="{{ $post->bookmark(1)->first() !== null ? 'true' : 'false' }}">
                    <i
                        class="{{ $post->bookmark(1)->first() !== null ? 'bi bi-bookmark-check-fill main-color' : 'bi bi-bookmark' }}"></i>
                    <span>{{ $post->bookmark(1)->first() !== null ? 'Đã đánh dấu' : 'Đánh dấu' }}</span>
                </button>
            </div>
        </section>

        <section class="row author my-4 ">
            <div class="col-xl-8 col-12">
                <div class="author-info border border-2 rounded-3 p-4 pe-none">
                    <div class="row align-items-center">
                        <div
                            class="author-avatar col-md-3 col-12 mb-xl-0 mb-4 text-center d-md-inline d-flex justify-content-center">
                            <img src="{{ asset('storage/' . ($post->admin->avatar ?? 'avatars/user.jpg')) }}"
                                alt="Ảnh đại diện tác giả" class="img-fluid rounded-circle" width="200" />
                        </div>


                        <div class="author-description col-md-9 col-12 text-md-start text-center">
                            <h3 class="author-name fs-3 fw-bold">Tác Giả:
                                {{ $post->admin->nickname ?? $post->admin->nickname }}</h3>
                            <h4 class="author-role fs-4 my-3 text-capitalize">{{ $nameRoles }}</h4>
                            <p class="author-bio fs-6 mt-4 text-black">
                                {{ $post->admin->short_description }}
                            </p>

                            <div class="author-more-info mt-3">
                                <a href="{{ route('user.author.show', [$post->admin->nickname, $post->admin->id]) }}"
                                    class="text-decoration-none fw-bold fs-5 author-read-more">Tìm hiểu thêm về
                                    {{ $post->admin->nickname ?? $post->admin->nickname }} →</a>
                            </div>

                            <div class="author-socials mt-3 fs-4">
                                @if ($socials->isNotEmpty())
                                    @foreach ($socials as $social)
                                        <a href="{{ $social->url }}" a class="text-decoration-none text-muted me-4"
                                            rel="nofollow">
                                            {!! $social->social->icon !!}
                                        </a>
                                    @endforeach
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

                <div class="line my-4"></div>
                <div class="post-comments">
                    <h2 class="comments-title fs-3">
                        Thảo luận (<span id="comment-count">0</span> bình luận)
                    </h2>
                    {{-- <input type="hidden" id="user_id" value="{{auth()->}}"> --}}
                    <input type="hidden" name="">
                    <p class="comments-desc">
                        Chia sẻ ý kiến của bạn ngay! Trạm Review luôn trân trọng mọi đánh giá và góc nhìn từ
                        bạn.
                    </p>
                    <div id="comments-container"></div>
                </div>
            </div>

            @if ($adminPosts->isNotEmpty())
                <div class="author-posts col-xl-4 col-12 mt-xl-0 mt-4 sticky-xl-top h-100 pe-none" style="top: 15px">
                    <div class="title-bar d-flex align-items-center mb-3">
                        <h2 class="fs-4 text-uppercase fw-bold me-4">Cùng tác giả</h2>
                        <div class="line"></div>
                        <a href="{{ route('user.author.show', [$post->admin->nickname, $post->admin->id]) }}"
                            class="see-more text-decoration-none ms-4 main-color">Xem thêm</a>
                    </div>
                    @foreach ($adminPosts as $adminPost)
                        <ul class="list-unstyled">
                            <li class="author-post d-flex gap-3">
                                <!-- Ảnh bài viết -->
                                <a href="{{ route('user.post.show', $adminPost->slug) }}" class="flex-shrink-0">
                                    <img src="{{ asset('storage/' . $adminPost->thumbnail) }}"
                                        alt="{{ $adminPost->title }}" class="rounded-3 img-fluid" loading="lazy"
                                        width="110" />
                                </a>
                                <div class="post-info d-flex flex-column justify-content-start">
                                    <h4 class="mb-2 fw-medium post-title fs-6">
                                        <a href="{{ route('user.post.show', $adminPost->slug) }}"
                                            class="text-decoration-none text-black">{{ $adminPost->title }}</a>
                                    </h4>
                                    <div class="post-meta d-flex gap-3">
                                        <a href="{{ route('user.category.show', $adminPost->category->slug) }}"
                                            class="text-decoration-none d-flex category">
                                            <i class="bi bi-tags me-1"></i> <span
                                                class="category">{{ $adminPost->category->name }}</span>
                                        </a>
                                        <span class="date d-flex">
                                            <i class="bi bi-calendar-heart me-1"></i>
                                            {{ $adminPost->created_at->translatedFormat('d F, Y') }}
                                        </span>
                                    </div>
                                </div>
                            </li>
                            <div class="line my-3"></div>
                        </ul>
                    @endforeach
                </div>
            @endif
        </section>

        @if ($relatedPosts->isNotEmpty())
            <section class="pe-none">
                <div class="title-bar d-flex align-items-center my-3">
                    <h2 class="fs-2 text-uppercase fw-bold me-4">Bài viết liên quan</h2>
                    <div class="line"></div>
                </div>
                <div class="list-post row">
                    @foreach ($relatedPosts as $relatedPost)
                        <article class="post col-xl-3 col-lg-4 col-md-6 col-12 mb-3">
                            <a href="{{ route('user.post.show', $relatedPost->slug) }}" class="flex-shrink-0">
                                <img src="{{ asset('storage/' . $relatedPost->thumbnail) }}"
                                    alt="{{ $relatedPost->title }}" class="rounded-3 img-fluid" loading="lazy"
                                    width="425" />
                            </a>
                            <div class="post-info mt-2">
                                <a href="{{ route('user.author.show', [$relatedPost->admin->nickname, $relatedPost->admin->id]) }}"
                                    class="text-decoration-none author text-muted"
                                    aria-label="Tác giả: {{ $relatedPost->admin->name }}">
                                    <span class="author"><i
                                            class="bi bi-person me-1"></i>{{ $relatedPost->admin->name }}</span>
                                </a>
                                <h3 class="fs-5 m-0 post-title my-2" itemprop="headline">
                                    <a href="{{ route('user.post.show', $relatedPost->slug) }}"
                                        class="text-decoration-none text-black">{{ $relatedPost->title }}</a>
                                </h3>
                                <div class="post-meta d-flex gap-3">
                                    <a href="{{ route('user.category.show', $relatedPost->category->slug) }}"
                                        class="text-decoration-none d-flex category"
                                        aria-label="Danh mục: {{ $relatedPost->category->name }}">
                                        <i class="bi bi-tags me-1"></i> <span
                                            class="category">{{ $relatedPost->category->name }}</span>
                                    </a>
                                    <span class="date d-flex" itemprop="datePublished"
                                        content="{{ $relatedPost->created_at->toIso8601String() }}">
                                        <i class="bi bi-calendar-heart me-1"></i>
                                        {{ $relatedPost->created_at->translatedFormat('d F, Y') }}
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif


        <div id="toc-container-responsive" class="toc-container-responsive d-xl-none">
            <!-- <button  class="btn fs-3 bg-light border border-2 rounded-2 p-0">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </button> -->
            <i id="toggle-toc-small-open" class="bi bi-card-list"></i>

            <!-- TOC nhỏ gọn dạng popup -->
            <div id="toc-small-popup" class="toc-popup">
                <div class="toc-small">
                    <div class="table-of-contents">
                        <div class="table-of-contents-header">
                            <div class="toc-small-popup-title d-flex justify-content-between align-items-center">
                                <h2 class="border border-0 p-0 fs-3">Nội dung</h2>
                                <i id="toggle-toc-small-close" class="bi bi-x-circle toc-small-popup-close"></i>
                            </div>
                            <div class="line"></div>
                        </div>

                        <div class="toc toc-reponsive pb-5" id="toc-reponsive"></div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tocbot/4.32.2/tocbot.min.css"
        integrity="sha512-4q0OX9NAYcRTFEfy9nTK0AV9N7MxM665neDXEW3CjAj1pXc6+8Bcd6ryXl6cY8mTBBXt0aXepnSDLLQZSuJRww=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- CSS jQuery Comments -->
    <link rel="stylesheet" href="{{ asset('frontend/css/jquery-comments.css') }}" />

    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}" />
    <link rel="stylesheet" href="{{ asset('frontend/css/detail.css') }}" />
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
    <script src="{{ asset('frontend/js/auto-nofollow.js') }}"></script>

    <script src="{{ asset('frontend/js/jquery-comments.js') }}"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/tocbot/4.32.2/tocbot.min.js"
        integrity="sha512-EovZhLMI2Z1FBS6Z37iDltDO4PkOZCmcamGhQHmcfporraL6LSfad582UieUBE3Boh165FVg3NKT1cz4g98V3A=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>



    <script src="{{ asset('frontend/js/detail-post.js') }}"></script>
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery.textcomplete/1.8.4/jquery.textcomplete.min.js"></script>
    <script>
        var currentUserId = {{ auth('admin')->user()->id ?? 1 }};
        var isAuthenticated = {{ auth('admin')->check() ? 'true' : 'false' }};
        var post_id = {{ $post->id ?? 0 }};

        var usersArray = [

        ]; // Khởi tạo mảng rỗng

        function fetchUsers() {
            $.ajax({
                type: "GET",
                url: "{{ route('admin.comment.getUsers') }}", // Đảm bảo URL chính xác
                data: {
                    _token: "{{ csrf_token() }}"
                },
                dataType: "json",
                success: function(response) {
                    if (response.status === 'success') {
                        usersArray = response.users; // Lưu danh sách người dùng vào mảng usersArray
                    }
                },
                error: function(xhr, status, error) {
                    console.log("Error fetching users:", error);
                }
            });
        };

        fetchUsers();

        var saveComment = function(data) {
            $(data.pings).each(function(index, id) {
                var user = usersArray.filter(function(user) {
                    return user.fullname == id[1]
                })[0];
                data.content = data.content.replace('@' + user.id, '@' + user.fullname);
            });
            return data;
        }


        // Khởi tạo jQuery Comments Plugin
        $("#comments-container").comments({
            profilePictureURL: "{{ asset('storage/' . (auth('admin')->user()->avatar ?? 'avatars/user.jpg')) }}",
            // Dịch sang tiếng Việt
            textareaPlaceholderText: "Để lại bình luận...",
            newestText: "Mới nhất",
            oldestText: "Cũ nhất",
            popularText: "Phổ biến nhất",
            attachmentsText: "Hiển thị tệp đính kèm",
            sendText: "Bình luận",
            replyText: "Trả lời",
            editText: "Chỉnh sửa",
            editedText: "Đã chỉnh sửa",
            youText: "Bạn",
            saveText: "Cập nhật",
            deleteText: "Xóa",
            viewAllRepliesText: "Xem tất cả câu trả lời (__replyCount__)",
            hideRepliesText: "Ẩn",
            noCommentsText: "Chưa có bình luận nào",
            noAttachmentsText: "Không có tệp đính kèm",
            attachmentDropText: "Thả vào đây",
            enablePinging: true,
            enableHashtags: true,
            enableDeletingCommentWithReplies: true,
            scrollContainer: this.$el,
            maxCommentsVisible: 5,
            postCommentOnEnter: true,
            roundProfilePictures: true, // ảnh đại diện hình tròn
            // currentUserIsAdmin: true,

            refresh: function() {
                $('#comments-container').addClass('rendered');
            },

            getUsers: function(success, error) {
                setTimeout(function() {

                    $.ajax({
                        type: "GET",
                        url: `{{ route('admin.comment.getUsers') }}`,

                        data: {
                            _token: "{{ csrf_token() }}",
                        },
                        dataType: "json",
                        success: function(response) {
                            success(response.users)
                        }
                    });

                }, 500);

            },

            searchUsers: function(term, success, error) {
                // Gọi getUsers để lấy danh sách người dùng
                this.getUsers(function(users) {
                    // Lọc danh sách người dùng dựa trên từ khóa term (ví dụ tìm kiếm tên người dùng)
                    var filteredUsers = users.filter(function(user) {
                        return user.fullname.toLowerCase().includes(term
                            .toLowerCase()); // Tìm kiếm theo fullname
                    });

                    // Trả về danh sách người dùng phù hợp
                    success(filteredUsers);
                }, error); // Gọi callback lỗi nếu có
            },


            // Lấy danh sách bình luận (giả lập)
            getComments: function(success, error) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('admin.comment.getComments') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        post_id: post_id,
                    },
                    dataType: "json",
                    success: function(response) {
                        // console.log(response);
                        if (response.status == 'success') {
                            $('#comment-count').text(response.numberOfComments)
                            success(response.comments)
                        } else {
                            success([])
                        }
                    }
                });
            },


            // Xử lý đăng bình luận mới
            postComment: function(commentJSON, success, error) {
                if (commentJSON.pings.length > 0) {
                    var processedComment = saveComment(commentJSON); // Gọi hàm saveComment nếu có pings
                } else {
                    // Nếu không có pings, xử lý theo yêu cầu (ví dụ: gửi bình luận mà không có pings)
                    var processedComment = commentJSON;
                }

                if (isAuthenticated) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.comment.postComment') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            commentJSON: processedComment,
                            userId: currentUserId,
                            post_id: post_id,
                            numberOfComments: $('#comment-count').text(),
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#comment-count').text(response.numberOfComments)
                                success(response.comment)
                            } else {
                                Swal.fire('Thất bại', response.message, 'error')
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Thất bại",
                        text: "Vui lòng đăng nhập để thực hiện hành động này!",
                        icon: "error",
                        confirmButtonText: "Đăng nhập",
                        cancelButtonText: "Đóng",
                        showCancelButton: true,
                        showCloseButton: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('login.form') }}";
                        }
                    });

                }
            },

            // Xử lý cập nhật bình luận
            putComment: function(commentJSON, success, error) {

                if (commentJSON.pings.length > 0) {
                    var processedComment = saveComment(commentJSON); // Gọi hàm saveComment nếu có pings
                } else {
                    // Nếu không có pings, xử lý theo yêu cầu (ví dụ: gửi bình luận mà không có pings)
                    var processedComment = commentJSON;
                }

                if (isAuthenticated) {
                    $.ajax({
                        type: "PUT",
                        url: "{{ route('admin.comment.putComment') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            commentJSON: processedComment,
                            userId: currentUserId,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#comment-count').text(response.numberOfComments)
                                success(response.comment)
                            } else {
                                Swal.fire('Thất bại', response.message, 'error')
                            }
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Thất bại",
                        text: "Vui lòng đăng nhập để thực hiện hành động này!",
                        icon: "error",
                        confirmButtonText: "Đăng nhập",
                        cancelButtonText: "Đóng",
                        showCancelButton: true,
                        showCloseButton: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('login.form') }}";
                        }
                    });

                }
            },

            // Xử lý xóa bình luận
            deleteComment: function(data, success, error) {
                var button = $('.delete'); // Thay 'yourButtonId' bằng ID của nút bạn muốn vô hiệu hóa

                // Vô hiệu hóa nút khi gửi yêu cầu
                button.prop('disabled', true);

                if (isAuthenticated) {
                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('admin.comment.deleteComment') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            data: data,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#comment-count').text(response.numberOfComments);
                                success();
                            } else {
                                Swal.fire('Thất bại', response.message, 'error');
                            }

                            // Bật lại nút khi yêu cầu thành công hoặc thất bại
                            button.prop('disabled', false);
                        },
                        error: function(xhr, status, error) {
                            // Bật lại nút khi có lỗi
                            button.prop('disabled', false);
                            error(xhr, status, error);
                        }
                    });
                } else {
                    Swal.fire({
                        title: "Thất bại",
                        text: "Vui lòng đăng nhập để thực hiện hành động này!",
                        icon: "error",
                        confirmButtonText: "Đăng nhập",
                        cancelButtonText: "Đóng",
                        showCancelButton: true,
                        showCloseButton: true,
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = "{{ route('admin.login.form') }}";
                        }
                    });

                    // Bật lại nút khi không đăng nhập
                    button.prop('disabled', false);
                }
            },


            upvoteComment: function(data, success, error) {
                var button = $('.upvote.action'); // Thay 'yourButtonId' bằng ID của nút bạn muốn vô hiệu hóa

                // Vô hiệu hóa nút khi gửi yêu cầu
                button.prop('disabled', true);

                setTimeout(function() {
                    if (isAuthenticated) {
                        $.ajax({
                            type: "POST",
                            url: "{{ route('admin.comment.upvoteComment') }}",
                            data: {
                                _token: "{{ csrf_token() }}",
                                data: JSON.stringify(data),
                                post_id: post_id,
                            },
                            dataType: "json",
                            success: function(response) {
                                success(response.commentJSON);

                                // Bật lại nút khi yêu cầu thành công
                                button.prop('disabled', false);
                            },
                            error: function(xhr, status, error) {
                                // Bật lại nút khi yêu cầu thất bại
                                button.prop('disabled', false);
                                error(xhr, status, error);
                            }
                        });
                    } else {
                        Swal.fire({
                            title: "Thất bại",
                            text: "Vui lòng đăng nhập để thực hiện hành động này!",
                            icon: "error",
                            confirmButtonText: "Đăng nhập",
                            cancelButtonText: "Đóng",
                            showCancelButton: true,
                            showCloseButton: true,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = "{{ route('login.form') }}";
                            }
                        });

                        // Bật lại nút khi không đăng nhập
                        button.prop('disabled', false);
                    }
                }, 500);
            }
        });
    </script>
@endpush
