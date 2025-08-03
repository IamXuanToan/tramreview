# Thư viện sử dụng trong dự án

## 1. jQuery
- **Cài đặt**: Được tích hợp sẵn trong Laravel hoặc sử dụng qua CDN.
- **Mô tả**: Thư viện JavaScript phổ biến giúp thao tác với DOM dễ dàng hơn, hỗ trợ Ajax, sự kiện, hiệu ứng, và nhiều tính năng khác.
- **Tài liệu tham khảo**: [jQuery Documentation](https://jquery.com/)
  
## 2. Bootstrap 5
- **Cài đặt**: 
  - Qua CDN:
    ```html
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    ```
  - Hoặc qua NPM: `npm install bootstrap`
- **Mô tả**: Framework CSS để xây dựng giao diện web responsive và mobile-first với các thành phần UI dễ sử dụng.
- **Tài liệu tham khảo**: [Bootstrap 5 Documentation](https://getbootstrap.com/)

## 3. Spatie Laravel Permission
- **Cài đặt**: `composer require spatie/laravel-permission`
- **Mô tả**: Quản lý quyền và vai trò cho người dùng trong Laravel. Cung cấp các tính năng như phân quyền người dùng dựa trên vai trò.
- **Cấu hình**: Đăng ký middleware trong `kernel.php`, tạo bảng `permissions` và `roles`.
- **Tài liệu tham khảo**: [Spatie Laravel Permission Documentation](https://spatie.be/docs/laravel-permission/v5)

## 4. Spatie Image
- **Cài đặt**: `composer require spatie/image`
- **Mô tả**: Thư viện PHP hỗ trợ xử lý ảnh với các thao tác như resize, crop, và chỉnh sửa ảnh hiệu quả.
- **Tài liệu tham khảo**: [Spatie Image Documentation](https://spatie.be/docs/image/v3)

## 5. Tocbot
- **Cài đặt**: 
  - Qua CDN: 
    ```html
    <script src="https://cdn.jsdelivr.net/npm/tocbot@4.9.2/dist/tocbot.min.js"></script>
    ```
- **Mô tả**: Thư viện tạo bảng mục lục động cho các bài viết hoặc trang web. Tự động tạo liên kết đến các mục theo tiêu đề của nội dung.
- **Tài liệu tham khảo**: [Tocbot Documentation](https://tscanlin.github.io/tocbot/)

## 6. jQuery Comment
- **Mô tả**: Thư viện jQuery giúp tạo các hệ thống bình luận đơn giản, dễ dàng cài đặt và tích hợp vào website.
- **Tài liệu tham khảo**: [jQuery Comment Documentation](https://viima.github.io/jquery-comments/)

## 7. Jodit/Elfinder
- **Mô tả**: 
  - **Jodit**: Trình soạn thảo văn bản WYSIWYG mạnh mẽ, dễ sử dụng.
  - **Elfinder**: Trình quản lý tệp tích hợp với Jodit cho phép người dùng tải lên và quản lý tài liệu trong giao diện soạn thảo.
- **Tài liệu tham khảo**: [Jodit Documentation](https://xdsoft.net/jodit/) và [Elfinder Documentation](https://studio-42.github.io/elFinder/)

## 8. SweetAlert 2
- **Cài đặt**: 
  - Qua CDN:
    ```html
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    ```
  - Hoặc qua NPM: `npm install sweetalert2`
- **Mô tả**: Thư viện JavaScript giúp hiển thị các hộp thoại cảnh báo đẹp mắt và dễ sử dụng.
- **Tài liệu tham khảo**: [SweetAlert2 Documentation](https://sweetalert2.github.io/)

## 9. Popper.js
- **Cài đặt**: 
  - Qua CDN:
    ```html
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    ```
  - Hoặc qua NPM: `npm install @popperjs/core`
- **Mô tả**: Popper.js là thư viện giúp tạo các tooltip, popover, dropdown menu, và các component giống như vậy.
- **Tài liệu tham khảo**: [Popper.js Documentation](https://popper.js.org/)

## 10. Cropperjs
- **Cài đặt**: 
  - Qua CDN:
    ```html
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs/dist/cropper.min.js"></script>
    ```
  - Hoặc qua NPM: `npm install cropperjs`
- **Mô tả**: Thư viện JavaScript cho phép cắt ảnh dễ dàng, có hỗ trợ các tính năng như kéo thả, phóng to/thu nhỏ, xoay ảnh.
- **Tài liệu tham khảo**: [Cropperjs Documentation](https://github.com/fengyuanchen/cropperjs)

## 11. Laravel Activitylog
- **Tài liệu tham khảo**: [https://spatie.be/docs/laravel-activitylog/v4/installation-and-setup]

## 12. Laravel Notify
- **Cài đặt**: 
- B1: composer require mckenziearts/laravel-notify
- **Tài liệu tham khảo**: [https://github.com/mckenziearts/laravel-notify]

## 13. Guzzle, PHP HTTP client
- **Cài đặt**: 
- B1: composer require guzzlehttp/guzzle
- **Tài liệu tham khảo**: [https://github.com/guzzle/guzzle]

## 14. Laravel SEO ralphjsmit/laravel-seo
- **Tài liệu tham khảo**: [https://github.com/ralphjsmit/laravel-seo]

## 15. jQuery UI 1.14.1
- **Tài liệu tham khảo**: [https://releases.jquery.com/ui/]

## 16. Laravel Fulltext
- **php artisan laravel-fulltext:one "App\Models\Post" 1**
- **Tài liệu tham khảo**: [https://github.com/swisnl/laravel-fulltext]

## 17. Laravel sitemap
- **Tài liệu tham khảo**: [https://github.com/spatie/laravel-sitemap]


## 18. laravel-analytics
- **Tài liệu tham khảo**: [https://github.com/spatie/laravel-analytics]

## 18. laravel charts
- **Tài liệu tham khảo**: [https://charts.erik.cat/]