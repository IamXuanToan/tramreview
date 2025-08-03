$(document).ready(function () {
    $(".menu-toggle").click(function () {
        $("#menu-responsive").slideToggle();

        // Kiểm tra nếu menu đang mở
        if ($("#menu-responsive").is(":visible")) {
            $("body").css("overflow", "hidden");
            $("html").css("overflow", "hidden");
        } else {
            $("body").css("overflow", "auto");
            $("html").css("overflow", "auto");
        }
    });

    $("#menu-toggle-close i").click(function () {
        $("#menu-responsive").slideToggle();
        $("body").css("overflow", "auto");
        $("html").css("overflow", "auto");
    });

    $(".toggle-caret").click(function (e) {
        e.preventDefault();  // Ngừng sự kiện mặc định của thẻ <a>

        var subMenu = $(this).closest('.sub-menu-toggle').find('.sub-menu-responsive');  // Lấy sub-menu con của danh mục
        var icon = $(this); // Lấy biểu tượng caret

        // Toggle sub-menu mở/đóng
        if (subMenu.is(":visible")) {
            subMenu.slideUp();  // Đóng sub-menu
            icon.removeClass("bi-caret-up").addClass("bi-caret-down"); // Thay đổi biểu tượng caret xuống
        } else {
            subMenu.slideDown(); // Mở sub-menu
            icon.removeClass("bi-caret-down").addClass("bi-caret-up"); // Thay đổi biểu tượng caret lên
        }
    });

    let tocMain = $("#toc-main");
    let commentsContainer = $("#comments-container");
    let tocContainerResponsive = $("#toc-container-responsive");
    let tocPopup = $("#toc-small-popup");
    let tocToggleBtn = $("#toggle-toc-small-open");

    let isHiddenByComments = false; // Kiểm tra nếu TOC bị ẩn bởi comments
    let isHiddenByScrollUp = true; // Kiểm tra nếu TOC bị ẩn khi chưa scroll đủ xa

    $(window).scroll(function () {
        let scroll = $(window).scrollTop();
        let tocMainOffset = tocMain.offset().top;
        let commentsContainerOffset = commentsContainer.offset().top;
        let commentsBottom = commentsContainerOffset + commentsContainer.outerHeight(); // Lấy đáy của comment

        // Khi cuộn chưa đủ xa, Ẩn TOC hoàn toàn
        if (scroll < tocMainOffset + 100) {
            if (!isHiddenByScrollUp) {
                tocContainerResponsive.stop(true, true).fadeOut();
                tocPopup.stop(true, true).fadeOut(); // Ẩn popup TOC nếu đang mở
                tocToggleBtn.hide(); // Ẩn luôn nút mở TOC
                isHiddenByScrollUp = true;
            }
        }
        // Hiện TOC khi cuộn xuống dưới `#toc-main`, nhưng chưa tới `#comments-container`
        else if (scroll >= tocMainOffset + 100 && scroll < commentsContainerOffset - 50) {
            if (isHiddenByScrollUp || isHiddenByComments) {
                tocContainerResponsive.stop(true, true).fadeIn();
                tocToggleBtn.show(); // Hiện lại nút mở TOC
                isHiddenByScrollUp = false;
                isHiddenByComments = false;
            }
        }
        // Khi cuộn đến hoặc vượt `#comments-container`, Ẩn cả TOC popup và nút mở
        else if (scroll >= commentsContainerOffset - 50) {
            if (!isHiddenByComments) {
                tocPopup.stop(true, true).fadeOut(); // Ẩn popup TOC nếu đang mở
                tocToggleBtn.fadeOut(); // Ẩn luôn nút mở TOC
                isHiddenByComments = true;
            }
        }
    });

    // Sự kiện mở popup TOC
    $("#toggle-toc-small-open").click(function () {
        tocPopup.stop(true, true).slideToggle();
        tocToggleBtn.hide(); // Ẩn nút khi popup TOC mở
    });

    // Sự kiện đóng popup TOC
    $("#toggle-toc-small-close").click(function () {
        tocPopup.stop(true, true).slideToggle();
        tocToggleBtn.show(); // Hiện lại nút mở TOC khi đóng popup
    });
});
