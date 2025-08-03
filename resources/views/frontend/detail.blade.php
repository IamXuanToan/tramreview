@extends('layouts.app')

{{-- @section('title', $post->title . ' - Trạm Review') --}}
@push('seo')
    {!! seo($post) !!}
    <link rel="preload" href="{{ asset('storage/' . $post->thumbnail) }}" as="image">
@endpush

@section('content')
    <main class="container mx-md-auto mx-1" itemscope itemtype="https://schema.org/Article">
        <section class="row">
            <section id="detail-post" class="detail-post col-xl-8" itemprop="articleBody">
                <nav id="breadcrumb" style="--bs-breadcrumb-divider: '>'" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('home') }}" class="text-decoration-none text-black fs-6" itemprop="url">Trang
                                Chủ</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('user.category.show', $post->category->slug) }}"
                                class="text-decoration-none text-black fs-6" itemprop="url">{{ $post->category->name }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <span class="fs-6" itemprop="headline">{{ $post->title }}</span>
                        </li>
                    </ol>
                </nav>

                <article class="post-header row">
                    <img src="{{ asset('storage/' . $post->thumbnail) }}" alt="Hình ảnh bài viết"
                        class="img-fluid rounded-2 col-md-5 col-12" width="286" height="215" itemprop="image" />
                    <div class="post-info col-md-7 col-12 mt-xl-0 mt-4">
                        <h1 class="post-title fs-3" itemprop="name">{{ $post->title }}</h1>
                        <div class="post-meta fs-6 my-3">
                            <div class="post-meta-top mb-2">
                                <span class="post-views text-muted me-2"><i class="bi bi-eye"></i>
                                    <span id="post-views" itemprop="interactionCount">{{ $post->views_count }}</span></span>
                                <span class="post-comments text-muted"><i class="bi bi-chat-right-dots"></i>
                                    {{ $num_comment }}</span>
                            </div>
                            <div class="post-meta-bottom fs-6">
                                <a href="{{ route('user.author.show', $post->admin->id) }}"
                                    class="author text-decoration-none text-muted me-2" itemprop="author"
                                    aria-label="Tác giả: {{ $post->admin->nickname }}">
                                    <span class="author"><i
                                            class="bi bi-person-circle me-1"></i>{{ $post->admin->nickname }}</span>
                                </a>
                                <span class="post-date text-muted" itemprop="datePublished"
                                    content="{{ $post->created_at->toIso8601String() }}">
                                    <i class="bi bi-calendar-heart me-1"></i>
                                    {{ $post->created_at->translatedFormat('d F, Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="post-actions fs-6">
                            <button class="btn btn-share text-muted me-2 p-0" aria-label="Chia sẻ bài viết">
                                <i class="bi bi-share"></i> Chia sẻ
                            </button>
                            @if (auth()->check())
                                <button class="btn btn-bookmark text-muted p-0 ms-2"
                                    data-bookmarked="{{ $post->bookmark(auth()->user()->id)->first() !== null ? 'true' : 'false' }}">
                                    <i
                                        class="{{ $post->bookmark(auth()->user()->id)->first() !== null ? 'bi bi-bookmark-check-fill main-color' : 'bi bi-bookmark' }}"></i>
                                    <span>{{ $post->bookmark(auth()->user()->id)->first() !== null ? 'Đã đánh dấu' : 'Đánh dấu' }}</span>
                                </button>
                            @else
                                <button class="btn btn-bookmark text-muted p-0 ms-2">
                                    <i class="bi bi-bookmark"></i>
                                    <span>Đánh dấu</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </article>

                <article class="post-description mt-md-5 mt-3" itemprop="description">
                    {{ $post->description }}
                </article>

                <article class="post-toc mb-5">
                    <div id="toc-main" class="table-of-contents">
                        <h2 class="fs-3" itemprop="name">Nội dung</h2>
                        <div class="toc toc-top" id="toc"></div>
                    </div>
                </article>

                <article class="post-main-content" id="post-main-content">
                    {!! $post->content !!}
                </article>

            </section>

            <!-- Sidebar: Bài viết mới nhất -->
            <aside class="col-xl-4 latest-posts pt-4 mt-xl-0" itemscope itemtype="https://schema.org/Blog">
                <div class="title-bar d-flex align-items-center justify-content-between d-xl-flex d-none mb-3">
                    <h2 class="fs-4 m-0 text-uppercase fw-bold me-4">Bài viết mới nhất</h2>
                    <div class="line"></div>
                    <a href="{{ route('user.latestPosts') }}" class="see-more text-decoration-none ms-4 main-color"
                        itemprop="url">Xem thêm</a>
                </div>
                <ul class="list-unstyled d-xl-block d-none">
                    @foreach ($latestPosts as $latestPost)
                        <li class="latest-post d-flex gap-3">
                            <a href="{{ route('user.post.show', $latestPost->slug) }}" class="flex-shrink-0"
                                itemprop="url">
                                <img src="{{ asset('storage/' . $latestPost->thumbnail) }}" alt="{{ $latestPost->title }}"
                                    class="rounded-2 img-fluid" loading="lazy" width="125" height="70" />
                            </a>
                            <div class="post-info d-flex flex-column justify-content-start">
                                <h2 class="mb-2 fw-medium post-title fs-6">
                                    <a href="{{ route('user.post.show', $latestPost->slug) }}"
                                        class="text-decoration-none text-black"
                                        itemprop="name">{{ $latestPost->title }}</a>
                                </h2>
                                <div class="post-meta d-flex gap-3 fs-6">
                                    <a href="{{ route('user.category.show', $latestPost->category->slug) }}"
                                        class="text-decoration-none d-flex category" itemprop="about">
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
                        <li>
                            <div class="line my-3"></div>
                        </li>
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
            <div class="post-actions">
                <button class="btn btn-share text-muted me-2 p-0">
                    <i class="bi bi-share"></i> Chia sẻ
                </button>
                @if (auth()->check())
                    <button class="btn btn-bookmark text-muted p-0 ms-2"
                        data-bookmarked="{{ $post->bookmark(auth()->user()->id)->first() !== null ? 'true' : 'false' }}">
                        <i
                            class="{{ $post->bookmark(auth()->user()->id)->first() !== null ? 'bi bi-bookmark-check-fill main-color' : 'bi bi-bookmark' }}"></i>
                        <span>{{ $post->bookmark(auth()->user()->id)->first() !== null ? 'Đã đánh dấu' : 'Đánh dấu' }}</span>
                    </button>
                @else
                    <button class="btn btn-bookmark text-muted p-0 ms-2">
                        <i class="bi bi-bookmark"></i>
                        <span>Đánh dấu</span>
                    </button>
                @endif
            </div>
        </section>

        <section class="row author my-4">
            <div class="col-xl-8 col-12">
                <div class="author-info border border-2 rounded-2 p-4">
                    <div class="row align-items-center">
                        <div
                            class="author-avatar col-md-3 col-12 mb-xl-0 mb-4 text-center d-md-inline d-flex justify-content-center">
                            <img src="{{ asset('storage/' . ($post->admin->avatar ?? 'avatars/user.jpg')) }}"
                                alt="Ảnh đại diện tác giả" class="img-fluid rounded-circle" width="200" />
                        </div>

                        <div class="author-description col-md-9 col-12 text-md-start text-center">
                            <h3 class="author-name fs-3 fw-bold" itemprop="author">Tác Giả:
                                {{ $post->admin->nickname ?? $post->admin->nickname }}</h3>
                            <h4 class="author-role fs-4 my-3 text-capitalize">{{ $nameRoles }}</h4>
                            <p class="author-bio fs-6 mt-4 text-black" itemprop="description">
                                {{ $post->admin->short_description }}
                            </p>

                            <div class="author-more-info mt-3">
                                <a href="{{ route('user.author.show', $post->admin->id) }}"
                                    class="text-decoration-none fw-bold fs-5 author-read-more" itemprop="url">Tìm hiểu
                                    thêm về
                                    {{ $post->admin->nickname ?? $post->admin->nickname }} →</a>
                            </div>

                            <div class="author-socials mt-3 fs-4">
                                @if ($socials->isNotEmpty())
                                    @foreach ($socials as $social)
                                        <a href="{{ $social->url }}" class="text-decoration-none text-muted me-4"
                                            rel="nofollow" itemprop="sameAs">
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
                <div class="author-posts col-xl-4 col-12 mt-xl-0 mt-4 sticky-xl-top h-100" style="top: 15px">
                    <div class="title-bar d-flex align-items-center mb-3">
                        <h2 class="fs-4 text-uppercase fw-bold me-4">Cùng tác giả</h2>
                        <div class="line"></div>
                        <a href="{{ route('user.author.show', $post->admin->id) }}"
                            class="see-more text-decoration-none ms-4 main-color" itemprop="url">Xem thêm</a>
                    </div>
                    @foreach ($adminPosts as $adminPost)
                        <ul class="list-unstyled">
                            <li class="author-post d-flex gap-3">
                                <!-- Ảnh bài viết -->
                                <a href="{{ route('user.post.show', $adminPost->slug) }}" class="flex-shrink-0"
                                    itemprop="url">
                                    <img src="{{ asset('storage/' . $adminPost->thumbnail) }}"
                                        alt="{{ $adminPost->title }}" class="rounded-2 img-fluid" loading="lazy"
                                        width="125" height="70" />
                                </a>
                                <div class="post-info d-flex flex-column justify-content-start">
                                    <h2 class="mb-2 fw-medium post-title fs-6">
                                        <a href="{{ route('user.post.show', $adminPost->slug) }}"
                                            class="text-decoration-none text-black"
                                            itemprop="name">{{ $adminPost->title }}</a>
                                    </h2>
                                    <div class="post-meta d-flex gap-3">
                                        <a href="{{ route('user.category.show', $adminPost->category->slug) }}"
                                            class="text-decoration-none d-flex category" itemprop="about">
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
                            <li>
                                <div class="line my-3"></div>
                            </li>
                        </ul>
                    @endforeach
                </div>
            @endif
        </section>

        @if ($relatedPosts->isNotEmpty())
            <section>
                <div class="title-bar d-flex align-items-center my-3">
                    <h2 class="fs-2 text-uppercase fw-bold me-4">Bài viết liên quan</h2>
                    <div class="line"></div>
                </div>
                <div class="list-post row">
                    @foreach ($relatedPosts as $relatedPost)
                        <article class="post col-xl-3 col-lg-4 col-md-6 col-12 mb-3">
                            <a href="{{ route('user.post.show', $relatedPost->slug) }}" class="flex-shrink-0">
                                <img src="{{ asset('storage/' . $relatedPost->thumbnail) }}"
                                    alt="{{ $relatedPost->title }}" class="rounded-2 img-fluid" loading="lazy"
                                    width="416" height="234" />
                            </a>
                            <div class="post-info mt-2">
                                <a href="{{ route('user.author.show', $relatedPost->admin->id) }}"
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
            <!-- <button  class="btn fs-3 bg-light border border-2 rounded-2 p-0">                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    </button> -->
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
        var currentUserId = {{ auth()->user()->id ?? 0 }};
        var isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
        var post_id = {{ $post->id ?? 0 }};

        var usersArray = [

        ]; // Khởi tạo mảng rỗng

        function fetchUsers() {
            if (isAuthenticated) {
                $.ajax({
                    type: "GET",
                    url: "{{ route('comment.getUsers') }}", // Đảm bảo URL chính xác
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
            }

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
            profilePictureURL: "{{ asset('storage/' . (auth()->user()->avatar ?? 'avatars/user.jpg')) }}",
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


            refresh: function() {
                $('#comments-container').addClass('rendered');
            },

            getUsers: function(success, error) {
                setTimeout(function() {
                    $.ajax({
                        type: "GET",
                        url: `{{ route('comment.getUsers') }}`,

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
                    url: "{{ route('comment.getComments') }}",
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
                        url: "{{ route('comment.postComment') }}",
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
                        url: "{{ route('comment.putComment') }}",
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
                        url: "{{ route('comment.deleteComment') }}",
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
                            window.location.href = "{{ route('login.form') }}";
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
                            url: "{{ route('comment.upvoteComment') }}",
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
                        error();
                        // Bật lại nút khi không đăng nhập
                        button.prop('disabled', false);
                    }
                }, 500);
            }
        });

        //Bookmark
        $('.btn-bookmark').click(function() {
            if (isAuthenticated) {
                var button = $(this)
                var bookmarked = button.data('bookmarked')
                if (bookmarked == 'true' || bookmarked == true) {

                    $.ajax({
                        type: "DELETE",
                        url: "{{ route('bookmark.deleteBookmark') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            userId: currentUserId,
                            post_id: post_id,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('.btn-bookmark').each(function() {
                                    $(this).data('bookmarked', 'false');
                                    $(this).find('i').removeClass(
                                            'bi-bookmark-check-fill main-color')
                                        .addClass('bi-bookmark')
                                        .hide()
                                        .fadeIn(
                                            300
                                        ); // Hiện lại biểu tượng với hiệu ứng fade-in
                                    $(this).find('span').text('Đánh dấu')
                                        .hide()
                                        .fadeIn(
                                            300); // Hiện lại văn bản với hiệu ứng fade-in
                                });
                            }
                        }
                    });

                } else {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('bookmark.postBookmark') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            userId: currentUserId,
                            post_id: post_id,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('.btn-bookmark').each(function() {
                                    $(this).data('bookmarked', 'true');
                                    $(this).find('i').removeClass('bi-bookmark')
                                        .addClass(
                                            'bi-bookmark-check-fill main-color')
                                        .hide()
                                        .fadeIn(
                                            300
                                        ); // Hiện lại biểu tượng với hiệu ứng fade-in
                                    $(this).find('span').text('Đã đánh dấu')
                                        .hide()
                                        .fadeIn(
                                            300); // Hiện lại văn bản với hiệu ứng fade-in
                                });
                            }
                        }
                    });
                }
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

        })

        //Share
        $('.btn-share').click(async function() {
            // alert('ok');
            try {
                await navigator.share({
                    title: "{{ $post->title }}",
                    text: "{{ $post->meta_description }}",
                    url: "{{ url()->current() }}",
                });
                // console.log("Chia sẻ thành công!");
            } catch (error) {
                console.error("Lỗi khi chia sẻ: ", error);
            }
        })


        //Tăng lượt xem sau 10s người dùng đọc chi bắt đầu đếm khi cuộn trang
        var hasScrolled = false; // Biến kiểm tra xem đã gửi yêu cầu chưa

        // Lắng nghe sự kiện scroll
        $(window).scroll(function() {
            // Lấy vị trí của bài viết
            var postOffset = $('#post-main-content').offset().top;
            var scrollPosition = $(window).scrollTop() + $(window)
                .height(); // Vị trí scroll hiện tại của người dùng

            // Kiểm tra xem người dùng có cuộn đến gần bài viết hay không
            if (!hasScrolled && scrollPosition >= postOffset) {
                hasScrolled = true; // Đảm bảo chỉ gửi yêu cầu 1 lần khi cuộn đến bài viết

                // Tăng lượt xem sau 10 giây sau khi người dùng bắt đầu cuộn đến bài viết
                setTimeout(function() {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('user.post.updateViewCount') }}",
                        data: {
                            _token: "{{ csrf_token() }}",
                            post_id: post_id,
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 'success') {
                                $('#post-views').text(response
                                    .views_count); // Cập nhật số lượt xem
                                // console.log(response);
                            }
                        }
                    });
                }, 10000); // 10 giây (10000 milliseconds)
            }
        });
    </script>
@endpush
