<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('backend/images/favicon.ico') }}" type="image/x-icon">

    @notifyCss

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.1/css/solid.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <link rel="stylesheet" href="{{ asset('backend/css/style.css') }}">

    @stack('css')

    <title>@yield('title')</title>
</head>
<style>
    p{
        justify-content: 
    }
</style>

<body>
    <div id="warpper" class="nav-fixed">
        <nav class="topnav shadow navbar-light bg-white d-flex">
            <div class="navbar-brand d-flex align-items-center"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">TRẠM REVIEW SYSTEM</a></div>
            <div class="nav-right ">
                <div class="btn-group mr-auto">
                    <button class="btn dropdown-toggle dropdown-toggle-admin" type="button" data-bs-toggle="dropdown"
                        data-bs-auto-close="true" aria-expanded="false">
                        <i class="plus-icon fas fa-plus-circle"></i>
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Thêm bài viết</a></li>
                        <li><a class="dropdown-item" href="#">Thêm sản phẩm</a></li>
                        <li><a class="dropdown-item" href="#">Thêm đơn hàng</a></li>
                    </ul>
                </div>
                <div class="btn-group">
                    <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        data-bs-auto-close="true" aria-expanded="false">
                        {{ Auth::guard('admin')->user()->name }}
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.profile')}}">Tài
                                khoản</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.chang-pass.show')}}">Đổi mật khẩu</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.logout') }}">Thoát</a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- end nav  -->
        <div id="page-body" class="d-flex">
            <div id="sidebar" class="bg-white">
                <ul id="sidebar-menu">
                    <li class="nav-link  {{ session('ModuleActive') == 'dashboard' ? 'active' : '' }}">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">
                            <div class="nav-link-icon d-inline-flex">
                                <i class="far fa-folder"></i>
                            </div>
                            Dashboard
                        </a>
                        <i class="arrow fas fa-angle-right"></i>
                    </li>
                    @if (Auth::guard('admin')->check() &&
                            Auth::guard('admin')->user()->hasAnyPermission([
                                    'category.add',
                                    'category.edit',
                                    'category.soft_delete',
                                    'category.hard_delete',
                                    'category.restore',
                                    'category.view',
                                    'category.show',
                                ]))
                        <li
                            class="nav-link position-relative {{ session('ModuleActive') == 'category' ? 'active' : '' }}">
                            @if (Auth::guard('admin')->user()->hasPermissionTo('category.view', 'admin'))
                                <a href="{{ route('post-category.index') }}" class="text-decoration-none">
                                    <div class="nav-link-icon d-inline-flex">
                                        <i class="far fa-folder"></i>
                                    </div>
                                    Thể loại bài viết
                                </a>
                            @else
                                <div class="nav-link-icon d-inline-flex">
                                    <i class="far fa-folder"></i>
                                </div>
                                <span>Thể loại bài viết</span>
                            @endif

                            @if ($unreadCategoryAudit)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            @endif

                            <i
                                class="arrow fas {{ session('ModuleActive') == 'category' ? 'fa-angle-down' : 'fa-angle-right' }}"></i>

                            <ul class="sub-menu">
                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.add', 'admin'))
                                    <li><a href="{{ route('post-category.create') }}" class="text-decoration-none">Thêm
                                            mới</a></li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.view', 'admin'))
                                    <li><a href="{{ route('post-category.index') }}" class="text-decoration-none">Danh
                                            sách</a></li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('category.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('post-category.history') }}"
                                            class="text-decoration-none">Lịch sử</a>
                                        @if ($unreadCategoryAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 35%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if (Auth::guard('admin')->check() &&
                            Auth::guard('admin')->user()->hasAnyPermission([
                                    'post.add',
                                    'post.edit',
                                    'post.soft_delete',
                                    'post.hard_delete',
                                    'post.restore',
                                    'post.view',
                                    'post.show',
                                    'post.history',
                                ]))
                        <li class="nav-link {{ session('ModuleActive') == 'post' ? 'active' : '' }}">
                            @if (Auth::guard('admin')->user()->hasPermissionTo('post.view', 'admin'))
                                <a href="{{ route('post.index') }}" class="text-decoration-none position-relative">
                                    <div class="nav-link-icon d-inline-flex">
                                        <i class="far fa-folder"></i>
                                    </div>
                                    Bài viết
                                </a>
                            @else
                                <div class="nav-link-icon d-inline-flex">
                                    <i class="far fa-folder"></i>
                                </div>
                                <span>Bài viết</span>
                            @endif

                            @if ($unreadPostAudit)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            @endif

                            <i
                                class="arrow fas  {{ session('ModuleActive') == 'post' ? 'fa-angle-down' : 'fa-angle-right' }}"></i>

                            <ul class="sub-menu">
                                @if (Auth::guard('admin')->user()->hasPermissionTo('post.add', 'admin'))
                                    <li><a href="{{ route('post.create') }}" class="text-decoration-none">Thêm
                                            mới</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('post.view', 'admin'))
                                    <li><a href="{{ route('post.index') }}" class="text-decoration-none">Danh
                                            sách</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('post.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('post.history') }}"
                                            class="text-decoration-none">Lịch sử</a>
                                        @if ($unreadPostAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 35%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if (Auth::guard('admin')->check() &&
                            Auth::guard('admin')->user()->hasAnyPermission([
                                    'permission.add',
                                    'permission.edit',
                                    'permission.soft_delete',
                                    'permission.hard_delete',
                                    'permission.restore',
                                    'permission.view',
                                    'permission.show',
                                    'permission.history',
                                ]))
                        <li
                            class="nav-link position-relative {{ session('ModuleActive') == 'permission' ? 'active' : '' }}">
                            @if (Auth::guard('admin')->user()->hasPermissionTo('permission.view', 'admin'))
                                <a href="{{ route('permission.index') }}" class="text-decoration-none">
                                    <div class="nav-link-icon d-inline-flex">
                                        <i class="far fa-folder"></i>
                                    </div>
                                    Phân quyền
                                </a>
                            @else
                                <div class="nav-link-icon d-inline-flex">
                                    <i class="far fa-folder"></i>
                                </div>
                                <span>Phân quyền</span>
                            @endif
                            @if ($unreadPermissionAudit || $unreadRoleAudit)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            @endif
                            <i
                                class="arrow fas  {{ session('ModuleActive') == 'permission' ? 'fa-angle-down' : 'fa-angle-right' }}"></i>

                            <ul class="sub-menu">
                                @if (Auth::guard('admin')->user()->hasPermissionTo('permission.view', 'admin'))
                                    <li><a href="{{ route('permission.index') }}"
                                            class="text-decoration-none">Quyền</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('permission.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('permission.history') }}"
                                            class="text-decoration-none">Lịch
                                            sử quyền</a>
                                        @if ($unreadPermissionAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 65%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.add', 'admin'))
                                    <li><a href="{{ route('role.create') }}" class="text-decoration-none">Thêm vai
                                            trò</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.view', 'admin'))
                                    <li><a href="{{ route('role.index') }}" class="text-decoration-none">Danh sách
                                            vai trò</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('role.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('role.history') }}"
                                            class="text-decoration-none">Lịch
                                            sử vai trò</a>
                                        @if ($unreadRoleAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 65%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif

                            </ul>
                        </li>
                    @endif

                    @if (Auth::guard('admin')->check() &&
                            Auth::guard('admin')->user()->hasAnyPermission([
                                    'social.add',
                                    'social.edit',
                                    'social.soft_delete',
                                    'social.hard_delete',
                                    'social.restore',
                                    'social.view',
                                    'social.show',
                                    'social.history',
                                ]))
                        <li class="nav-link {{ session('ModuleActive') == 'social' ? 'active' : '' }}">
                            @if (Auth::guard('admin')->user()->hasPermissionTo('social.view', 'admin'))
                                <a href="{{ route('social.index') }}" class="text-decoration-none position-relative">
                                    <div class="nav-link-icon d-inline-flex">
                                        <i class="far fa-folder"></i>
                                    </div>
                                    Mạng xã hội
                                </a>
                            @else
                                <div class="nav-link-icon d-inline-flex">
                                    <i class="far fa-folder"></i>
                                </div>
                                <span>Mạng xã hội</span>
                            @endif

                            @if ($unreadSocialTypeAudit)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            @endif

                            <i
                                class="arrow fas  {{ session('ModuleActive') == 'social' ? 'fa-angle-down' : 'fa-angle-right' }}"></i>

                            <ul class="sub-menu">
                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.add', 'admin'))
                                    <li><a href="{{ route('social.create') }}" class="text-decoration-none">Thêm
                                            mới</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.view', 'admin'))
                                    <li><a href="{{ route('social.index') }}" class="text-decoration-none">Danh
                                            sách</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('social.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('social.history') }}"
                                            class="text-decoration-none">Lịch sử</a>
                                        @if ($unreadSocialTypeAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 35%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if (Auth::guard('admin')->check() &&
                            Auth::guard('admin')->user()->hasAnyPermission([
                                    'admin.add',
                                    'admin.edit',
                                    'admin.soft_delete',
                                    'admin.hard_delete',
                                    'admin.restore',
                                    'admin.view',
                                    'admin.show',
                                    'admin.history',
                                ]))
                        <li class="nav-link {{ session('ModuleActive') == 'admin' ? 'active' : '' }}">
                            @if (Auth::guard('admin')->user()->hasPermissionTo('admin.view', 'admin'))
                                <a href="{{ route('admin.index') }}" class="text-decoration-none position-relative">
                                    <div class="nav-link-icon d-inline-flex">
                                        <i class="far fa-folder"></i>
                                    </div>
                                    Quản trị viên
                                </a>
                            @else
                                <div class="nav-link-icon d-inline-flex">
                                    <i class="far fa-folder"></i>
                                </div>
                                <span>Quản trị viên</span>
                            @endif

                            @if ($unreadAdminAudit)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            @endif

                            <i
                                class="arrow fas  {{ session('ModuleActive') == 'admin' ? 'fa-angle-down' : 'fa-angle-right' }}"></i>

                            <ul class="sub-menu">
                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.add', 'admin'))
                                    <li><a href="{{ route('admin.create') }}" class="text-decoration-none">Thêm
                                            mới</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.view', 'admin'))
                                    <li><a href="{{ route('admin.index') }}" class="text-decoration-none">Danh
                                            sách</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('admin.history') }}"
                                            class="text-decoration-none">Lịch sử</a>
                                        @if ($unreadAdminAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 35%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('admin.view_sessions', 'admin'))
                                    <li><a href="{{ route('admin.login.history') }}" class="text-decoration-none">Lịch sử đăng nhập</a>
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                    @if (Auth::guard('admin')->check() &&
                            Auth::guard('admin')->user()->hasAnyPermission([
                                    'user.add',
                                    'user.edit',
                                    'user.soft_delete',
                                    'user.hard_delete',
                                    'user.restore',
                                    'user.view',
                                    'user.show',
                                    'user.history',
                                ]))
                        <li class="nav-link {{ session('ModuleActive') == 'user' ? 'active' : '' }}">
                            @if (Auth::guard('admin')->user()->hasPermissionTo('user.view', 'admin'))
                                <a href="{{ route('user.index') }}" class="text-decoration-none position-relative">
                                    <div class="nav-link-icon d-inline-flex">
                                        <i class="far fa-folder"></i>
                                    </div>
                                    Người dùng
                                </a>
                            @else
                                <div class="nav-link-icon d-inline-flex">
                                    <i class="far fa-folder"></i>
                                </div>
                                <span>Người dùng</span>
                            @endif

                            @if ($unreadUserAudit)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                    <span class="visually-hidden">New alerts</span>
                                </span>
                            @endif

                            <i
                                class="arrow fas  {{ session('ModuleActive') == 'user' ? 'fa-angle-down' : 'fa-angle-right' }}"></i>

                            <ul class="sub-menu">
                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.add', 'admin'))
                                    <li><a href="{{ route('user.create') }}" class="text-decoration-none">Thêm
                                            mới</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.view', 'admin'))
                                    <li><a href="{{ route('user.index') }}" class="text-decoration-none">Danh
                                            sách</a>
                                    </li>
                                @endif

                                @if (Auth::guard('admin')->user()->hasPermissionTo('user.history', 'admin'))
                                    <li class="position-relative"><a href="{{ route('user.history') }}"
                                            class="text-decoration-none">Lịch sử</a>
                                        @if ($unreadUserAudit)
                                            <span
                                                class="position-absolute translate-middle p-1 bg-danger border border-light rounded-circle"
                                                style="left: 35%; bottom: 60%;">
                                                <span class="visually-hidden">New alerts</span>
                                            </span>
                                        @endif
                                    </li>
                                @endif
                            </ul>
                        </li>
                    @endif

                </ul>
            </div>
            <div id="wp-content">
                @yield('content')
            </div>
        </div>

    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <x-notify::notify />
    @notifyJs

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script src="{{ asset('backend/js/app.js') }}"></script>

    @stack('js')

</body>

</html>
