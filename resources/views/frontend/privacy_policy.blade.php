@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('privacy-policy') }}">

    <meta name="description"
        content="Tìm hiểu chính sách bảo mật của Trạm Review. Chúng tôi cam kết bảo vệ thông tin cá nhân của bạn và sử dụng chúng một cách an toàn.">
    <meta name="author" content="Trạm Review">
    <title>Chính Sách Bảo Mật - Trạm Review</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Chính Sách Bảo Mật - Trạm Review">
    <meta property="og:description"
        content="Tìm hiểu chính sách bảo mật của Trạm Review. Chúng tôi cam kết bảo vệ thông tin cá nhân của bạn và sử dụng chúng một cách an toàn.">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('privacy-policy') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Chính Sách Bảo Mật - Trạm Review">
    <meta name="twitter:description"
        content="Tìm hiểu chính sách bảo mật của Trạm Review. Chúng tôi cam kết bảo vệ thông tin cá nhân của bạn và sử dụng chúng một cách an toàn.">

    <link rel="alternate" hreflang="vi" href="{{ route('privacy-policy') }}">

    <!-- Schema Markup: JSON-LD for About Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Trạm Review",
            "url": "{{ route('privacy-policy') }}",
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
                    "name": "Chính Sách Bảo Mật",
                    "item": "{{ route('privacy-policy') }}"
                }
            ]
        }
    </script>
@endpush

@section('content')
    <section class="content container py-4">
        <h2 class="text-center" style="color: #007bbf;">Chính Sách Bảo Mật của Trạm Review</h2>

        <p>Chúng tôi tại Trạm Review cam kết bảo vệ quyền riêng tư và thông tin cá nhân của bạn. Chính sách bảo mật này giải
            thích cách chúng tôi thu thập, sử dụng và bảo vệ thông tin cá nhân của bạn khi bạn truy cập vào trang web của
            chúng tôi.</p>

        <h3 style="color: #007bbf;">Thông tin chúng tôi thu thập</h3>
        <p>Chúng tôi có thể thu thập các thông tin sau:</p>
        <ul>
            <li>Thông tin cá nhân như tên, địa chỉ email, và số điện thoại khi bạn đăng ký hoặc liên hệ với chúng tôi.</li>
            <li>Thông tin về việc sử dụng trang web của bạn như địa chỉ IP, loại trình duyệt, và trang web bạn đã truy cập.
            </li>
            <li>Thông tin mà bạn cung cấp khi sử dụng các dịch vụ trên website, bao gồm bình luận và phản hồi.</li>
        </ul>

        <h3 style="color: #007bbf;">Cách chúng tôi sử dụng thông tin của bạn</h3>
        <p>Chúng tôi sử dụng thông tin cá nhân của bạn để:</p>
        <ul>
            <li>Cung cấp và cải thiện các dịch vụ của chúng tôi.</li>
            <li>Gửi thông tin liên quan đến sản phẩm, dịch vụ hoặc các tin tức mà bạn quan tâm.</li>
            <li>Trả lời các yêu cầu và hỗ trợ bạn khi cần thiết.</li>
        </ul>

        <h3 style="color: #007bbf;">Bảo vệ thông tin của bạn</h3>
        <p>Chúng tôi sử dụng các biện pháp bảo mật hợp lý để bảo vệ thông tin cá nhân của bạn khỏi việc truy cập trái phép
            hoặc tiết lộ. Tuy nhiên, không có hệ thống bảo mật nào hoàn toàn an toàn, vì vậy chúng tôi không thể đảm bảo
            tuyệt đối về sự an toàn của thông tin bạn cung cấp.</p>

        <h3 style="color: #007bbf;">Chia sẻ thông tin của bạn</h3>
        <p>Chúng tôi không bán hoặc chia sẻ thông tin cá nhân của bạn với bất kỳ bên thứ ba nào mà không có sự đồng ý của
            bạn, trừ khi yêu cầu bởi pháp luật hoặc các cơ quan có thẩm quyền.</p>

        <h3 style="color: #007bbf;">Liên hệ với chúng tôi</h3>
        <p>Nếu bạn có bất kỳ câu hỏi nào về chính sách bảo mật của chúng tôi, vui lòng liên hệ qua email: <a
                href="mailto:tramreviewofficial@gmail.com">tramreviewofficial@gmail.com</a></p>
    </section>
@endsection
