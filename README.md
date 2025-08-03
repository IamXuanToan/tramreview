# Trạm Review

**Trạm Review** là nền tảng chia sẻ và đánh giá sản phẩm/dịch vụ, được phát triển trên nền tảng **Laravel**, hỗ trợ giao diện trực quan, quản lý quyền người dùng, tối ưu SEO, và nhiều tính năng nâng cao khác.

---

## 🚀 Công nghệ & Thư viện sử dụng

### **1. jQuery**
- **Cài đặt:** Tích hợp sẵn trong Laravel hoặc sử dụng CDN.
- **Chức năng:** Thao tác DOM, Ajax, sự kiện, hiệu ứng.
- **Tài liệu:** [jQuery Documentation](https://jquery.com/)

---

### **2. Bootstrap 5**
- **Cài đặt:**  
  - **CDN:**  
    ```html
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.0/dist/js/bootstrap.bundle.min.js"></script>
    ```
  - **NPM:** `npm install bootstrap`
- **Chức năng:** Xây dựng giao diện responsive, mobile-first.
- **Tài liệu:** [Bootstrap 5 Documentation](https://getbootstrap.com/)

---

### **3. Spatie Laravel Permission**
- **Cài đặt:** `composer require spatie/laravel-permission`
- **Chức năng:** Quản lý phân quyền và vai trò người dùng.
- **Tài liệu:** [Spatie Documentation](https://spatie.be/docs/laravel-permission/v5)

---

### **4. Spatie Image**
- **Cài đặt:** `composer require spatie/image`
- **Chức năng:** Xử lý ảnh (resize, crop, chỉnh sửa).
- **Tài liệu:** [Spatie Image Documentation](https://spatie.be/docs/image/v3)

---

### **5. Tocbot**
- **Cài đặt (CDN):**  
    ```html
    <script src="https://cdn.jsdelivr.net/npm/tocbot@4.9.2/dist/tocbot.min.js"></script>
    ```
- **Chức năng:** Tạo bảng mục lục động cho nội dung.
- **Tài liệu:** [Tocbot Documentation](https://tscanlin.github.io/tocbot/)

---

### **6. jQuery Comment**
- **Chức năng:** Hệ thống bình luận đơn giản và dễ tích hợp.
- **Tài liệu:** [jQuery Comment Documentation](https://viima.github.io/jquery-comments/)

---

### **7. Jodit & Elfinder**
- **Chức năng:**  
  - **Jodit:** Trình soạn thảo WYSIWYG mạnh mẽ.  
  - **Elfinder:** Quản lý và tải tệp trực tiếp trong trình soạn thảo.  
- **Tài liệu:** [Jodit Docs](https://xdsoft.net/jodit/) | [Elfinder Docs](https://studio-42.github.io/elFinder/)

---

### **8. SweetAlert 2**
- **Cài đặt:**  
  - **CDN:**  
    ```html
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    ```
  - **NPM:** `npm install sweetalert2`
- **Chức năng:** Hiển thị popup cảnh báo đẹp mắt.
- **Tài liệu:** [SweetAlert2 Docs](https://sweetalert2.github.io/)

---

### **9. Popper.js**
- **Cài đặt:**  
    ```html
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    ```
  hoặc `npm install @popperjs/core`
- **Chức năng:** Tooltip, popover, dropdown menu.
- **Tài liệu:** [Popper.js Docs](https://popper.js.org/)

---

### **10. Cropperjs**
- **Cài đặt:**  
    ```html
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs/dist/cropper.min.js"></script>
    ```
  hoặc `npm install cropperjs`
- **Chức năng:** Cắt ảnh, kéo thả, zoom, xoay ảnh.
- **Tài liệu:** [Cropperjs Docs](https://github.com/fengyuanchen/cropperjs)

---

### **11. Laravel Activitylog**
- **Chức năng:** Lưu lịch sử hoạt động hệ thống.
- **Tài liệu:** [Activitylog Docs](https://spatie.be/docs/laravel-activitylog/v4)

---

### **12. Laravel Notify**
- **Cài đặt:** `composer require mckenziearts/laravel-notify`
- **Chức năng:** Hiển thị thông báo trực quan.
- **Tài liệu:** [Laravel Notify Docs](https://github.com/mckenziearts/laravel-notify)

---

### **13. Guzzle (PHP HTTP client)**
- **Cài đặt:** `composer require guzzlehttp/guzzle`
- **Chức năng:** Gửi request HTTP, tích hợp API.
- **Tài liệu:** [Guzzle Docs](https://github.com/guzzle/guzzle)

---

### **14. Laravel SEO (ralphjsmit/laravel-seo)**
- **Chức năng:** Tối ưu SEO cho website.
- **Tài liệu:** [Laravel SEO Docs](https://github.com/ralphjsmit/laravel-seo)

---

### **15. jQuery UI 1.14.1**
- **Tài liệu:** [jQuery UI Docs](https://releases.jquery.com/ui/)

---

### **16. Laravel Fulltext**
- **Lệnh:**  
    ```bash
    php artisan laravel-fulltext:one "App\Models\Post" 1
    ```
- **Tài liệu:** [Laravel Fulltext Docs](https://github.com/swisnl/laravel-fulltext)

---

### **17. Laravel Sitemap**
- **Chức năng:** Tạo sitemap tự động cho website.
- **Tài liệu:** [Laravel Sitemap Docs](https://github.com/spatie/laravel-sitemap)

---

### **18. Laravel Analytics**
- **Chức năng:** Tích hợp Google Analytics để theo dõi lượt truy cập.
- **Tài liệu:** [Laravel Analytics Docs](https://github.com/spatie/laravel-analytics)

---

### **19. Laravel Charts**
- **Chức năng:** Hiển thị biểu đồ dữ liệu trực quan.
- **Tài liệu:** [Laravel Charts Docs](https://charts.erik.cat/)
