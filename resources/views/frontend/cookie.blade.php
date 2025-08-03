@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('cookie') }}">

    <meta name="description" content="Trạm Review sử dụng cookie để cải thiện trải nghiệm người dùng và cung cấp các dịch vụ tốt hơn. Tìm hiểu thêm về cách chúng tôi sử dụng cookie tại đây.">
    <meta name="author" content="Trạm Review">
    <title>Cookie - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Cookie Trạm Review - Website Đánh Giá Sản Phẩm Uy Tín">
    <meta property="og:description"
        content="Trạm Review sử dụng cookie để cải thiện trải nghiệm người dùng và cung cấp các dịch vụ tốt hơn. Tìm hiểu thêm về cách chúng tôi sử dụng cookie tại đây.">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('cookie') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Cookie Trạm Review - Website Đánh Giá Sản Phẩm Uy Tín">
    <meta name="twitter:description"
        content="Trạm Review sử dụng cookie để cải thiện trải nghiệm người dùng và cung cấp các dịch vụ tốt hơn. Tìm hiểu thêm về cách chúng tôi sử dụng cookie tại đây.">

    <link rel="alternate" hreflang="vi" href="{{ route('cookie') }}">

    <!-- Schema Markup: JSON-LD for About Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Trạm Review",
            "url": "{{ route('cookie') }}",
            "logo": "{{ asset('storage/images/logo.png') }}",
            "sameAs": [
                "https://www.facebook.com/tramreviewdotvn",
                "https://twitter.com/tramreview"
            ],
            "email": "tramreviewofficial@gmail.com",
            "description": "Trạm Review là website chuyên cung cấp các bài viết đánh giá về sản phẩm, dịch vụ và nhiều lĩnh vực khác giúp người dùng đưa ra quyết định mua sắm thông minh."
        }
    </script>
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Trang chủ",
                    "item": "{{ route('home') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Cookie",
                    "item": "{{ route('cookie') }}"
                }
            ]
        }
    </script>
@endpush

@section('content')
    <section class="content container py-4">
        <h2 class="text-center" style="color: #007bbf;">Chính Sách Cookie của Trạm Review</h2>

        <p>Trạm Review sử dụng cookie để cải thiện trải nghiệm người dùng và cung cấp dịch vụ tốt hơn. Cookie là các tệp nhỏ được lưu trữ trên thiết bị của bạn khi bạn truy cập website của chúng tôi.</p>

        <h3 style="color: #007bbf;">Cookie là gì?</h3>
        <p>Cookie là các tệp văn bản nhỏ được lưu trữ trên thiết bị của bạn khi bạn truy cập các trang web. Chúng cho phép chúng tôi nhận diện thiết bị của bạn và ghi nhớ một số thông tin như các sở thích hoặc cài đặt của bạn khi bạn truy cập trang web trong lần sau.</p>

        <h3 style="color: #007bbf;">Chúng tôi sử dụng cookie để làm gì?</h3>
        <p>Trạm Review sử dụng cookie để:</p>
        <ul>
            <li>Giúp lưu trữ thông tin đăng nhập của bạn để bạn không cần phải đăng nhập lại mỗi lần truy cập.</li>
            <li>Cải thiện các tính năng và nội dung của trang web dựa trên hành vi người dùng.</li>
            <li>Phân tích dữ liệu người dùng để tối ưu hóa trải nghiệm người dùng trên trang web.</li>
        </ul>

        <h3 style="color: #007bbf;">Kiểm soát cookie</h3>
        <p>Bạn có thể kiểm soát cookie qua cài đặt trình duyệt của mình. Bạn có thể chấp nhận hoặc từ chối cookie, hoặc thiết lập trình duyệt của mình để thông báo mỗi khi có cookie được gửi đến thiết bị của bạn.</p>

        <p>Vui lòng lưu ý rằng nếu bạn từ chối cookie, một số tính năng trên trang web có thể không hoạt động chính xác.</p>

        <h3 style="color: #007bbf;">Liên hệ với chúng tôi</h3>
        <p>Nếu bạn có bất kỳ câu hỏi nào liên quan đến chính sách cookie của chúng tôi, vui lòng liên hệ qua email: <a href="mailto:tramreviewofficial@gmail.com">tramreviewofficial@gmail.com</a></p>
    </section>
@endsection
