<!-- Bên trái: Menu cá nhân (ẩn trên màn hình nhỏ) -->
<aside class="col-md-4 col-12 d-none d-md-block">
    <div class="card shadow-sm">
        <h4 class="m-3">Cài đặt tài khoản</h4>
        <ul class="list-group">
            <li
                class="list-group-item list-group-item-action p-0 {{ session('ActiveProfile') == 'profile' ? 'active' : '' }}">
                <a href="{{ route('profile.index') }}" class="text-decoration-none text-dark p-3 w-100 h-100">
                    <i class="bi bi-person-circle me-2"></i>Thông tin cá nhân
                </a>
            </li>

            <li
                class="list-group-item list-group-item-action p-0 {{ session('ActiveProfile') == 'changePass' ? 'active' : '' }}">
                <a href="{{ route('profile.changePass.form') }}"
                    class="text-decoration-none text-dark p-3 w-100 h-100">
                    <i class="bi bi-lock-fill me-2"></i>Đổi mật khẩu
                </a>
            </li>
            <li class="list-group-item list-group-item-action p-0 d-flex justify-content-between align-items-start {{ session('ActiveProfile') == 'notification' ? 'active' : '' }}">
                <a href="{{ route('notification.index') }}" class="text-decoration-none text-dark p-3 w-100 h-100">
                    <i class="bi bi-bell-fill me-2"></i>Thông báo
                </a>
                <span class="badge text-bg-secondary rounded-pill me-1 mt-1">{{ $countNotifications ?? 0 }}</span>
            </li>
            <li
                class="list-group-item list-group-item-action p-0 d-flex justify-content-between align-items-start {{ session('ActiveProfile') == 'bookmark' ? 'active' : '' }}">
                <a href="{{ route('bookmark.index') }}" class="text-decoration-none text-dark p-3 w-100 h-100">
                    <i class="bi bi-bookmark-fill me-2"></i>Bài viết đã lưu
                </a>
                <span class="badge text-bg-secondary rounded-pill me-1 mt-1">{{ $countBookmarks ?? 0 }}</span>
            </li>
            <li class="list-group-item list-group-item-action p-0">
                <a href="{{ route('logout') }}" class="text-decoration-none text-danger p-3 w-100 h-100r">
                    <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                </a>
            </li>
        </ul>
    </div>
</aside>

<!-- Menu icon nằm ngang trên màn hình nhỏ -->
<section id="profile-menu-responsive" class="d-md-none mb-3">
    <div class="card shadow-sm">
        <ul class="list-group list-group-horizontal d-flex justify-content-between gap-0">
            <li
                class="list-group-item border-0 {{ session('ActiveProfile') == 'profile' ? 'active' : '' }} text-center flex-fill d-flex align-items-center justify-content-center">
                <a href="{{ route('profile.index') }}" class="text-decoration-none text-dark">
                    <i class="bi bi-person-circle"></i>
                </a>
            </li>
            <li
                class="list-group-item border-0 {{ session('ActiveProfile') == 'changePass' ? 'active' : '' }} text-center flex-fill d-flex align-items-center justify-content-center">
                <a href="{{ route('profile.changePass.form') }}" class="text-decoration-none text-dark">
                    <i class="bi bi-lock-fill"></i>
                </a>
            </li>
            <li
                class="list-group-item border-0 position-relative {{ session('ActiveProfile') == 'notification' ? 'active' : '' }} text-center flex-fill d-flex align-items-center justify-content-center">
                <a href="{{ route('notification.index') }}" class="text-decoration-none text-dark position-relative">
                    <i class="bi bi-bell-fill"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                        {{ $countNotifications ?? 0 }}
                    </span>
                </a>
            </li>
            <li
                class="list-group-item border-0 position-relative {{ session('ActiveProfile') == 'bookmark' ? 'active' : '' }} text-center flex-fill d-flex align-items-center justify-content-center">
                <a href="{{ route('bookmark.index') }}" class="text-decoration-none text-dark position-relative">
                    <i class="bi bi-bookmark-fill"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                        {{ $countBookmarks ?? 0 }}
                    </span>
                </a>
            </li>
            <li
                class="list-group-item border-0 text-center flex-fill d-flex align-items-center justify-content-center">
                <a href="{{ route('logout') }}" class="text-decoration-none text-danger">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </li>
        </ul>
    </div>
</section>
