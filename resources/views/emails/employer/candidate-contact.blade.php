<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>{{ $dto->subject }}</title>
</head>

<body style="margin:0; padding:24px; background-color:#f4f5f7; font-family:Arial, Helvetica, sans-serif; color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width:640px; margin:0 auto; background:#ffffff; border-radius:8px; overflow:hidden; border:1px solid #e5e7eb;">
        <tr>
            <td style="background:#696cff; padding:20px 24px; color:#ffffff;">
                <div style="font-size:18px; font-weight:bold;">{{ $dto->companyName }}</div>
                <div style="font-size:13px; opacity:0.9; margin-top:4px;">Vị trí: {{ $dto->jobTitle }}</div>
            </td>
        </tr>
        <tr>
            <td style="padding:24px; font-size:14px; line-height:1.65; color:#374151;">
                {!! $dto->bodyHtml !!}
            </td>
        </tr>
        <tr>
            <td
                style="padding:16px 24px; background:#f9fafb; border-top:1px solid #e5e7eb; font-size:12px; color:#6b7280;">
                Email này được gửi qua hệ thống tuyển dụng <strong>JobNest</strong>.<br>
                Bạn có thể bấm <strong>Trả lời (Reply)</strong> trực tiếp để phản hồi cho {{ $dto->replyToName }}
                ({{ $dto->replyToEmail }}).
            </td>
        </tr>
    </table>
</body>

</html>