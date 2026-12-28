<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tìm việc làm nhanh') - {{ config('jobnest.brand_name', 'JobNest') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

    <style>
    :root {
        --brand: #696cff;
        --brand-dark: #5f61e6;
        --brand-deep: #4346b8;
        --brand-soft: rgba(105, 108, 255, 0.1);
        --brand-border: rgba(105, 108, 255, 0.28);
        --ink: #384551;
        --muted: #697a8d;
        --surface: #f5f5f9;
    }

    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--ink);
        background-color: #ffffff;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    main {
        flex: 1;
    }

    section[id] {
        scroll-margin-top: 96px;
    }

    .text-brand {
        color: var(--brand) !important;
    }

    .bg-brand-soft {
        background-color: var(--brand-soft) !important;
    }

    .bg-surface {
        background-color: var(--surface) !important;
    }

    .btn-brand {
        background-color: var(--brand);
        border-color: var(--brand);
        color: #fff;
        font-weight: 600;
    }

    .btn-brand:hover {
        background-color: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #fff;
    }

    /* Floating Pill Navbar đồng bộ trang Nhà tuyển dụng */
    .navbar-float-wrap {
        position: sticky;
        top: 0;
        z-index: 1030;
        padding: 14px 12px 0;
        pointer-events: none;
    }

    .navbar-pill {
        pointer-events: auto;
        max-width: 1240px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(236, 238, 241, 0.9);
        border-radius: 999px;
        box-shadow: 0 8px 28px rgba(56, 69, 81, 0.08);
        padding: 0.55rem 0.85rem 0.55rem 1.4rem;
    }

    .navbar-pill .nav-link {
        color: #4b5563;
        font-weight: 600;
        font-size: 0.92rem;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        transition: color 0.15s ease;
    }

    .navbar-pill .nav-link:hover,
    .navbar-pill .nav-link.active {
        color: var(--brand);
    }

    .btn-pill-soft {
        background-color: #f3f4f6;
        color: #4b5563;
        border: none;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.52rem 0.95rem;
    }

    .btn-pill-soft:hover {
        background-color: #e5e7eb;
        color: var(--ink);
    }

    .btn-pill-outline {
        color: var(--brand);
        border: 1.5px solid var(--brand);
        background: #fff;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.46rem 1.15rem;
    }

    .btn-pill-outline:hover {
        background-color: var(--brand-soft);
        color: var(--brand-dark);
    }

    .btn-pill-solid {
        background-color: var(--brand);
        border: 1.5px solid var(--brand);
        color: #fff;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.32rem 0.38rem 0.32rem 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
    }

    .btn-pill-solid:hover {
        background-color: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #fff;
    }

    .btn-pill-solid .arrow-circle {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #fff;
        color: var(--brand);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
    }

    .icon-circle-btn {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #f3f4f6;
        color: var(--ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        position: relative;
        text-decoration: none;
    }

    .icon-circle-btn:hover {
        background: var(--brand-soft);
        color: var(--brand);
    }

    @media (max-width: 991.98px) {
        .navbar-pill {
            border-radius: 1.5rem;
            padding: 0.6rem 1rem;
        }
    }

    /* ===== SPECIAL JOB CARD & BADGES ===== */
    .job-card-special {
        position: relative;
        overflow: visible !important;
        border: 1px solid #eceef1;
        border-radius: 1rem;
        background: #fff;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .job-card-special:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(56, 69, 81, 0.09);
        border-color: var(--brand-border);
    }

    /* Quyền Highlight: viền và nền ánh ấm nhẹ nổi bật hẳn */
    .job-card-special.is-highlight {
        border: 1.5px solid rgba(239, 68, 68, 0.35);
        background: linear-gradient(180deg, #fffafa 0%, #ffffff 100%);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.07);
    }

    .job-card-special.is-highlight:hover {
        border-color: rgba(239, 68, 68, 0.6);
        box-shadow: 0 12px 28px rgba(239, 68, 68, 0.12);
    }

    /* Tiêu đề tô đỏ cam cho tin Highlight */
    .job-title-highlight {
        color: #e53935 !important;
    }

    .job-title-highlight:hover {
        color: #c62828 !important;
    }

    /* Huy hiệu ngọn lửa + ngôi sao ở góc trên trái card/logo */
    .job-flame-badge {
        position: absolute;
        top: -10px;
        left: -8px;
        width: 30px;
        height: 32px;
        z-index: 3;
        filter: drop-shadow(0 3px 6px rgba(234, 88, 12, 0.35));
        pointer-events: none;
    }

    /* Nhãn viên thuốc HOT & GẤP kiểu đặc */
    .badge-hot-pill {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #d32f2f 0%, #b71c1c 100%);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        line-height: 1.2;
    }

    .badge-urgent-pill {
        display: inline-flex;
        align-items: center;
        background: linear-gradient(135deg, #f57c00 0%, #e65100 100%);
        color: #ffffff;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        padding: 0.22rem 0.65rem;
        border-radius: 999px;
        line-height: 1.2;
    }

    /* Chip lương & địa điểm kiểu viên thuốc gọn gàng */
    .job-meta-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        background-color: #f1f3f5;
        color: #384551;
        font-size: 0.78rem;
        font-weight: 500;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        white-space: nowrap;
    }

    /* Nút lưu tin hình tròn viền mượt */
    .btn-save-circle {
        width: 34px;
        height: 34px;
        padding: 0;
        border-radius: 50%;
        border: 1.5px solid #d1d5db;
        background: #fff;
        color: #6b7280;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .btn-save-circle:hover {
        border-color: var(--brand);
        color: var(--brand);
        background: var(--brand-soft);
    }

    .btn-save-circle.is-saved {
        border-color: var(--brand);
        background: var(--brand);
        color: #fff;
    }
    </style>
    @stack('styles')
</head>

<body>
    @php
    $navRoute = fn (string $name, array $params = []) => \Illuminate\Support\Facades\Route::has($name)
    ? route($name, $params)
    : '#';
    $isCandidate = auth()->check() && auth()->user()->role === 'candidate';
    $isCandidateVerified = $isCandidate && auth()->user()->hasVerifiedEmail();
    $isCandidateUnverified = $isCandidate && ! auth()->user()->hasVerifiedEmail();
    @endphp

    {{-- Floating Pill Navbar --}}
    <div class="navbar-float-wrap">
        <nav class="navbar navbar-expand-lg navbar-pill">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 text-dark me-lg-3"
                href="{{ route('candidate.home') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                    style="width: 34px; height: 34px; background: var(--brand);">
                    <i class="bx bx-briefcase-alt-2 fs-5"></i>
                </span>
                <span>Job<span class="text-brand">Nest</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#candidateNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="candidateNav">
                <ul class="navbar-nav me-auto my-2 my-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('candidate.jobs.*') ? 'active' : '' }}"
                            href="{{ $navRoute('candidate.jobs.index') }}">
                            Việc làm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('candidate.companies.*') ? 'active' : '' }}"
                            href="{{ $navRoute('candidate.companies.index') }}">
                            Công ty
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('candidate.cv-builder.*') ? 'active' : '' }}"
                            href="{{ $navRoute('candidate.cv-builder.templates') }}">
                            Tạo CV
                        </a>
                    </li>
                    @if ($isCandidateVerified)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('candidate.profile.*', 'candidate.cvs.*', 'candidate.applications.*', 'candidate.saved-jobs.*', 'candidate.followed-companies.*', 'candidate.job-alerts.*', 'candidate.reports.*') ? 'active' : '' }}"
                            href="#" role="button" data-bs-toggle="dropdown">
                            Hồ sơ & Quản lý
                        </a>
                        <ul class="dropdown-menu border-0 shadow-sm rounded-4 mt-2 p-2">
                            <li><a class="dropdown-item rounded-3 py-2"
                                    href="{{ $navRoute('candidate.profile.edit') }}"><i
                                        class="bx bx-user me-2 text-brand"></i>Hồ sơ cá nhân</a></li>
                            <li><a class="dropdown-item rounded-3 py-2" href="{{ $navRoute('candidate.cvs.index') }}"><i
                                        class="bx bx-file me-2 text-brand"></i>Quản lý CV</a></li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>
                            <li><a class="dropdown-item rounded-3 py-2"
                                    href="{{ $navRoute('candidate.applications.index') }}"><i
                                        class="bx bx-send me-2 text-brand"></i>Việc đã ứng tuyển</a></li>
                            <li><a class="dropdown-item rounded-3 py-2"
                                    href="{{ $navRoute('candidate.saved-jobs.index') }}"><i
                                        class="bx bx-bookmark me-2 text-brand"></i>Việc làm đã lưu</a></li>
                            <li><a class="dropdown-item rounded-3 py-2"
                                    href="{{ $navRoute('candidate.followed-companies.index') }}"><i
                                        class="bx bx-buildings me-2 text-brand"></i>Công ty đang theo dõi</a></li>
                            <li>
                                <hr class="dropdown-divider my-1">
                            </li>

                            <li><a class="dropdown-item rounded-3 py-2"
                                    href="{{ $navRoute('candidate.reports.index') }}"><i
                                        class="bx bx-flag me-2 text-brand"></i>Báo cáo của tôi</a></li>
                        </ul>
                    </li>
                    @endif
                </ul>

                <div
                    class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('home') }}"
                        class="btn btn-pill-soft d-inline-flex align-items-center justify-content-center gap-1">
                        <i class="bx bx-building-house fs-6"></i>
                        <span>Dành cho nhà tuyển dụng</span>
                    </a>

                    @if ($isCandidateVerified)
                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <div class="dropdown">
                            <button type="button" class="icon-circle-btn position-relative border-0"
                                data-bs-toggle="dropdown" aria-expanded="false" title="Thông báo">
                                <i class="bx bx-bell fs-5"></i>
                                @if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                    style="font-size: 0.65rem;">
                                    {{ $unreadNotificationsCount > 99 ? '99+' : $unreadNotificationsCount }}
                                </span>
                                @endif
                            </button>

                            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-2"
                                style="width: 360px; max-width: 92vw; overflow: hidden;">
                                <div
                                    class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light">
                                    <span class="fw-bold small">
                                        Thông báo
                                        @if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                        <span
                                            class="badge bg-danger rounded-pill ms-1">{{ $unreadNotificationsCount }}</span>
                                        @endif
                                    </span>

                                    @if (!empty($unreadNotificationsCount) && $unreadNotificationsCount > 0)
                                    <form method="POST" action="{{ route('candidate.notifications.read-all') }}">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-link btn-sm p-0 text-decoration-none small">
                                            Đọc tất cả
                                        </button>
                                    </form>
                                    @endif
                                </div>

                                <div style="max-height: 360px; overflow-y: auto;">
                                    @forelse ($recentNotifications ?? [] as $noti)
                                    @php $meta = $noti->type_meta; @endphp
                                    <a href="{{ route('candidate.notifications.open', $noti->id) }}"
                                        class="dropdown-item px-3 py-2 border-bottom text-wrap d-flex gap-2 align-items-start {{ $noti->da_doc ? '' : 'bg-primary bg-opacity-10' }}">
                                        <span
                                            class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $meta['bg'] }}"
                                            style="width: 34px; height: 34px;">
                                            <i class="bx {{ $meta['icon'] }} fs-5"></i>
                                        </span>
                                        <div class="flex-grow-1 overflow-hidden">
                                            <div
                                                class="small {{ $noti->da_doc ? 'fw-medium text-dark' : 'fw-bold text-dark' }}">
                                                {{ $noti->tieu_de }}
                                            </div>
                                            @if ($noti->noi_dung)
                                            <div class="text-muted text-truncate" style="font-size: 0.78rem;">
                                                {{ $noti->noi_dung }}
                                            </div>
                                            @endif
                                            <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                                {{ $noti->created_at?->diffForHumans() }}
                                            </div>
                                        </div>
                                        @if (! $noti->da_doc)
                                        <span class="bg-primary rounded-circle flex-shrink-0 mt-2"
                                            style="width: 8px; height: 8px;"></span>
                                        @endif
                                    </a>
                                    @empty
                                    <div class="text-center py-4 px-3 text-muted small">
                                        <i class="bx bx-bell-off fs-2 d-block mb-1 opacity-50"></i>
                                        Chưa có thông báo nào.
                                    </div>
                                    @endforelse
                                </div>

                                <div class="text-center py-2 bg-white border-top">
                                    <a href="{{ route('candidate.notifications.index') }}"
                                        class="small fw-semibold text-brand text-decoration-none">
                                        Xem tất cả thông báo
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button
                                class="btn btn-pill-outline dropdown-toggle d-inline-flex align-items-center gap-2 py-1 px-2 pe-3"
                                type="button" data-bs-toggle="dropdown">
                                <img src="{{ auth()->user()->avatar_full_url }}" alt="Avatar"
                                    class="rounded-circle object-fit-cover" width="28" height="28">
                                <span class="text-truncate" style="max-width: 120px;">
                                    {{ auth()->user()->candidate?->ho_ten ?? auth()->user()->email }}
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-4 mt-2 p-2">
                                <li><a class="dropdown-item rounded-3 py-2"
                                        href="{{ $navRoute('candidate.profile.edit') }}"><i
                                            class="bx bx-user-circle me-2"></i>Tài khoản của tôi</a></li>
                                <li><a class="dropdown-item rounded-3 py-2"
                                        href="{{ $navRoute('candidate.cvs.index') }}"><i class="bx bx-file me-2"></i>CV
                                        của tôi</a></li>
                                <li>
                                    <hr class="dropdown-divider my-1">
                                </li>
                                <li>
                                    <form method="POST"
                                        action="{{ \Illuminate\Support\Facades\Route::has('candidate.logout') ? route('candidate.logout') : route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item rounded-3 py-2 text-danger">
                                            <i class="bx bx-log-out me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                    @elseif ($isCandidateUnverified)
                    <a href="{{ route('verification.notice') }}" class="btn btn-pill-outline text-center">
                        <i class="bx bx-envelope me-1"></i>Chờ xác thực email
                    </a>
                    <form method="POST"
                        action="{{ \Illuminate\Support\Facades\Route::has('candidate.logout') ? route('candidate.logout') : route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-pill-soft text-danger w-100">
                            <i class="bx bx-log-out me-1"></i>Đăng xuất
                        </button>
                    </form>
                    @else
                    <a href="{{ $navRoute('candidate.login') }}" class="btn btn-pill-outline text-center">Đăng nhập</a>
                    <a href="{{ $navRoute('candidate.register') }}" class="btn btn-pill-solid justify-content-center">
                        <span>Đăng ký</span>
                        <span class="arrow-circle"><i class="bx bx-right-arrow-alt"
                                style="transform: rotate(-45deg);"></i></span>
                    </a>
                    @endif
                </div>
            </div>
        </nav>
    </div>

    {{-- Flash messages --}}
    @if (session('success') || session('warning') || session('error'))
    <div class="container mt-3">
        @foreach (['success' => 'success', 'warning' => 'warning', 'error' => 'danger'] as $key => $bsClass)
        @if (session($key))
        <div class="alert alert-{{ $bsClass }} alert-dismissible fade show rounded-4 shadow-sm border-0" role="alert">
            {{ session($key) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @endforeach
    </div>
    @endif

    <main>
        @yield('content')
    </main>

    {{-- Footer dùng chung config/jobnest.php --}}
    <footer class="bg-surface border-top py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 fw-bold fs-4 text-dark mb-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                            style="width: 32px; height: 32px; background: var(--brand);">
                            <i class="bx bx-briefcase-alt-2 fs-5"></i>
                        </span>
                        <span>Job<span class="text-brand">Nest</span></span>
                    </div>
                    <p class="small text-muted mb-2">
                        Nền tảng tìm việc, tạo CV chuyên nghiệp và kết nối doanh nghiệp minh bạch.
                    </p>
                    <ul class="list-unstyled small text-muted mb-0">
                        <li>Hotline: <strong class="text-dark">{{ config('jobnest.support.hotline') }}</strong></li>
                        <li>Email: <strong class="text-dark">{{ config('jobnest.support.email') }}</strong></li>
                        <li>Giờ hỗ trợ: {{ config('jobnest.support.working_hours') }}</li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2 offset-lg-2">
                    <h6 class="fw-bold mb-3">Ứng viên</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ $navRoute('candidate.jobs.index') }}"
                                class="text-muted text-decoration-none">Tìm việc làm</a></li>
                        <li><a href="{{ $navRoute('candidate.companies.index') }}"
                                class="text-muted text-decoration-none">Danh sách công ty</a></li>
                        <li><a href="{{ $navRoute('candidate.cv-builder.templates') }}"
                                class="text-muted text-decoration-none">Tạo CV theo mẫu</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="fw-bold mb-3">Quản lý</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ $navRoute('candidate.applications.index') }}"
                                class="text-muted text-decoration-none">Việc đã ứng tuyển</a></li>
                        <li><a href="{{ $navRoute('candidate.saved-jobs.index') }}"
                                class="text-muted text-decoration-none">Việc đã lưu</a></li>
                        <li><a href="{{ $navRoute('candidate.job-alerts.index') }}"
                                class="text-muted text-decoration-none">Cảnh báo việc làm</a></li>
                    </ul>
                </div>

                <div class="col-12 col-lg-2">
                    <h6 class="fw-bold mb-3">Liên kết</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('home') }}" class="text-muted text-decoration-none">Cổng Nhà tuyển
                                dụng</a></li>
                        <li><a href="{{ $navRoute('candidate.reports.index') }}"
                                class="text-muted text-decoration-none">Gửi báo cáo / Hỗ trợ</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-top mt-4 pt-3 text-center small text-muted">
                © {{ date('Y') }} {{ config('jobnest.brand_name', 'JobNest') }}. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        const SAVE_JOB_URL_REGEX = /\/jobs\/(\d+)\/save\/?$/;

        // Toast thông báo nổi nhẹ ở góc dưới phải
        function showSaveToast(message, isError = false) {
            let container = document.getElementById('jobnest-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'jobnest-toast-container';
                container.style.cssText =
                    'position:fixed; right:20px; bottom:20px; z-index:1090; display:flex; flex-direction:column; gap:8px;';
                document.body.appendChild(container);
            }

            const toast = document.createElement('div');
            toast.className = 'shadow rounded-3 px-3 py-2 small fw-medium d-flex align-items-center gap-2';
            toast.style.cssText = isError ?
                'background:#dc3545; color:#fff; min-width:240px; transition:opacity .25s ease;' :
                'background:#1e293b; color:#fff; min-width:240px; transition:opacity .25s ease;';
            toast.innerHTML =
                `<i class="bx ${isError ? 'bx-error-circle' : 'bx-check-circle'} fs-5"></i><span>${message}</span>`;

            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 260);
            }, 2500);
        }

        // Cập nhật giao diện của tất cả nút lưu tương ứng với jobId trên trang hiện tại
        function syncSaveButtons(jobId, isSaved) {
            // Tìm tất cả form POST lưu của jobId này (kể cả form ẩn #save-job-{id})
            document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(form => {
                const action = form.getAttribute('action') || '';
                const match = action.match(SAVE_JOB_URL_REGEX);
                if (!match || Number(match[1]) !== Number(jobId)) return;

                const buttons = new Set(form.querySelectorAll('button[type="submit"]'));
                if (form.id) {
                    document.querySelectorAll(`button[form="${form.id}"]`).forEach(b => buttons.add(b));
                }

                buttons.forEach(btn => {
                    // Kiểu 1: Nút tròn trái tim (.btn-save-circle)
                    if (btn.classList.contains('btn-save-circle')) {
                        btn.classList.toggle('is-saved', isSaved);
                        btn.setAttribute('title', isSaved ? 'Bỏ lưu' : 'Lưu việc làm');
                        const icon = btn.querySelector('i');
                        if (icon) {
                            icon.classList.toggle('bxs-heart', isSaved);
                            icon.classList.toggle('bx-heart', !isSaved);
                        }
                        return;
                    }

                    // Kiểu 2: Nút bookmark ở trang chi tiết tin
                    const bookmarkIcon = btn.querySelector('.bx-bookmark, .bxs-bookmark');
                    if (bookmarkIcon) {
                        btn.classList.toggle('btn-brand', isSaved);
                        btn.classList.toggle('btn-outline-primary', !isSaved);
                        btn.innerHTML =
                            `<i class="bx ${isSaved ? 'bxs-bookmark' : 'bx-bookmark'} me-1"></i>${isSaved ? 'Đã lưu tin' : 'Lưu tin'}`;
                    }
                });
            });
        }

        document.addEventListener('submit', async function(e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;

            const action = form.getAttribute('action') || '';
            const match = action.match(SAVE_JOB_URL_REGEX);
            if (!match) return;

            e.preventDefault();

            const jobId = match[1];
            const submitter = e.submitter || form.querySelector('button[type="submit"]');
            if (submitter) submitter.disabled = true;

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': formData.get('_token') || document.querySelector(
                            'meta[name="csrf-token"]')?.content || ''
                    },
                    body: formData
                });

                if (res.status === 401) {
                    window.location.href = '/candidate/login';
                    return;
                }

                const data = await res.json();
                if (!res.ok) {
                    showSaveToast(data.message || 'Không thể thực hiện thao tác.', true);
                    return;
                }

                // 1. Cập nhật lại toàn bộ nút Lưu / Tim trên trang
                syncSaveButtons(jobId, Boolean(data.saved));

                // 2. Cập nhật số lượng trên badge (nếu đang ở trang Việc làm đã lưu hoặc có badge trên navbar)
                const totalBadge = document.getElementById('savedJobsTotalBadge');
                if (totalBadge && typeof data.total_saved === 'number') {
                    totalBadge.textContent = data.total_saved;
                }

                // 3. Nếu đang bấm "Bỏ lưu" trên trang Việc làm đã lưu -> xóa mượt thẻ khỏi DOM
                if (form.dataset.removeCard === 'true' && !data.saved) {
                    const card = form.closest('[data-saved-job-card]');
                    if (card) {
                        card.classList.add('is-removing');
                        setTimeout(() => {
                            card.remove();
                            const list = document.getElementById('savedJobsList');
                            if (list && !list.querySelector('[data-saved-job-card]')) {
                                list.innerHTML = `
                                <div class="bg-white border rounded-4 p-5 text-center">
                                    <i class="bx bx-heart fs-1 text-brand d-block mb-2"></i>
                                    <h6 class="fw-bold mb-1">Chưa có việc làm đã lưu</h6>
                                    <p class="small text-muted mb-3">Bấm vào biểu tượng trái tim hoặc nút Lưu tin để lưu lại những vị trí bạn quan tâm.</p>
                                    <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-4">
                                        Tìm việc làm ngay
                                    </a>
                                </div>`;
                            }
                        }, 240);
                    }
                }

                showSaveToast(data.message || (data.saved ? 'Đã lưu việc làm.' :
                    'Đã bỏ lưu việc làm.'));
            } catch (err) {
                showSaveToast('Có lỗi kết nối, vui lòng thử lại.', true);
            } finally {
                if (submitter) submitter.disabled = false;
            }
        });
    })();
    </script>
    <script>
    (function() {
        const FOLLOW_COMPANY_REGEX = /\/companies\/(\d+)\/follow\/?$/;

        function showFollowToast(message, isError = false) {
            let container = document.getElementById('jobnest-toast-container');
            if (!container) {
                container = document.createElement('div');
                container.id = 'jobnest-toast-container';
                container.style.cssText =
                    'position:fixed; right:20px; bottom:20px; z-index:1090; display:flex; flex-direction:column; gap:8px;';
                document.body.appendChild(container);
            }
            const toast = document.createElement('div');
            toast.className = 'shadow rounded-3 px-3 py-2 small fw-medium d-flex align-items-center gap-2';
            toast.style.cssText = isError ?
                'background:#dc3545; color:#fff; min-width:240px; transition:opacity .25s ease;' :
                'background:#1e293b; color:#fff; min-width:240px; transition:opacity .25s ease;';
            toast.innerHTML =
                `<i class="bx ${isError ? 'bx-error-circle' : 'bx-check-circle'} fs-5"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.remove(), 260);
            }, 2500);
        }

        document.addEventListener('submit', async function(e) {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;

            const action = form.getAttribute('action') || '';
            const match = action.match(FOLLOW_COMPANY_REGEX);
            if (!match) return;

            e.preventDefault();

            const companyId = match[1];
            const submitter = e.submitter || form.querySelector('button[type="submit"]');
            if (submitter) submitter.disabled = true;

            try {
                const formData = new FormData(form);
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': formData.get('_token') || document.querySelector(
                            'meta[name="csrf-token"]')?.content || ''
                    },
                    body: formData
                });

                if (res.status === 401) {
                    window.location.href = '/candidate/login';
                    return;
                }

                const data = await res.json();
                if (!res.ok) {
                    showFollowToast(data.message || 'Không thể thực hiện thao tác.', true);
                    return;
                }

                const isFollowing = Boolean(data.following);

                // 1. Đồng bộ toàn bộ nút theo dõi của công ty này trên trang
                document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(f => {
                    const m = (f.getAttribute('action') || '').match(FOLLOW_COMPANY_REGEX);
                    if (!m || Number(m[1]) !== Number(companyId)) return;

                    const btn = f.querySelector('.btn-follow-company');
                    if (!btn) return;

                    btn.classList.toggle('btn-brand', isFollowing);
                    btn.classList.toggle('is-following', isFollowing);
                    btn.classList.toggle('btn-outline-primary', !isFollowing);

                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('bx-check', isFollowing);
                        icon.classList.toggle('bx-plus', !isFollowing);
                    }

                    const textEl = btn.querySelector('.follow-text');
                    if (textEl) {
                        const isDetailBtn = textEl.textContent.includes('công ty');
                        textEl.textContent = isFollowing ? 'Đang theo dõi' : (isDetailBtn ?
                            'Theo dõi công ty' : 'Theo dõi');
                    }
                });

                // 2. Cập nhật số người theo dõi công ty ngay lập tức
                if (typeof data.followers_count === 'number') {
                    document.querySelectorAll(`[data-company-followers="${companyId}"]`).forEach(el => {
                        el.textContent = data.followers_count.toLocaleString('vi-VN');
                    });
                }

                // 3. Cập nhật badge tổng số công ty đang theo dõi
                const totalBadge = document.getElementById('followedCompaniesTotalBadge');
                if (totalBadge && typeof data.total_followed === 'number') {
                    totalBadge.textContent = data.total_followed;
                }

                // 4. Xóa mượt thẻ trên trang Công ty đang theo dõi khi bấm Bỏ theo dõi
                if (form.dataset.removeCompanyCard === 'true' && !isFollowing) {
                    const card = form.closest('[data-followed-company-card]');
                    if (card) {
                        card.style.transition = 'opacity .25s ease, transform .25s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.96)';
                        setTimeout(() => {
                            card.remove();
                            const list = document.getElementById('followedCompaniesList');
                            if (list && !list.querySelector('[data-followed-company-card]')) {
                                list.innerHTML = `
                                <div class="col-12">
                                    <div class="bg-white border rounded-4 p-5 text-center">
                                        <i class="bx bx-buildings fs-1 text-brand d-block mb-2"></i>
                                        <h6 class="fw-bold mb-1">Bạn chưa theo dõi công ty nào</h6>
                                        <p class="small text-muted mb-3">Theo dõi các doanh nghiệp bạn quan tâm để không bỏ lỡ vị trí tuyển dụng mới.</p>
                                        <a href="{{ route('candidate.companies.index') }}" class="btn btn-brand btn-sm rounded-pill px-4">
                                            Khám phá công ty
                                        </a>
                                    </div>
                                </div>`;
                            }
                        }, 240);
                    }
                }

                showFollowToast(data.message);
            } catch (err) {
                showFollowToast('Có lỗi kết nối, vui lòng thử lại.', true);
            } finally {
                if (submitter) submitter.disabled = false;
            }
        });
    })();
    </script>
    @stack('scripts')
</body>

</html>