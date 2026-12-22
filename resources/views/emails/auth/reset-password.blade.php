<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu - {{ config('jobnest.brand_name', 'JobNest') }}</title>
</head>

<body style="margin:0; padding:0; background-color:#f5f5f9; font-family: Arial, Helvetica, sans-serif; color:#384551;">
    <table width="100%" cellpadding="0" cellspacing="0" style="padding: 32px 16px;">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width: 580px; background:#ffffff; border-radius:12px; overflow:hidden; border:1px solid #eceef1;">
                    <tr>
                        <td style="background:#696cff; padding:24px 32px; text-align:center;">
                            <h1 style="margin:0; color:#ffffff; font-size:22px;">
                                {{ config('jobnest.brand_name', 'JobNest') }}
                            </h1>
                            <p style="margin:6px 0 0; color:#e0e1ff; font-size:13px;">
                                Yêu cầu đặt lại mật khẩu tài khoản {{ $roleLabel }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <h2 style="margin:0 0 12px; font-size:18px; color:#384551;">
                                Xin chào {{ $recipientName }},
                            </h2>
                            <p style="margin:0 0 16px; font-size:14px; line-height:1.6; color:#566a7f;">
                                Chúng tôi nhận được yêu cầu đặt lại mật khẩu cho tài khoản
                                <strong>{{ $roleLabel }}</strong> của bạn tại JobNest.
                                Nhấn vào nút bên dưới để tạo mật khẩu mới:
                            </p>

                            <table cellpadding="0" cellspacing="0" style="margin:24px 0;">
                                <tr>
                                    <td align="center" style="background:#696cff; border-radius:8px;">
                                        <a href="{{ $resetUrl }}"
                                            style="display:inline-block; padding:12px 28px; color:#ffffff; text-decoration:none; font-weight:bold; font-size:14px;">
                                            Đặt lại mật khẩu
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px; font-size:13px; line-height:1.6; color:#697a8d;">
                                Đường dẫn này sẽ hết hạn sau <strong>{{ $expireMinutes }} phút</strong>.
                                Nếu nút trên không hoạt động, hãy sao chép liên kết sau vào trình duyệt:
                            </p>
                            <p style="margin:0 0 20px; font-size:12px; word-break:break-all; color:#696cff;">
                                {{ $resetUrl }}
                            </p>
                            <p style="margin:0; font-size:13px; color:#8592a3;">
                                Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này — tài khoản của bạn vẫn an
                                toàn.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td
                            style="background:#f9fafb; padding:16px 32px; text-align:center; font-size:12px; color:#8592a3; border-top:1px solid #eceef1;">
                            Hỗ trợ: {{ config('jobnest.support.hotline') }} · {{ config('jobnest.support.email') }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>