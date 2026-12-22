<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu Nhà tuyển dụng - {{ config('jobnest.brand_name', 'JobNest') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center min-vh-100 py-5">
    <div class="container">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none fw-bold fs-3 text-dark">
                Job<span style="color: #696cff;">Nest</span>
                <span class="badge rounded-pill ms-1 fs-6 fw-normal"
                    style="background: rgba(105,108,255,0.12); color: #696cff;">Employer</span>
            </a>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                @include('auth.partials.reset-password-form')
            </div>
        </div>
    </div>
</body>

</html>