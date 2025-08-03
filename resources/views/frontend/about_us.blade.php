@extends('layouts.app')

@push('seo')
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ route('about-us') }}">

    <meta name="description"
        content="Trạm Review là trang web chuyên đánh giá sản phẩm và dịch vụ, từ công nghệ, điện tử đến gia dụng, du lịch. Chúng tôi cam kết cung cấp những bài viết chính xác và hữu ích để người tiêu dùng có thể lựa chọn được sản phẩm và dịch vụ tốt nhất.">
    <meta name="author" content="Trạm Review">
    <title>Giới thiệu về Trạm Review - Website Đánh Giá Sản Phẩm Uy Tín</title>
    <meta name="image" content="{{ asset('storage/images/logo.png') }}">

    <meta property="og:title" content="Giới thiệu về Trạm Review - Website Đánh Giá Sản Phẩm Uy Tín">
    <meta property="og:description"
        content="Trạm Review cung cấp các bài viết đánh giá khách quan về sản phẩm, dịch vụ từ công nghệ đến gia dụng. Chúng tôi giúp bạn chọn lựa các sản phẩm chất lượng nhất.">
    <meta property="og:locale" content="vi">
    <meta property="og:image" content="{{ asset('storage/images/logo.png') }}">
    <meta property="og:url" content="{{ route('about-us') }}">
    <meta property="og:type" content="website">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('storage/images/logo.png') }}">
    <meta name="twitter:title" content="Giới thiệu về Trạm Review - Website Đánh Giá Sản Phẩm Uy Tín">
    <meta name="twitter:description"
        content="Trạm Review là trang web đánh giá sản phẩm uy tín, giúp bạn lựa chọn sản phẩm và dịch vụ tốt nhất.">

    <link rel="alternate" hreflang="vi" href="{{ route('about-us') }}">

    <!-- Schema Markup: JSON-LD for About Page -->
    <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Trạm Review",
            "url": "{{ route('about-us') }}",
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
                    "name": "Giới thiệu",
                    "item": "{{ route('about-us') }}"
                }
            ]
        }
    </script>
@endpush

@section('content')
    <section class="content container py-4">
        <div class="d-flex flex-column align-items-center justify-content-center">
            <!-- Thêm logo -->
            <img src="{{ asset('storage/images/watermark.png') }}" alt="Logo Trạm Review" class="img-fluid"
                style="width: 30rem">
        </div>

        <!-- Tiêu đề trang -->
        <h2 class="text-center" style="color: #007bbf;">Trạm Review - Website Đánh Giá Sản Phẩm Uy Tín</h2>

        <!-- Slogan -->
        <p class="text-center font-weight-bold" style="font-size: 1.2rem; color: #007bbf;">"Cung cấp thông tin chính xác,
            giúp bạn chọn lựa sản phẩm tốt nhất!"</p>

        <p style="color: black;">Trạm Review là một trang web uy tín chuyên cung cấp các bài đánh giá chi tiết và chính xác
            về các sản phẩm và dịch vụ từ nhiều lĩnh vực khác nhau, bao gồm công nghệ, điện tử, gia dụng, du lịch và nhiều
            ngành nghề khác. Mục tiêu của chúng tôi là mang đến cho người tiêu dùng những bài viết đánh giá khách quan, giúp
            họ có thể đưa ra quyết định mua sắm tốt nhất và hiệu quả nhất.</p>

        <p style="color: black;">Chúng tôi cam kết cung cấp thông tin chính xác và cập nhật liên tục về các sản phẩm và dịch
            vụ mới nhất trên thị trường. Trạm Review không chỉ đánh giá về hiệu suất, tính năng của sản phẩm, mà còn đánh
            giá về thiết kế, chất lượng, độ bền, và giá trị sử dụng. Những bài đánh giá của chúng tôi được thực hiện bởi đội
            ngũ chuyên gia, với những trải nghiệm thực tế từ người dùng, giúp bạn dễ dàng đưa ra sự lựa chọn phù hợp nhất
            với nhu cầu và ngân sách của mình.</p>

        <p style="color: black;">Với sứ mệnh giúp người tiêu dùng có thể tiếp cận những sản phẩm, dịch vụ chất lượng nhất,
            Trạm Review cung cấp các bài viết đánh giá khách quan và chi tiết. Những bài viết của chúng tôi sẽ giúp bạn hiểu
            rõ hơn về từng sản phẩm, dịch vụ và đưa ra quyết định mua sắm thông minh và hiệu quả.</p>

        <!-- Các phần tiếp theo -->
        <h2 style="color: #007bbf;">Vì sao bạn nên chọn Trạm Review?</h2>
        <p style="color: black;">Trạm Review cam kết mang đến những đánh giá khách quan, chính xác và luôn cập nhật các xu
            hướng mới nhất. Chúng tôi không nhận quảng cáo hay sự can thiệp vào các đánh giá sản phẩm để đảm bảo tính minh
            bạch. Tất cả các bài đánh giá của chúng tôi đều được thực hiện qua một quy trình nghiêm ngặt, kiểm tra bởi đội
            ngũ biên tập viên và chuyên gia.</p>

        <p style="color: black;">Trạm Review luôn đồng hành cùng bạn trong việc tìm kiếm những sản phẩm và dịch vụ tốt nhất
            trên thị trường. Chúng tôi cung cấp thông tin chi tiết và chính xác để bạn có thể đưa ra những quyết định sáng
            suốt trong việc lựa chọn sản phẩm và dịch vụ mà bạn tin tưởng.</p>

        <h2 style="color: #007bbf;">Đánh giá toàn diện về sản phẩm</h2>
        <p style="color: black;">Chúng tôi không chỉ đánh giá sản phẩm dựa trên thông số kỹ thuật mà còn đưa ra những đánh
            giá về trải nghiệm thực tế từ người dùng. Điều này giúp bạn có cái nhìn toàn diện và dễ dàng so sánh các sản
            phẩm, dịch vụ để đưa ra quyết định đúng đắn nhất.</p>

        <h2 style="color: #007bbf;">Thông tin liên hệ</h2>
        <p style="color: black;">Chúng tôi luôn sẵn sàng hỗ trợ bạn. Nếu bạn có bất kỳ câu hỏi nào hoặc cần thêm thông tin,
            vui lòng liên hệ với chúng tôi qua các kênh dưới đây:</p>
        <ul>
            <li style="color: black;">Email: <a href="mailto:tramreviewofficial@gmail.com"
                    style="color: #007bbf;">tramreviewofficial@gmail.com</a></li>
            <li style="color: black;">Fanpage: <a href="https://www.facebook.com/tramreviewdotvn" target="_blank"
                    style="color: #007bbf;">Trạm Review</a></li>
        </ul>

        <p style="color: black;">Trạm Review - Nơi bạn có thể tìm thấy những đánh giá chính xác và hữu ích về sản phẩm, dịch
            vụ!</p>
    </section>
@endsection
