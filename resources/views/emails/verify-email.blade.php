<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Xác Minh Email</title>
    <style>
        /* CSS chung cho cả desktop và mobile */
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 50px;
        }

        .email-container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        h1 {
            color: #00aff3;
            font-size: 28px;
            margin-bottom: 15px;
            text-align: center;
        }

        h2 {
            font-size: 22px;
            color: #333333;
            margin-bottom: 10px;
        }

        p {
            font-size: 16px;
            color: #555555;
            line-height: 1.7;
            margin-top: 0px;
            margin-bottom: 20px;
        }

        .button {
            display: block;
            width: 250px;
            background-color: #00aff3;
            color: #ffffff;
            padding: 15px;
            text-align: center;
            border-radius: 50px;
            text-decoration: none;
            font-size: 18px;
            margin: 0 auto;
            transition: background-color 0.3s ease;
        }

        .footer {
            font-size: 14px;
            color: #888888;
            text-align: center;
            margin-top: 30px;
        }

        .extra-link {
            font-size: 14px;
            color: #888888;
            text-align: center;
        }

        hr {
            border: 0;
            border-top: 1px solid #eeeeee;
            margin-top: 30px;
            margin-bottom: 30px;
        }

        /* Media queries cho các thiết bị nhỏ (mobile) */
        @media only screen and (max-width: 600px) {
            h1 {
                font-size: 24px;
            }

            h2 {
                font-size: 20px;
            }

            p {
                font-size: 14px;
            }

            .button {
                width: 100%;
                font-size: 16px;
                padding: 12px 0;
            }

            .footer,
            .extra-link {
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <h1>Trạm Review</h1>
        <h2>Xin chào {{ $user->name ?? 'bạn' }}!</h2>
        <p>Chúng tôi đã nhận được yêu cầu xác minh tài khoản từ bạn.</p>
        <p>Để hoàn tất quá trình xác minh, vui lòng xác minh địa chỉ email của bạn bằng cách nhấp vào nút dưới đây:</p>

        <a href="{{ $verifyUrl }}" class="button" style="color: #ffffff;">Xác Minh Email</a>

        <p class="footer">
            Nếu bạn không yêu cầu xác minh này, xin vui lòng bỏ qua email này. <br />
            <a href="#" style="color: #00aff3; text-decoration: none;">Chính sách bảo mật của chúng tôi</a>.
        </p>

        <hr />

        <p class="extra-link">
            Nếu bạn gặp vấn đề khi click vào nút "Xác Minh Email", hãy sao chép dán địa chỉ bên dưới vào trình duyệt web của bạn:
            <a href="{{ $verifyUrl }}" style="color: #00aff3; text-decoration: none;">{{ $verifyUrl }}</a>
        </p>
    </div>
</body>
</html>
