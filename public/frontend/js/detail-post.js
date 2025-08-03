$(document).ready(function () {
    // Gán ID cho các tiêu đề bên trong <article class="post-main-content">
    $("article.post-main-content h2, article.post-main-content h3, article.post-main-content h4, article.post-main-content h5").each(function () {
        var $heading = $(this);

        if (!$heading.attr("id")) {
            var headingText = $heading.text().trim(); // Lấy nội dung tiêu đề

            var headingId = headingText
                .toLowerCase()
                .normalize("NFD")
                .replace(/[\u0300-\u036f]/g, "") // Loại bỏ dấu tiếng Việt
                .replace(/[^\w\s.-]/g, "") // Giữ lại chữ cái, số, khoảng trắng, dấu chấm
                .replace(/\./g, "-") // Chuyển dấu '.' thành '-'
                .replace(/\s+/g, "-"); // Chuyển khoảng trắng thành '-'

            $heading.attr("id", headingId);
        }
    });

    // Hàm khởi tạo và quản lý mục lục theo kích thước màn hình
    function manageTocbot() {
        // Xóa tất cả tocbot trước khi khởi tạo lại
        tocbot.destroy();

        var windowWidth = $(window).width();

        if (windowWidth < 992) {
            // 🔥 Màn hình nhỏ hơn `lg` (992px) -> Chỉ dùng `#toc-reponsive`
            ["#toc", "#toc-reponsive"].forEach(function (selector) {
                if ($(selector).length) {
                    tocbot.init({
                        tocSelector: selector,
                        contentSelector: ".post-main-content",
                        headingSelector: "h2, h3, h4, h5, h6",
                        collapseDepth: 300,
                        scrollSmooth: true,
                        hasScrollSpy: true,
                        scrollSmoothOffset: -10,
                        highlightOffset: 20,
                    });
                }
            });
        } else {
            // 🔥 Màn hình lớn hơn `lg` -> Dùng `#toc` và `#toc-right`, xóa `#toc-reponsive`
            if ($("#toc-reponsive").length) {
                $("#toc-reponsive").empty(); // Xóa nội dung của `#toc-reponsive`
            }

            ["#toc", "#toc-right"].forEach(function (selector) {
                if ($(selector).length) {
                    tocbot.init({
                        tocSelector: selector,
                        contentSelector: ".post-main-content",
                        headingSelector: "h2, h3, h4, h5, h6",
                        collapseDepth: 300,
                        scrollSmooth: true,
                        hasScrollSpy: true,
                        scrollSmoothOffset: -10,
                        highlightOffset: 20,
                    });
                }
            });
        }
    }

    // Gọi `manageTocbot` khi trang tải xong
    manageTocbot();

    // Lắng nghe sự kiện resize để thay đổi khi màn hình thay đổi
    $(window).resize(function () {
        clearTimeout(this.tocbotTimeout);
        this.tocbotTimeout = setTimeout(manageTocbot, 300); // Chỉ khởi tạo lại sau khi resize xong
    });

    
});
