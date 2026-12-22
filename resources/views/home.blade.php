<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobNest — Nền tảng Tuyển dụng & Kết nối Nhân tài</title>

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
        font-family: 'Inter', 'Public Sans', system-ui, -apple-system, sans-serif;
        color: var(--ink);
        background-color: #ffffff;
    }

    section[id] {
        scroll-margin-top: 76px;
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

    .btn-brand-outline {
        color: var(--brand);
        border-color: var(--brand);
        background: #fff;
        font-weight: 600;
    }

    .btn-brand-outline:hover {
        background-color: var(--brand);
        border-color: var(--brand);
        color: #fff;
    }

    /* 1. Navbar */
    /* 1. Floating Pill Navbar */
    .navbar-float-wrap {
        position: sticky;
        top: 0;
        z-index: 1030;
        padding: 14px 12px 0;
        pointer-events: none;
        /* Để vùng trống hai bên vẫn cuộn/click bình thường */
    }

    .navbar-pill {
        pointer-events: auto;
        max-width: 1180px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(236, 238, 241, 0.9);
        border-radius: 999px;
        box-shadow: 0 8px 28px rgba(56, 69, 81, 0.08);
        padding: 0.55rem 0.85rem 0.55rem 1.5rem;
    }

    .navbar-pill .nav-link {
        color: #4b5563;
        font-weight: 600;
        font-size: 0.94rem;
        padding: 0.45rem 0.85rem;
        border-radius: 999px;
        transition: color 0.15s ease, background-color 0.15s ease;
    }

    .navbar-pill .nav-link:hover,
    .navbar-pill .nav-link.active {
        color: var(--brand);
        background-color: transparent;
    }

    /* Nút xám nhẹ "Dành cho người tìm việc" */
    .btn-pill-soft {
        background-color: #f3f4f6;
        color: #4b5563;
        border: none;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.55rem 1rem;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .btn-pill-soft:hover {
        background-color: #e5e7eb;
        color: var(--ink);
    }

    /* Nút viền "Đăng nhập" */
    .btn-pill-outline {
        color: var(--brand);
        border: 1.5px solid var(--brand);
        background: #fff;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.5rem 1.25rem;
        transition: all 0.15s ease;
    }

    .btn-pill-outline:hover {
        background-color: var(--brand-soft);
        color: var(--brand-dark);
        border-color: var(--brand-dark);
    }

    /* Nút đặc "Đăng ký" có vòng tròn mũi tên */
    .btn-pill-solid {
        background-color: var(--brand);
        border: 1.5px solid var(--brand);
        color: #fff;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.9rem;
        padding: 0.35rem 0.4rem 0.35rem 1.2rem;
        display: inline-flex;
        align-items: center;
        gap: 0.65rem;
        transition: background-color 0.15s ease, transform 0.15s ease;
    }

    .btn-pill-solid:hover {
        background-color: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #fff;
    }

    .btn-pill-solid .arrow-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #fff;
        color: var(--brand);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        transition: transform 0.18s ease;
    }

    .btn-pill-solid:hover .arrow-circle {
        transform: translate(1px, -1px);
    }



    /* 2. Hero */
    .hero-wrap {
        background: linear-gradient(180deg, #ffffff 0%, #f3f4ff 100%);
        padding: 4.5rem 0 0;
        position: relative;
        overflow: hidden;
    }

    .hero-stat-bar {
        background: linear-gradient(90deg, var(--brand-deep) 0%, var(--brand) 100%);
        color: #fff;
    }

    /* 3. Feature cards */
    .feature-box {
        border: 1px solid var(--brand-border);
        border-radius: 1rem;
        background: #fff;
        box-shadow: 0 10px 30px rgba(105, 108, 255, 0.08);
    }

    .mockup-panel {
        background: linear-gradient(145deg, #eef0ff 0%, #dfe2ff 100%);
        border-radius: 0.875rem;
        padding: 1.5rem;
    }

    .check-circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: var(--brand-soft);
        color: var(--brand);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 0.95rem;
    }

    /* 4. Pricing cards */
    .pricing-card {
        border: 1px solid #eceef1;
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        background: #fff;
    }

    .pricing-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 32px rgba(67, 89, 113, 0.1);
        border-color: var(--brand-border);
    }

    .pricing-card.featured {
        border: 2px solid var(--brand);
        box-shadow: 0 14px 34px rgba(105, 108, 255, 0.16);
    }

    /* 5. Support CTA banner */
    .cta-green-section {
        background: linear-gradient(135deg, var(--brand-deep) 0%, var(--brand) 100%);
        color: #fff;
    }

    /* ==================== 3. ORBIT GLOBE SECTION ==================== */
    #effectiveness {
        overflow-x: clip;
    }

    .orbit-scroll-track {
        position: relative;
        height: 240vh;
    }

    .orbit-sticky-box {
        position: sticky;
        top: 84px;
        min-height: calc(100vh - 84px);
        padding: 1rem 0 2rem;
        display: flex;
        align-items: center;
    }

    .orbit-stage {
        position: relative;
        width: 100%;
        height: 500px;
        overflow: hidden;
    }

    .orbit-globe-wrap {
        position: absolute;
        top: 0;
        left: 0;
        width: 460px;
        height: 460px;
        display: block;
        /* Không dùng flex để canvas không vỡ kích thước trên mobile */
        pointer-events: none;
    }

    .orbit-globe-canvas {
        width: 100% !important;
        height: 100% !important;
        max-width: 100%;
        max-height: 100%;
        aspect-ratio: 1 / 1;
        display: block;
        transform: rotate(-18deg);
        opacity: 0.45;
    }

    .orbit-stat-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem;
    }

    .orbit-stat-number {
        font-size: 3.4rem;
        font-weight: 800;
        line-height: 1.05;
        color: var(--brand);
        text-shadow: 0 4px 20px rgba(255, 255, 255, 0.95), 0 0 8px rgba(255, 255, 255, 0.9);
    }

    /* Đường cung tròn chỉ hiển thị nửa bên phải */
    .orbit-arc-ring {
        position: absolute;
        top: 0;
        left: 0;
        box-sizing: border-box;
        border-radius: 50%;
        border: 1.5px solid rgba(105, 108, 255, 0.38);
        pointer-events: none;
        clip-path: inset(0 0 0 50%);
        -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 18%, #000 82%, transparent 100%);
        mask-image: linear-gradient(to bottom, transparent 0%, #000 18%, #000 82%, transparent 100%);
    }

    /* Các item trượt dọc theo cung tròn */
    .orbit-item {
        position: absolute;
        top: 0;
        left: 0;
        display: flex;
        align-items: flex-start;
        gap: 1.15rem;
        width: 440px;
        max-width: 44vw;
        will-change: transform;
        transition: opacity 0.25s ease;
    }

    .orbit-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: var(--brand);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        box-shadow: 0 0 0 6px #fff, 0 8px 20px rgba(105, 108, 255, 0.28);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .orbit-item.is-focus .orbit-icon {
        transform: scale(1.1);
        box-shadow: 0 0 0 6px #fff, 0 10px 26px rgba(105, 108, 255, 0.45);
    }

    /* ==================== RESPONSIVE MOBILE & TABLET ==================== */
    @media (max-width: 991.98px) {
        .navbar-pill {
            border-radius: 1.5rem;
            padding: 0.6rem 1rem;
        }

        .orbit-scroll-track {
            height: auto;
            padding: 3rem 0;
        }

        .orbit-sticky-box {
            position: relative;
            top: auto;
            min-height: 0;
            padding: 0;
            display: block;
        }

        .orbit-stage {
            height: auto;
            overflow: visible;
        }

        .orbit-globe-wrap {
            position: relative;
            left: auto !important;
            top: auto !important;
            width: min(280px, 72vw);
            height: min(280px, 72vw);
            margin: 1.5rem auto 2rem;
        }

        .orbit-stat-number {
            font-size: 2.5rem;
        }

        .orbit-arc-ring {
            display: none;
        }

        .orbit-item {
            position: relative;
            width: 100%;
            max-width: 100%;
            transform: none !important;
            opacity: 1 !important;
            pointer-events: auto !important;
            margin-bottom: 1.5rem;
        }
    }
    </style>
</head>

<body>

    @php
    $loginUrl = Route::has('login')
    ? route('login')
    : url('/login');

    $registerUrl = Route::has('employer.register.step1')
    ? route('employer.register.step1')
    : (Route::has('employer.employer.register.step1') ? route('employer.employer.register.step1') :
    url('/employer.register.step1'));

    $dashboardUrl = Auth::check()
    ? match (Auth::user()->role) {
    'admin' => url('/admin/dashboard'),
    'employer' => url('/employer/dashboard'),
    default => url('/candidate/dashboard'),
    }
    : $registerUrl;
    @endphp

    {{-- ==================== 1. NAVBAR ==================== --}}
    <div class="navbar-float-wrap">
        <nav class="navbar navbar-expand-lg navbar-pill">
            {{-- Logo --}}
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 text-dark me-lg-4"
                href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                    style="width: 34px; height: 34px; background: var(--brand);">
                    <i class="bx bx-briefcase-alt-2 fs-5"></i>
                </span>
                <span>Job<span class="text-brand">Nest</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                {{-- Menu bên trái cạnh logo giống mẫu --}}
                <ul class="navbar-nav me-auto my-2 my-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Giới thiệu dịch vụ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#pricing">Bảng giá các gói</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#support">Hỗ trợ</a>
                    </li>
                </ul>

                {{-- Cụm nút bên phải --}}
                <div
                    class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-2 mt-lg-0">
                    <a href="{{ route('candidate.home') }}"
                        class="btn btn-pill-soft d-inline-flex align-items-center justify-content-center gap-2">
                        <i class="bx bxs-briefcase fs-6"></i>
                        <span>Dành cho người tìm việc</span>
                    </a>

                    @auth
                    <a href="{{ $dashboardUrl }}" class="btn btn-pill-solid justify-content-center">
                        <span>Trang quản trị</span>
                        <span class="arrow-circle"><i class="bx bx-right-arrow-alt"
                                style="transform: rotate(-45deg);"></i></span>
                    </a>
                    @else
                    <a href="{{ $loginUrl }}" class="btn btn-pill-outline text-center">
                        Đăng nhập
                    </a>
                    <a href="{{ $registerUrl }}" class="btn btn-pill-solid justify-content-center">
                        <span>Đăng ký</span>
                        <span class="arrow-circle"><i class="bx bx-right-arrow-alt"
                                style="transform: rotate(-45deg);"></i></span>
                    </a>
                    @endauth
                </div>
            </div>
        </nav>
    </div>

    {{-- ==================== 2. HERO SECTION ==================== --}}
    <header class="hero-wrap">
        <div class="container text-center pb-5">
            <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold bg-brand-soft text-brand">
                <i class="bx bx-check-shield me-1"></i>Nền tảng tuyển dụng dành cho Doanh nghiệp
            </span>

            <h1 class="display-5 fw-bold mx-auto mb-3" style="max-width: 780px; line-height: 1.25;">
                Đăng tin tuyển dụng miễn phí,<br>
                tìm kiếm <span class="text-brand">ứng viên chất lượng</span> nhanh chóng
            </h1>

            <p class="text-secondary mx-auto mb-4" style="max-width: 620px; font-size: 1.05rem;">
                Tối ưu quy trình tuyển dụng từ khâu đăng tin, đẩy tin lên top đến chủ động lọc và mở khóa hồ sơ ứng viên
                phù hợp nhất với doanh nghiệp của bạn.
            </p>

            <div class="d-flex flex-wrap justify-content-center gap-3 mb-5">
                <a href="{{ $dashboardUrl }}" class="btn btn-brand btn-lg px-4 shadow-sm">
                    Đăng tin ngay <i class="bx bx-right-arrow-alt ms-1"></i>
                </a>
                <a href="#pricing" class="btn btn-brand-outline btn-lg px-4">
                    Xem bảng giá gói
                </a>
            </div>

            {{-- Khung minh họa trung tâm (phong cách sạch, tối giản như ảnh mẫu) --}}
            <div class="mx-auto bg-white rounded-4 shadow-sm border p-3 p-md-4 text-start" style="max-width: 820px;">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-surface border h-100">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bx bx-edit text-brand fs-4"></i>
                                <span class="fw-bold small">Đăng tin chuẩn SEO</span>
                            </div>
                            <div class="small text-muted">Tiếp cận đúng ứng viên theo ngành nghề & khu vực.</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-surface border h-100">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bx bx-search-alt text-brand fs-4"></i>
                                <span class="fw-bold small">Săn CV chủ động</span>
                            </div>
                            <div class="small text-muted">Lọc kỹ năng, kinh nghiệm và mở khóa liên hệ tức thì.</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-3 bg-surface border h-100">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="bx bx-trending-up text-brand fs-4"></i>
                                <span class="fw-bold small">Đẩy tin Top Job</span>
                            </div>
                            <div class="small text-muted">Tăng mạnh lượt xem và hồ sơ ứng tuyển chất lượng.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dải thống kê xanh đậm dưới Hero --}}
        <div class="hero-stat-bar py-3">
            <div class="container">
                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="fs-4 fw-bold">{{ number_format($stats['candidates']) }}+</div>
                        <div class="small opacity-75">Hồ sơ ứng viên</div>
                    </div>
                    <div class="col-4 border-start border-end border-white border-opacity-25">
                        <div class="fs-4 fw-bold">{{ number_format($stats['jobs']) }}+</div>
                        <div class="small opacity-75">Tin tuyển dụng</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-4 fw-bold">{{ number_format($stats['companies']) }}+</div>
                        <div class="small opacity-75">Doanh nghiệp tham gia</div>
                    </div>
                </div>
            </div>
        </div>
    </header>


    {{-- ==================== 3. HIỆU QUẢ HƠN CÙNG JOBNEST (STICKY ORBIT SCROLL) ==================== --}}
    <section class="bg-white" id="effectiveness">
        <div class="orbit-scroll-track" id="orbitScrollTrack">
            <div class="orbit-sticky-box">
                <div class="container">
                    <div class="text-center mx-auto mb-3" style="max-width: 640px;">
                        <h2 class="fw-bold mb-2">
                            Tuyển dụng hiệu quả hơn cùng <span class="text-brand">JobNest</span>
                        </h2>
                        <p class="text-muted mb-0">
                            Mọi công cụ cần thiết giúp phòng nhân sự rút ngắn thời gian tìm người và kiểm soát ngân sách
                            rõ ràng.
                        </p>
                    </div>

                    <div class="orbit-stage" id="orbitStage">
                        {{-- Quả cầu chấm tròn xoay liên tục + chỉ số ứng viên --}}
                        <div class="orbit-globe-wrap" id="orbitGlobeWrap">
                            <canvas id="jobnestGlobeCanvas" class="orbit-globe-canvas"></canvas>
                            <div class="orbit-stat-overlay">
                                <div class="orbit-stat-number">{{ number_format(max($stats['candidates'], 1)) }}+</div>
                                <div class="fw-bold text-dark fs-6 mt-1">Ứng viên sẵn sàng kết nối</div>
                            </div>
                        </div>

                        {{-- Đường viền cung tròn --}}
                        <div class="orbit-arc-ring" id="orbitArcRing"></div>

                        {{-- 5 Item trượt dọc theo viền tròn khi cuộn chuột --}}
                        <div class="orbit-item" data-base-angle="-56">
                            <div class="orbit-icon">
                                <i class="bx bx-trending-up"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-brand mb-1">Đẩy tin ưu tiên & gắn nhãn Tin HOT nổi bật</h6>
                                <p class="small text-muted mb-0">
                                    Đưa tin tuyển dụng lên vị trí đầu trang tìm kiếm ngay khi cần tuyển gấp, tăng mạnh
                                    lượt xem và số lượng hồ sơ nộp về.
                                </p>
                            </div>
                        </div>

                        <div class="orbit-item" data-base-angle="-28">
                            <div class="orbit-icon">
                                <i class="bx bx-search-alt-2"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-brand mb-1">Chủ động tìm kiếm & lọc ứng viên chính xác</h6>
                                <p class="small text-muted mb-0">
                                    Bộ lọc đa tiêu chí theo ngành nghề, khu vực, kỹ năng và kinh nghiệm giúp HR khoanh
                                    vùng đúng ứng viên tiềm năng chỉ trong vài giây.
                                </p>
                            </div>
                        </div>

                        <div class="orbit-item is-focus" data-base-angle="0">
                            <div class="orbit-icon">
                                <i class="bx bx-slider-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-brand mb-1">Kiểm soát lượt sử dụng minh bạch theo từng gói</h6>
                                <p class="small text-muted mb-0">
                                    Theo dõi trực quan số lượt đăng tin, đẩy tin ưu tiên, tin HOT và lượt mở khóa xem CV
                                    còn lại ngay trên bảng điều khiển.
                                </p>
                            </div>
                        </div>

                        <div class="orbit-item" data-base-angle="28">
                            <div class="orbit-icon">
                                <i class="bx bx-award"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-brand mb-1">Quản lý hồ sơ ứng tuyển tập trung cho cả công ty
                                </h6>
                                <p class="small text-muted mb-0">
                                    Ứng viên đã mở khóa được đồng bộ chung theo doanh nghiệp, giúp đội ngũ HR xem lại
                                    liên hệ và file CV bất cứ lúc nào không tốn thêm lượt.
                                </p>
                            </div>
                        </div>

                        <div class="orbit-item" data-base-angle="56">
                            <div class="orbit-icon">
                                <i class="bx bx-support"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold text-brand mb-1">Hỗ trợ kỹ thuật & kích hoạt gói nhanh chóng</h6>
                                <p class="small text-muted mb-0">
                                    Gửi yêu cầu trực tiếp ngay trong hệ thống và theo dõi tiến độ xử lý minh bạch để quá
                                    trình tuyển dụng không bao giờ bị gián đoạn.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== 4. GIỚI THIỆU DỊCH VỤ (XEN KẼ 2 CỘT) ==================== --}}
    <section id="services" class="py-5 bg-surface">
        <div class="container py-2">
            <div class="text-center mx-auto mb-5" style="max-width: 650px;">
                <span class="text-uppercase fw-bold small text-brand">Giới thiệu dịch vụ</span>
                <h2 class="fw-bold mt-1 mb-2">Bộ công cụ tuyển dụng toàn diện</h2>
                <p class="text-muted mb-0">Thiết kế riêng cho quy trình tuyển dụng thực tế của doanh nghiệp từ nhỏ đến
                    lớn.</p>
            </div>

            <div class="d-grid gap-4">
                {{-- Dịch vụ 1: Đăng tin & Đẩy tin --}}
                <div class="feature-box p-4 p-lg-5">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-6">
                            <span class="badge bg-brand-soft text-brand fw-semibold mb-2 px-3 py-2">01 · Đăng tin & Hiển
                                thị nổi bật</span>
                            <h4 class="fw-bold mb-3">Đăng tin tuyển dụng & Đẩy tin ưu tiên</h4>
                            <p class="text-muted small mb-3">
                                Tạo tin tuyển dụng chuyên nghiệp, gắn nhãn tin HOT và sử dụng lượt đẩy tin ưu tiên để
                                tin đăng luôn xuất hiện ở vị trí thu hút nhất với ứng viên.
                            </p>
                            <ul class="list-unstyled small d-grid gap-2 mb-4">
                                <li class="d-flex align-items-center gap-2">
                                    <span class="check-circle"><i class="bx bx-check"></i></span>
                                    Quy trình đăng tin nhanh, phân loại rõ theo ngành nghề & địa điểm
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="check-circle"><i class="bx bx-check"></i></span>
                                    Đẩy tin lên đầu danh sách tìm kiếm khi cần tuyển gấp
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="check-circle"><i class="bx bx-check"></i></span>
                                    Gắn nhãn HOT nổi bật giúp tăng tỷ lệ nhấp và nộp hồ sơ
                                </li>
                            </ul>
                            <a href="#pricing" class="btn btn-brand btn-sm px-4 py-2">Xem gói đăng tin</a>
                        </div>
                        <div class="col-lg-6">
                            <div class="mockup-panel">
                                <div class="bg-white rounded-3 p-3 shadow-sm">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-danger">HOT</span>
                                        <span class="badge bg-brand-soft text-brand">Ưu tiên hiển thị</span>
                                    </div>
                                    <div class="fw-bold mb-1">Senior Laravel / Backend Developer</div>
                                    <div class="small text-muted mb-3">TP. Hồ Chí Minh · 20 – 35 triệu · Full-time</div>
                                    <div
                                        class="d-flex justify-content-between align-items-center pt-2 border-top small">
                                        <span class="text-brand fw-semibold"><i class="bx bx-user-check me-1"></i>24 hồ
                                            sơ ứng tuyển</span>
                                        <span class="text-muted">Đang hiển thị</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dịch vụ 2: Tìm kiếm & Mở khóa CV --}}
                <div class="feature-box p-4 p-lg-5">
                    <div class="row align-items-center g-4 flex-lg-row-reverse">
                        <div class="col-lg-6">
                            <span class="badge bg-brand-soft text-brand fw-semibold mb-2 px-3 py-2">02 · Săn nhân tài
                                chủ động</span>
                            <h4 class="fw-bold mb-3">Tìm kiếm ứng viên & Mở khóa CV linh hoạt</h4>
                            <p class="text-muted small mb-3">
                                Không cần chờ ứng viên nộp đơn. Chủ động tìm kiếm trong kho hồ sơ, xem trước năng lực
                                chuyên môn và chỉ dùng lượt mở khóa cho ứng viên phù hợp.
                            </p>
                            <ul class="list-unstyled small d-grid gap-2 mb-4">
                                <li class="d-flex align-items-center gap-2">
                                    <span class="check-circle"><i class="bx bx-check"></i></span>
                                    Lọc sâu theo ngành nghề, kỹ năng, kinh nghiệm và mức lương kỳ vọng
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="check-circle"><i class="bx bx-check"></i></span>
                                    Hỗ trợ cả mở khóa lẻ từng ứng viên và mở Full CV theo tin tuyển dụng
                                </li>
                                <li class="d-flex align-items-center gap-2">
                                    <span class="check-circle"><i class="bx bx-check"></i></span>
                                    Xem lại SĐT, Email và tải CV đính kèm không giới hạn sau khi mở khóa
                                </li>
                            </ul>
                            <a href="#pricing" class="btn btn-brand btn-sm px-4 py-2">Xem gói xem CV</a>
                        </div>
                        <div class="col-lg-6">
                            <div class="mockup-panel">
                                <div class="bg-white rounded-3 p-3 shadow-sm">
                                    <div class="d-flex align-items-center justify-content-between mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="rounded-circle bg-brand-soft text-brand fw-bold d-inline-flex align-items-center justify-content-center"
                                                style="width: 38px; height: 38px;">N</span>
                                            <div>
                                                <div class="fw-bold small">Nguyễn Minh Anh</div>
                                                <div class="text-muted" style="font-size: 0.78rem;">4 năm kinh nghiệm ·
                                                    Sẵn sàng phỏng vấn</div>
                                            </div>
                                        </div>
                                        <span class="badge bg-brand-soft text-brand"><i
                                                class="bx bx-lock-open-alt me-1"></i>Đã mở khóa</span>
                                    </div>
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        <span class="badge text-bg-light border">PHP / Laravel</span>
                                        <span class="badge text-bg-light border">MySQL</span>
                                        <span class="badge text-bg-light border">REST API</span>
                                    </div>
                                    <div class="small text-muted pt-2 border-top d-flex justify-content-between">
                                        <span><i class="bx bx-phone text-brand me-1"></i>0908 *** 412</span>
                                        <span class="text-brand fw-semibold">Xem file CV PDF →</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== 5. BẢNG GIÁ CÁC GÓI PACKAGE ==================== --}}
    <section id="pricing" class="py-5 bg-white">
        <div class="container py-2">
            <div class="text-center mx-auto mb-4" style="max-width: 660px;">
                <span class="text-uppercase fw-bold small text-brand">Bảng giá minh bạch</span>
                <h2 class="fw-bold mt-1 mb-2">Các gói dịch vụ tuyển dụng</h2>
                <p class="text-muted mb-0">
                    Chọn đúng gói theo nhu cầu đăng tin, mở khóa hồ sơ CV hoặc gói dịch vụ tổng hợp tiết kiệm chi phí.
                </p>
            </div>

            {{-- Bộ lọc tự động sinh từ Package::TYPES --}}
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" id="packageFilterBtns">
                <button type="button" class="btn btn-sm btn-brand rounded-pill px-3 active" data-filter="all">
                    Tất cả gói
                </button>
                @foreach ($packageTypes as $typeKey => $typeLabel)
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                    data-filter="{{ $typeKey }}">
                    {{ $typeLabel }}
                </button>
                @endforeach
            </div>

            <div class="row g-4 justify-content-center">
                @forelse ($packages as $pkg)
                @php
                $isFeatured = $pkg->hien_thi_noi_bat;
                $buyUrl = Auth::check() && Auth::user()->role === 'employer'
                ? route('employer.packages.index', ['loai' => $pkg->loai])
                : $registerUrl;
                @endphp

                <div class="col-md-6 col-lg-4 package-col" data-type="{{ $pkg->loai }}">
                    <div class="card pricing-card h-100 p-4 {{ $isFeatured ? 'featured' : '' }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge rounded-pill px-3 py-2 bg-brand-soft text-brand">
                                {{ $pkg->type_label }}
                            </span>
                            @if ($isFeatured)
                            <span class="badge bg-warning text-dark">
                                <i class="bx bxs-star me-1"></i>Phổ biến
                            </span>
                            @endif
                        </div>

                        <h5 class="fw-bold mb-1">{{ $pkg->ten_goi }}</h5>
                        @if ($pkg->mo_ta)
                        <p class="small text-muted mb-3">{{ $pkg->mo_ta }}</p>
                        @endif

                        <div class="my-3 pb-3 border-bottom">
                            <span class="fs-2 fw-bold text-brand">
                                {{ $pkg->gia > 0 ? number_format($pkg->gia) . 'đ' : 'Miễn phí' }}
                            </span>
                            <span class="small text-muted">/ {{ $pkg->so_ngay_hieu_luc }} ngày</span>
                        </div>

                        <ul class="list-unstyled small d-grid gap-2 mb-4 flex-grow-1">
                            @if ($pkg->so_luot > 0)
                            <li class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-circle text-brand fs-5"></i>
                                <span>
                                    @if ($pkg->loai === 'xem_cv')
                                    <strong>{{ $pkg->so_luot }}</strong> lượt mở khóa xem CV lẻ
                                    @else
                                    <strong>{{ $pkg->so_luot }}</strong> lượt đăng tin tuyển dụng
                                    @endif
                                </span>
                            </li>
                            @endif

                            @if ($pkg->so_tin_xem_cv_day_du > 0)
                            <li class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-circle text-brand fs-5"></i>
                                <span><strong>{{ $pkg->so_tin_xem_cv_day_du }}</strong> tin mở khóa Full CV ứng
                                    viên</span>
                            </li>
                            @endif

                            @if ($pkg->so_tin_uu_tien > 0)
                            <li class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-circle text-brand fs-5"></i>
                                <span><strong>{{ $pkg->so_tin_uu_tien }}</strong> lượt đẩy tin ưu tiên</span>
                            </li>
                            @endif

                            @if ($pkg->so_tin_hot > 0)
                            <li class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-circle text-brand fs-5"></i>
                                <span><strong>{{ $pkg->so_tin_hot }}</strong> tin gắn nhãn HOT nổi bật</span>
                            </li>
                            @endif

                            <li class="d-flex align-items-center gap-2">
                                <i class="bx bx-check-circle text-brand fs-5"></i>
                                <span>Thời hạn hiệu lực <strong>{{ $pkg->so_ngay_hieu_luc }} ngày</strong></span>
                            </li>
                        </ul>

                        <a href="{{ $buyUrl }}"
                            class="btn {{ $isFeatured ? 'btn-brand' : 'btn-brand-outline' }} w-100 py-2">
                            {{ Auth::check() && Auth::user()->role === 'employer' ? 'Mua gói ngay' : 'Đăng ký để mua gói' }}
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4 text-muted">
                    Hiện chưa có gói dịch vụ nào đang mở bán.
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ==================== 6. KHỐI HỖ TRỢ & CTA XANH ĐẬM ==================== --}}
    <section id="support" class="cta-green-section py-5">
        <div class="container py-3">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge bg-white bg-opacity-25 text-white fw-semibold mb-3 px-3 py-2">
                        <i class="bx bx-support me-1"></i>Hỗ trợ Nhà tuyển dụng
                    </span>
                    <h2 class="fw-bold text-white mb-3">
                        Sẵn sàng đồng hành cùng kế hoạch tuyển dụng của doanh nghiệp bạn
                    </h2>
                    <p class="text-white-50 mb-4">
                        Đội ngũ chăm sóc khách hàng của JobNest luôn sẵn sàng tư vấn chọn gói dịch vụ tối ưu, hỗ trợ
                        duyệt tin nhanh và giải đáp mọi vướng mắc trong quá trình sử dụng.
                    </p>

                    <div class="d-grid gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span
                                class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">
                                <i class="bx bx-phone-call fs-5 text-white"></i>
                            </span>
                            <div>
                                <div class="small text-white-50">Hotline CSKH (8:00 – 17:30, Thứ 2 – Thứ 7)</div>
                                <a href="tel:19001234"
                                    class="fw-bold text-white text-decoration-none fs-6">{{ config('jobnest.support.hotline') }}</a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <span
                                class="rounded-circle bg-white bg-opacity-25 d-inline-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">
                                <i class="bx bx-envelope fs-5 text-white"></i>
                            </span>
                            <div>
                                <div class="small text-white-50">Email hỗ trợ doanh nghiệp</div>
                                <a href="mailto:support@jobnest.vn"
                                    class="fw-bold text-white text-decoration-none fs-6">{{ config('jobnest.support.email') }}</a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card trắng bên phải giống bố cục form cuối ảnh mẫu --}}
                <div class="col-lg-5 offset-lg-1">
                    <div class="card border-0 shadow-lg rounded-4 p-4 text-dark">
                        <h5 class="fw-bold mb-1">Cần tư vấn hoặc hỗ trợ ngay?</h5>
                        <p class="small text-muted mb-4">
                            Gửi yêu cầu trực tiếp trong hệ thống hoặc đăng ký tài khoản doanh nghiệp miễn phí để bắt đầu
                            ngay hôm nay.
                        </p>

                        <div class="d-grid gap-2 mb-3">
                            @if (Auth::check() && Auth::user()->role === 'employer')
                            <a href="{{ route('employer.support.index') }}" class="btn btn-brand py-2">
                                <i class="bx bx-paper-plane me-1"></i>Gửi phiếu yêu cầu hỗ trợ
                            </a>
                            <a href="{{ route('employer.packages.index') }}" class="btn btn-brand-outline py-2">
                                Xem & Mua gói dịch vụ
                            </a>
                            @else
                            <a href="{{ $registerUrl }}" class="btn btn-brand py-2">
                                <i class="bx bx-user-plus me-1"></i>Đăng ký tài khoản Nhà tuyển dụng
                            </a>
                            <a href="{{ $loginUrl }}" class="btn btn-brand-outline py-2">
                                Đăng nhập để gửi phiếu hỗ trợ
                            </a>
                            @endif
                        </div>

                        <div class="rounded-3 bg-surface p-3 small text-muted">
                            <i class="bx bx-time-five text-brand me-1"></i>
                            Thời gian phản hồi trung bình: <strong class="text-dark">trong vòng 2 giờ làm việc</strong>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ==================== 7. FOOTER ==================== --}}
    <footer class="bg-white border-top py-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom">
                <div class="col-lg-4">
                    <a class="d-inline-flex align-items-center gap-2 fw-bold fs-4 text-dark text-decoration-none mb-2"
                        href="{{ route('home') }}">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                            style="width: 34px; height: 34px; background: var(--brand);">
                            <i class="bx bx-briefcase-alt-2 fs-5"></i>
                        </span>
                        <span>Job<span class="text-brand">Nest</span></span>
                    </a>
                    <p class="small text-muted mb-0">
                        Nền tảng tuyển dụng và kết nối nhân tài hiệu quả dành cho doanh nghiệp Việt Nam.
                    </p>
                </div>

                <div class="col-6 col-lg-2 offset-lg-2">
                    <h6 class="fw-bold mb-3">Khám phá</h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <li><a href="#services" class="text-muted text-decoration-none">Giới thiệu dịch vụ</a></li>
                        <li><a href="#pricing" class="text-muted text-decoration-none">Bảng giá các gói</a></li>
                        <li><a href="#support" class="text-muted text-decoration-none">Hỗ trợ</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h6 class="fw-bold mb-3">Tài khoản & Liên hệ</h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-0 text-muted">
                        <li><a href="{{ $loginUrl }}" class="text-muted text-decoration-none">Đăng nhập</a></li>
                        <li><a href="{{ $registerUrl }}" class="text-muted text-decoration-none">Đăng ký Nhà tuyển
                                dụng</a></li>
                        <li>Hotline: <strong class="text-dark">{{ config('jobnest.support.hotline') }}</strong> · Email:
                            <strong class="text-dark">{{ config('jobnest.support.email') }}</strong>
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted">
                <div>© {{ date('Y') }} JobNest. All rights reserved.</div>
                <div>Giải pháp tuyển dụng trực tuyến cho Doanh nghiệp</div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script type="module">
    import createGlobe from 'https://esm.sh/cobe@0.6.3';

    const canvas = document.getElementById('jobnestGlobeCanvas');
    if (canvas) {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        let currentSize = 0;
        let phi = 1.6;

        function syncCanvasSize() {
            const boxSize = Math.round(canvas.parentElement.clientWidth || 300);
            if (boxSize > 0 && boxSize !== currentSize) {
                currentSize = boxSize;
                canvas.width = currentSize * dpr;
                canvas.height = currentSize * dpr;
            }
        }

        syncCanvasSize();
        window.addEventListener('resize', syncCanvasSize);

        createGlobe(canvas, {
            devicePixelRatio: dpr,
            width: currentSize * dpr,
            height: currentSize * dpr,
            phi: phi,
            theta: 0.3,
            scale: 0.95,
            dark: 0,
            diffuse: 1.2,
            mapSamples: 18000,
            mapBrightness: 6,
            baseColor: [0.58, 0.60, 1],
            markerColor: [0.41, 0.42, 1],
            glowColor: [0.94, 0.95, 1],
            opacity: 0.72,
            markers: [{
                    location: [10.8231, 106.6297],
                    size: 0.06
                }, // TP.HCM
                {
                    location: [21.0285, 105.8542],
                    size: 0.06
                }, // Hà Nội
            ],
            onRender: (state) => {
                if (!document.hidden) {
                    phi += 0.004;
                }
                state.phi = phi;
                state.width = currentSize * dpr;
                state.height = currentSize * dpr;
            },
        });
    }
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterBtns = document.querySelectorAll('#packageFilterBtns button');
        const packageCols = document.querySelectorAll('.package-col');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const type = this.dataset.filter;

                filterBtns.forEach(b => {
                    b.classList.remove('btn-brand', 'active');
                    b.classList.add('btn-outline-secondary');
                });
                this.classList.remove('btn-outline-secondary');
                this.classList.add('btn-brand', 'active');

                packageCols.forEach(col => {
                    const matched = type === 'all' || col.dataset.type === type;
                    col.classList.toggle('d-none', !matched);
                });
            });
        });


        // ========== 2. CÁC ITEM TRƯỢT DỌC THEO VIỀN TRÒN KHI CUỘN ==========
        const orbitStage = document.getElementById('orbitStage');
        const orbitTrack = document.getElementById('orbitScrollTrack');
        const stickyTopOffset = 76;
        const orbitArc = document.getElementById('orbitArcRing');
        const globeWrap = document.getElementById('orbitGlobeWrap');
        const orbitItems = document.querySelectorAll('.orbit-item');

        let currentOffsetDeg = 0;
        let targetOffsetDeg = 0;

        function getOrbitGeometry() {
            const w = orbitStage.clientWidth;
            const h = orbitStage.clientHeight;
            const globeHalf = globeWrap.offsetWidth / 2;
            // Đảm bảo quả cầu không bị cắt mép trái trên màn hình 992px–1200px
            const cx = Math.max(globeHalf, Math.round(w * 0.22));
            const cy = Math.round(h / 2);
            // Bán kính cung tròn nằm gọn bên phải quả cầu
            const R = Math.round(Math.min(310, Math.max(globeHalf + 42, w * 0.27)));
            return {
                w,
                h,
                cx,
                cy,
                R
            };
        }

        function updateOrbitLayout() {
            if (!orbitStage) return;

            // Khi thu nhỏ xuống mobile: xóa toàn bộ inline style của desktop
            if (window.innerWidth < 992) {
                globeWrap.style.left = '';
                globeWrap.style.top = '';
                orbitItems.forEach(item => {
                    item.style.transform = '';
                    item.style.opacity = '';
                    item.style.pointerEvents = '';
                });
                return;
            }

            const {
                cx,
                cy,
                R
            } = getOrbitGeometry();

            globeWrap.style.left = (cx - globeWrap.offsetWidth / 2) + 'px';
            globeWrap.style.top = (cy - globeWrap.offsetHeight / 2) + 'px';

            orbitArc.style.width = (R * 2) + 'px';
            orbitArc.style.height = (R * 2) + 'px';
            orbitArc.style.left = (cx - R) + 'px';
            orbitArc.style.top = (cy - R) + 'px';

            currentOffsetDeg += (targetOffsetDeg - currentOffsetDeg) * 0.12;

            let closestItem = null;
            let minAbsAngle = Infinity;

            orbitItems.forEach(item => {
                const baseAngle = parseFloat(item.dataset.baseAngle || '0');
                const deg = baseAngle + currentOffsetDeg;
                const rad = (deg * Math.PI) / 180;

                const x = cx + R * Math.cos(rad);
                const y = cy + R * Math.sin(rad);

                item.style.transform =
                    `translate3d(${(x - 24).toFixed(1)}px, ${(y - 24).toFixed(1)}px, 0)`;

                const absAngle = Math.abs(deg);
                const opacity = absAngle <= 28 ? 1 : Math.max(0, 1 - (absAngle - 28) / 18);
                item.style.opacity = opacity.toFixed(2);
                item.style.pointerEvents = opacity < 0.2 ? 'none' : 'auto';

                if (absAngle < minAbsAngle) {
                    minAbsAngle = absAngle;
                    closestItem = item;
                }
            });

            orbitItems.forEach(item => item.classList.toggle('is-focus', item === closestItem));
        }

        function updateOrbitLayout() {
            if (!orbitStage || window.innerWidth < 992) return;

            const {
                cx,
                cy,
                R
            } = getOrbitGeometry();

            // Canh quả cầu và vòng cung đồng tâm
            globeWrap.style.left = (cx - globeWrap.offsetWidth / 2) + 'px';
            globeWrap.style.top = (cy - globeWrap.offsetHeight / 2) + 'px';

            orbitArc.style.width = (R * 2) + 'px';
            orbitArc.style.height = (R * 2) + 'px';
            orbitArc.style.left = (cx - R) + 'px';
            orbitArc.style.top = (cy - R) + 'px';

            // Nội suy mượt cho góc xoay khi cuộn
            currentOffsetDeg += (targetOffsetDeg - currentOffsetDeg) * 0.12;

            let closestItem = null;
            let minAbsAngle = Infinity;

            orbitItems.forEach(item => {
                const baseAngle = parseFloat(item.dataset.baseAngle || '0');
                const deg = baseAngle + currentOffsetDeg;
                const rad = (deg * Math.PI) / 180;

                // Tọa độ tâm icon nằm chính xác trên đường tròn bán kính R
                const x = cx + R * Math.cos(rad);
                const y = cy + R * Math.sin(rad);

                // Dịch -24px (nửa kích thước icon 48x48) để tâm icon trùng khớp đường viền
                item.style.transform =
                    `translate3d(${(x - 24).toFixed(1)}px, ${(y - 24).toFixed(1)}px, 0)`;

                const absAngle = Math.abs(deg);
                const opacity = absAngle <= 28 ? 1 : Math.max(0, 1 - (absAngle - 28) / 18);
                item.style.opacity = opacity.toFixed(2);
                item.style.pointerEvents = opacity < 0.2 ? 'none' : 'auto';

                if (absAngle < minAbsAngle) {
                    minAbsAngle = absAngle;
                    closestItem = item;
                }
            });

            orbitItems.forEach(item => item.classList.toggle('is-focus', item === closestItem));
        }

        function computeScrollTarget() {
            if (!orbitTrack || !orbitStage || window.innerWidth < 992) return;
            const rect = orbitTrack.getBoundingClientRect();
            const scrollable = orbitTrack.offsetHeight - (window.innerHeight - stickyTopOffset);
            if (scrollable <= 0) return;

            // progress: 0 (vừa ghim) -> 1 (hết quãng đường ghim)
            const scrolled = stickyTopOffset - rect.top;
            const progress = Math.max(0, Math.min(1, scrolled / scrollable));

            // Mục 1 (-56°) xoay vào giữa (0°) khi progress = 0
            // Mục 5 (+56°) xoay vào giữa (0°) khi progress = 1
            targetOffsetDeg = 56 - progress * 112;
        }

        function orbitTick() {
            updateOrbitLayout();
            requestAnimationFrame(orbitTick);
        }

        window.addEventListener('scroll', computeScrollTarget, {
            passive: true
        });
        window.addEventListener('resize', () => {
            computeScrollTarget();
            updateOrbitLayout();
        });

        computeScrollTarget();
        orbitTick();
    });
    </script>
</body>

</html>