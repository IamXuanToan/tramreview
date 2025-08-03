$(document).ready(function () {
    // var editor_description = new Jodit("#short_description", {
    //     toolbarButtonSize: "small", // Kích thước nhỏ gọn
    //     buttons: "bold,italic,underline", // Chỉ giữ lại 3 nút
    //     toolbarAdaptive: false, // Không ẩn khi responsive
    //     height: 50, // Chiều cao editor
    //     showXPathInStatusbar: false, // Ẩn đường dẫn HTML
    //     showCharsCounter: false, // Ẩn bộ đếm ký tự
    //     showWordsCounter: false, // Ẩn bộ đếm từ
    //     showPlaceholder: true,
    // });

    var editor_description = new Jodit("#detailed_description", {
        height: 300,
        removeButtons: ["image", "video", "file"],
        uploader: { insertImageAsBase64URI: false }, // Vô hiệu hóa upload ảnh
        filebrowser: { insertImageAsBase64URI: false }, // Vô hiệu hóa upload file
    });

 
});
