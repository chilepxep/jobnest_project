@php
$employerBrand = config('jobnest.employer_brand_name', 'Tuyendungso1');
@endphp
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
        position: relative;
        margin-top: -82px;
        /* Kéo nền ảnh lên sát mép trên để Pill Navbar nổi phía trên */
        padding-top: 132px;
        min-height: 620px;
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        overflow: hidden;
        background: linear-gradient(180deg, #f8f9ff 0%, #eef0ff 100%);
    }



    .hero-bg-media {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center bottom;
        z-index: 0;
        pointer-events: none;
    }

    /* Lớp phủ mờ nhẹ ở nửa trên giúp chữ đè lên ảnh luôn rõ nét */
    .hero-top-scrim {
        position: absolute;
        inset: 0;
        z-index: 1;
        background: linear-gradient(180deg,
                rgba(255, 255, 255, 0.88) 0%,
                rgba(255, 255, 255, 0.62) 38%,
                rgba(255, 255, 255, 0.06) 72%,
                rgba(255, 255, 255, 0) 100%);
        pointer-events: none;
    }

    .hero-overlay-content {
        position: relative;
        z-index: 2;
        max-width: 760px;
        margin: 0 auto;
        padding-bottom: 18rem;
        /* Chừa khoảng trống hiển thị đồ họa chính của ảnh nền bên dưới */
    }

    .hero-title-main {
        font-size: clamp(1.75rem, 3.2vw, 2.55rem);
        font-weight: 800;
        line-height: 1.3;
        color: #1e293b;
        letter-spacing: -0.02em;
        padding-top: 8px;
    }

    .hero-title-sub {
        font-size: clamp(1.35rem, 2.5vw, 2rem);
        font-weight: 800;
        line-height: 1.3;
        color: var(--brand);
    }

    .btn-hero-dark {
        background-color: #1e293b;
        border: 1.5px solid #1e293b;
        color: #ffffff;
        border-radius: 999px;
        font-weight: 600;
        padding: 0.7rem 1.6rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16);
        transition: all 0.18s ease;
    }

    .btn-hero-dark:hover {
        background-color: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
        transform: translateY(-2px);
    }

    .btn-hero-primary {
        background-color: var(--brand);
        border: 1.5px solid var(--brand);
        color: #ffffff;
        border-radius: 999px;
        font-weight: 600;
        padding: 0.7rem 1.75rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 8px 20px rgba(105, 108, 255, 0.28);
        transition: all 0.18s ease;
    }

    .btn-hero-primary:hover {
        background-color: var(--brand-dark);
        border-color: var(--brand-dark);
        color: #ffffff;
        transform: translateY(-2px);
    }

    /* Dải thống kê nền trắng tinh gọn giống mẫu */
    .hero-stat-bar {
        background: #ffffff;
        border-top: 1px solid #eceef1;
        border-bottom: 1px solid #eceef1;
        position: relative;
        z-index: 2;
    }

    .hero-stat-value {
        font-size: clamp(1.5rem, 2.4vw, 2.05rem);
        font-weight: 800;
        color: var(--brand);
        line-height: 1.15;
    }

    .hero-stat-label {
        font-size: 0.85rem;
        color: #64748b;
        margin-top: 0.25rem;
    }

    @media (max-width: 991.98px) {
        .hero-wrap {
            min-height: 460px;
            padding-top: 112px;
        }

        .hero-overlay-content {
            padding-bottom: 10rem;
        }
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

    /* ==================== 4. PRICING SECTION HIỆN ĐẠI ==================== */
    .pricing-section {
        background:
            radial-gradient(circle at 12% 10%, rgba(16, 185, 129, 0.06), transparent 36%),
            radial-gradient(circle at 88% 90%, rgba(105, 108, 255, 0.07), transparent 38%),
            #f8fafc;
    }

    /* Thanh lọc gói dạng segmented pill */
    .pricing-filter-bar {
        display: inline-flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 6px;
        padding: 6px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
    }

    #packageFilterBtns button {
        border: none !important;
        border-radius: 999px !important;
        padding: 0.48rem 1.15rem !important;
        font-weight: 600;
        font-size: 0.86rem;
        color: #475569;
        background: transparent;
        transition: all 0.2s ease;
    }

    #packageFilterBtns button:hover {
        color: #0f172a;
        background: #f1f5f9;
    }

    #packageFilterBtns button.active,
    #packageFilterBtns button.btn-brand {
        background: #1e293b !important;
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.18);
    }

    /* Thẻ gói tiêu chuẩn */
    .pricing-card {
        position: relative;
        border: 1px solid #e2e8f0;
        border-radius: 1.35rem;
        background: #ffffff;
        padding: 2rem 1.75rem 1.75rem;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.04);
        transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        overflow: hidden;
    }

    .pricing-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--brand) 0%, #10b981 100%);
        opacity: 0.75;
    }

    .pricing-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 42px rgba(15, 23, 42, 0.1);
        border-color: rgba(105, 108, 255, 0.35);
    }

    .pricing-type-pill {
        display: inline-flex;
        align-items: center;
        padding: 0.32rem 0.85rem;
        border-radius: 999px;
        font-size: 0.76rem;
        font-weight: 700;
        background: rgba(105, 108, 255, 0.1);
        color: var(--brand);
        letter-spacing: 0.2px;
    }

    .pricing-price-box {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        border-radius: 1rem;
        padding: 1rem 1.1rem;
        margin: 1.25rem 0 1.4rem;
    }

    .pricing-amount {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .pricing-currency {
        font-size: 1rem;
        font-weight: 700;
        color: #64748b;
        margin-left: 2px;
    }

    .pricing-duration {
        font-size: 0.82rem;
        color: #64748b;
        font-weight: 500;
    }

    .pricing-feature-list {
        list-style: none;
        padding: 0;
        margin: 0 0 1.75rem;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .pricing-feature-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        font-size: 0.875rem;
        color: #334155;
        line-height: 1.45;
    }

    .pricing-check {
        width: 21px;
        height: 21px;
        border-radius: 50%;
        background: rgba(16, 185, 129, 0.14);
        color: #059669;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .btn-pricing-std {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        color: #0f172a;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 0.72rem 1.25rem;
        transition: all 0.2s ease;
    }

    .btn-pricing-std:hover {
        background: #1e293b;
        border-color: #1e293b;
        color: #ffffff;
    }

    /* Thẻ gói Phổ biến (Featured - Dark Slate nổi bật) */
    .pricing-card.featured {
        background:
            radial-gradient(circle at 100% 0%, rgba(16, 185, 129, 0.22), transparent 46%),
            radial-gradient(circle at 0% 100%, rgba(105, 108, 255, 0.24), transparent 48%),
            linear-gradient(155deg, #0f172a 0%, #1e293b 100%);
        border: 1.5px solid rgba(52, 211, 153, 0.45);
        color: #ffffff;
        box-shadow: 0 24px 52px rgba(15, 23, 42, 0.24);
    }

    .pricing-card.featured::before {
        height: 5px;
        background: linear-gradient(90deg, #10b981 0%, #34d399 50%, #696cff 100%);
        opacity: 1;
    }

    @media (min-width: 992px) {
        .pricing-card.featured {
            transform: translateY(-8px);
        }

        .pricing-card.featured:hover {
            transform: translateY(-13px);
        }
    }

    .pricing-card.featured .pricing-type-pill {
        background: rgba(255, 255, 255, 0.12);
        color: #e2e8f0;
    }

    .pricing-popular-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 0.3rem 0.8rem;
        border-radius: 999px;
        font-size: 0.74rem;
        font-weight: 700;
        background: linear-gradient(90deg, #10b981 0%, #34d399 100%);
        color: #052e16;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.35);
    }

    .pricing-card.featured .pricing-price-box {
        background: rgba(255, 255, 255, 0.06);
        border-color: rgba(255, 255, 255, 0.12);
    }

    .pricing-card.featured .pricing-amount {
        color: #ffffff;
    }

    .pricing-card.featured .pricing-currency,
    .pricing-card.featured .pricing-duration {
        color: #94a3b8;
    }

    .pricing-card.featured .pricing-feature-list li {
        color: #e2e8f0;
    }

    .pricing-card.featured .pricing-check {
        background: rgba(16, 185, 129, 0.22);
        color: #34d399;
    }

    .btn-pricing-featured {
        background: linear-gradient(90deg, #059669 0%, #10b981 100%);
        border: none;
        color: #ffffff;
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.92rem;
        padding: 0.76rem 1.25rem;
        box-shadow: 0 10px 24px rgba(16, 185, 129, 0.32);
        transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
    }

    .btn-pricing-featured:hover {
        color: #ffffff;
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(16, 185, 129, 0.42);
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
        border: 1.5px solid #cbd5e1;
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
        background: #ffffff;
        color: #475569;
        border: 1.5px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        box-shadow: 0 0 0 6px #fff, 0 6px 16px rgba(15, 23, 42, 0.08);
        transition: transform 0.25s ease, box-shadow 0.25s ease, background-color 0.25s ease, color 0.25s ease, border-color 0.25s ease;
    }

    .orbit-item.is-focus .orbit-icon {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        border-color: transparent;
        transform: scale(1.12);
        box-shadow: 0 0 0 6px #fff, 0 10px 26px rgba(16, 185, 129, 0.35);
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

    /* ==================== MẠNG LƯỚI TRƯỜNG ĐẠI HỌC ĐỐI TÁC ==================== */
    .uni-network-section {
        background: #ffffff;
    }

    /* Dải logo trường hình tròn */
    .uni-logo-circle {
        width: 108px;
        height: 108px;
        border-radius: 50%;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 0.65rem;
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .uni-logo-circle:hover {
        transform: translateY(-4px);
        border-color: var(--brand);
        box-shadow: 0 12px 26px rgba(105, 108, 255, 0.14);
    }

    .uni-logo-circle img {
        width: 44px;
        height: 44px;
        object-fit: contain;
    }

    .uni-logo-fallback {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #1e293b;
        font-weight: 800;
        font-size: 0.72rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        letter-spacing: 0.3px;
    }

    .uni-logo-code {
        font-size: 0.72rem;
        font-weight: 700;
        color: #334155;
        letter-spacing: 0.3px;
    }

    /* Khung bo góc lớn phối chuyển sắc cân bằng: Xanh ngọc -> Tím nhẹ -> Slate */
    .uni-showcase-shell {
        background:
            radial-gradient(circle at 0% 0%, rgba(16, 185, 129, 0.22), transparent 52%),
            radial-gradient(circle at 100% 100%, rgba(105, 108, 255, 0.2), transparent 50%),
            linear-gradient(135deg, #e6f9f1 0%, #eef2ff 52%, #e2e8f0 100%);
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 1.5rem;
        padding: 1.5rem;
    }

    /* Card trắng 3 ô bên trái */
    .uni-feature-board {
        background: #ffffff;
        border-radius: 1.15rem;
        overflow: hidden;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .uni-feature-cell {
        padding: 1.5rem;
    }

    .uni-cell-border-end {
        border-right: 1px solid #edf2f7;
    }

    .uni-cell-border-top {
        border-top: 1px solid #edf2f7;
    }

    @media (max-width: 767.98px) {
        .uni-cell-border-end {
            border-right: none;
            border-bottom: 1px solid #edf2f7;
        }
    }

    .uni-icon-badge {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 0.85rem;
    }

    /* 3 màu chủ đạo phân bổ đều cho 3 ô nội dung */
    .uni-icon-emerald {
        background: rgba(16, 185, 129, 0.14);
        color: #059669;
    }

    .uni-icon-brand {
        background: rgba(105, 108, 255, 0.14);
        color: var(--brand);
    }

    .uni-icon-slate {
        background: rgba(30, 41, 59, 0.1);
        color: #1e293b;
    }

    .uni-feature-title {
        font-size: 0.95rem;
        font-weight: 800;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        line-height: 1.4;
        margin-bottom: 0.65rem;
    }

    /* Slider ảnh sự kiện bên phải */
    .uni-event-carousel {
        border-radius: 1.15rem;
        overflow: hidden;
        height: 100%;
        min-height: 390px;
        background: #1e293b;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.16);
    }

    .uni-event-carousel .carousel-inner,
    .uni-event-carousel .carousel-item {
        height: 100%;
        min-height: 390px;
    }

    .uni-event-img {
        width: 100%;
        height: 100%;
        min-height: 390px;
        object-fit: cover;
        display: block;
    }

    /* Fallback khi chưa bỏ ảnh sự kiện vào thư mục */
    .uni-event-fallback {
        width: 100%;
        height: 100%;
        min-height: 390px;
        padding: 2rem;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        color: #ffffff;
        position: relative;
    }

    .uni-event-fallback.ev-1 {
        background: linear-gradient(145deg, #1e293b 0%, #0f766e 55%, #10b981 100%);
    }

    .uni-event-fallback.ev-2 {
        background: linear-gradient(145deg, #0f172a 0%, #4338ca 55%, #696cff 100%);
    }

    .uni-event-fallback.ev-3 {
        background: linear-gradient(145deg, #0f172a 0%, #334155 55%, #059669 100%);
    }

    .uni-event-fallback.ev-4 {
        background: linear-gradient(145deg, #1e1b4b 0%, #1e293b 55%, #696cff 100%);
    }

    .uni-event-caption-bar {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        padding: 2.2rem 1.25rem 2.4rem;
        background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.82) 100%);
        color: #ffffff;
    }

    .uni-carousel-arrow {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.92);
        color: #1e293b;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.9;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2);
    }

    .uni-carousel-arrow:hover {
        opacity: 1;
        background: #10b981;
        color: #ffffff;
    }

    .uni-event-carousel .carousel-indicators {
        margin-bottom: 0.85rem;
    }

    .uni-event-carousel .carousel-indicators [data-bs-target] {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background-color: rgba(255, 255, 255, 0.55);
        border: none;
        margin: 0 4px;
        transition: width 0.2s ease, background-color 0.2s ease;
    }

    .uni-event-carousel .carousel-indicators .active {
        width: 22px;
        border-radius: 99px;
        background-color: #10b981;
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
                <img src="{{ asset('images/logo_jobnest.png') }}" alt="{{ $employerBrand ?? 'Tuyendungso1' }}"
                    class="rounded-3 object-fit-contain" style="height: 34px; width: auto;">
                <span>Tuyendung<span class="text-brand">so1</span></span>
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
    @php
    $employerHeroImg = collect(['hero-banner.jpg', 'hero-banner.png', 'hero-banner.webp'])
    ->map(fn ($file) => file_exists(public_path('images/employer/' . $file)) ? asset('images/employer/' . $file) : null)
    ->filter()
    ->first();
    @endphp

    <header class="hero-wrap">
        {{-- Tấm ảnh banner lớn làm nền --}}
        @if ($employerHeroImg)
        <img src="{{ $employerHeroImg }}" alt="JobNest Tuyển dụng Doanh nghiệp" class="hero-bg-media">
        <div class="hero-top-scrim"></div>
        @endif

        {{-- Nội dung tinh gọn đè lên trên ảnh --}}
        <div class="container text-center">
            <div class="hero-overlay-content">
                <h2 class="hero-title-main mb-1">
                    Tuyển dụng Ứng viên phù hợp cùng <span class="text-brand">{{ $employerBrand }}</span>
                    <i class="bx bxs-sparkles text-brand fs-4 align-top"></i>
                </h2>
                <div class="d-flex flex-wrap justify-content-center gap-3 p-2">
                    <a href="#support" class="btn btn-hero-dark">
                        <i class="bx bx-headphone fs-5"></i>
                        <span>Tư vấn tuyển dụng</span>
                    </a>
                    <a href="{{ $dashboardUrl }}" class="btn btn-hero-primary">
                        <span>Đăng tin ngay</span>
                        <i class="bx bx-right-arrow-alt fs-5"></i>
                    </a>
                </div>
            </div>
        </div>
    </header>

    {{-- Dải thống kê nền trắng sạch ngay dưới ảnh Hero --}}
    <div class="hero-stat-bar py-4">
        <div class="container">
            <div class="row text-center g-3 justify-content-center">
                <div class="col-4">
                    <div class="hero-stat-value">{{ number_format($stats['candidates']) }}+</div>
                    <div class="hero-stat-label">Ứng viên tiềm năng</div>
                </div>
                <div class="col-4 border-start border-end">
                    <div class="hero-stat-value">{{ number_format($stats['jobs']) }}+</div>
                    <div class="hero-stat-label">Tin tuyển dụng đang mở</div>
                </div>
                <div class="col-4">
                    <div class="hero-stat-value">{{ number_format($stats['companies']) }}+</div>
                    <div class="hero-stat-label">Nhà tuyển dụng tin dùng</div>
                </div>
            </div>
        </div>
    </div>


    {{-- ==================== 3. HIỆU QUẢ HƠN CÙNG JOBNEST (STICKY ORBIT SCROLL) ==================== --}}
    <section class="bg-white pt-5" id="effectiveness">
        <div class="orbit-scroll-track" id="orbitScrollTrack">
            <div class="orbit-sticky-box">
                <div class="container">
                    <div class="text-center mx-auto mb-2" style="max-width: 640px;">
                        <h2 class="fw-bold mb-2">
                            <span class="text-brand">{{ $employerBrand }} </span> thu hút hàng triệu ứng viên như thế
                            nào?
                        </h2>
                        <p class="text-muted mb-0">
                            Hơn 11 triệu ứng viên lựa chọn {{ $employerBrand }} để tìm việc, phát triển nghề nghiệp và
                            khám phá cơ hội
                            mới mỗi ngày.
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


    {{-- ==================== MẠNG LƯỚI TRƯỜNG ĐẠI HỌC ĐỐI TÁC ==================== --}}
    @php
    $uniImg = fn (string $file) => file_exists(public_path('images/employer/university/' . $file))
    ? asset('images/employer/university/' . $file)
    : null;

    $partnerUniversities = [
    ['code' => 'FTU', 'name' => 'ĐH Ngoại thương', 'file' => 'ftu.png'],
    ['code' => 'NEU', 'name' => 'ĐH Kinh tế Quốc dân', 'file' => 'neu.png'],
    ['code' => 'TMU', 'name' => 'ĐH Thương mại', 'file' => 'tmu.png'],
    ['code' => 'HUST', 'name' => 'ĐH Bách khoa Hà Nội', 'file' => 'hust.png'],
    ['code' => 'VNU', 'name' => 'ĐHQG Hà Nội', 'file' => 'vnu.png'],
    ['code' => 'VNUHCM', 'name' => 'ĐHQG TP. Hồ Chí Minh', 'file' => 'vnuhcm.png'],
    ['code' => 'UEH', 'name' => 'ĐH Kinh tế TP.HCM', 'file' => 'ueh.png'],
    ];

    $uniEvents = [
    [
    'img' => $uniImg('event-1.png'),
    'class' => 'ev-1',
    'tag' => 'Job Fair 2026',
    'title' => 'Ngày hội việc làm & Kết nối Doanh nghiệp – Sinh viên',
    'desc' => 'Quy tụ hơn 50 doanh nghiệp đối tác và hàng nghìn sinh viên năm cuối tham gia phỏng vấn trực tiếp.',
    ],
    [
    'img' => $uniImg('event-2.png'),
    'class' => 'ev-2',
    'tag' => 'Workshop CV',
    'title' => 'Chuỗi Workshop hướng nghiệp & Sửa CV 1-1 chuẩn HR',
    'desc' => 'Chuyên gia tuyển dụng đồng hành tư vấn kỹ năng viết CV và phỏng vấn thực chiến theo từng chuyên ngành.',
    ],
    [
    'img' => $uniImg('event-3.png'),
    'class' => 'ev-3',
    'tag' => 'Company Tour',
    'title' => 'Chương trình tham quan & trải nghiệm môi trường doanh nghiệp',
    'desc' => 'Giúp sinh viên tiếp cận quy trình làm việc thực tế và mở rộng cơ hội thực tập có lương.',
    ],
    ];
    @endphp

    <section id="university-network" class="uni-network-section py-5">
        <div class="container py-2">
            {{-- Tiêu đề & Mô tả --}}
            <div class="text-center mx-auto mb-4" style="max-width: 780px;">
                <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold"
                    style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bx bxs-graduation me-1"></i>Hệ sinh thái đối tác giáo dục
                </span>
                <h2 class="fw-bold mb-2" style="color: #1e293b;">
                    <span class="text-brand">{{ $employerBrand }}</span> University – Mạng lưới trường đại học đối tác
                </h2>
                <p class="text-muted mb-0" style="line-height: 1.65;">
                    {{ $employerBrand }} đồng hành tổ chức hàng trăm sự kiện, ngày hội việc làm và hội thảo hướng nghiệp
                    tại các trường Đại học, Cao đẳng trên toàn quốc — giúp doanh nghiệp tiếp cận sớm nguồn nhân lực trẻ
                    chất lượng cao.
                </p>
            </div>

            {{-- Dải logo trường đại học hình tròn --}}
            <div class="d-flex flex-wrap justify-content-center gap-3 gap-lg-4 mb-5">
                @foreach ($partnerUniversities as $uni)
                @php $logoSrc = $uniImg($uni['file']); @endphp
                <div class="uni-logo-circle" title="{{ $uni['name'] }}">
                    @if ($logoSrc)
                    <img src="{{ $logoSrc }}" alt="{{ $uni['name'] }}">
                    @else
                    <span class="uni-logo-fallback">{{ $uni['code'] }}</span>
                    @endif
                    <span class="uni-logo-code">{{ $uni['code'] }}</span>
                </div>
                @endforeach
            </div>

            {{-- Khung nội dung lớn 2 cột: 3 ô thông tin (trái) + Slider ảnh sự kiện (phải) --}}
            <div class="uni-showcase-shell">
                <div class="row g-4 align-items-stretch">
                    {{-- Cột trái: 3 ô nội dung trong card trắng --}}
                    <div class="col-lg-6">
                        <div class="uni-feature-board">
                            {{-- Hàng trên: 2 ô chia đôi --}}
                            <div class="row g-0 flex-grow-1">
                                <div class="col-md-6 uni-feature-cell uni-cell-border-end">
                                    <span class="uni-icon-badge uni-icon-emerald">
                                        <i class="bx bx-globe"></i>
                                    </span>
                                    <h3 class="uni-feature-title">
                                        Cổng việc làm mang thương hiệu nhà trường
                                    </h3>
                                    <p class="small text-muted mb-2">
                                        Xây dựng cổng việc làm dành riêng cho sinh viên trường, kết nối trực tiếp tin
                                        tuyển dụng từ doanh nghiệp.
                                    </p>
                                    <p class="small text-muted mb-0">
                                        Cung cấp bộ công cụ nghề nghiệp tùy chỉnh theo đặc thù từng khoa và ngành đào
                                        tạo.
                                    </p>
                                </div>

                                <div class="col-md-6 uni-feature-cell">
                                    <span class="uni-icon-badge uni-icon-brand">
                                        <i class="bx bx-network-chart"></i>
                                    </span>
                                    <h3 class="uni-feature-title">
                                        Các hoạt động kết nối nghề nghiệp
                                    </h3>
                                    <p class="small text-muted mb-2">
                                        Đồng tổ chức Ngày hội việc làm (Job Fair / Internship Fair) quy mô lớn ngay tại
                                        khuôn viên trường.
                                    </p>
                                    <p class="small text-muted mb-0">
                                        Tổ chức các chương trình tham quan (Company Tour), trải nghiệm môi trường làm
                                        việc thực tế tại doanh nghiệp.
                                    </p>
                                </div>
                            </div>

                            {{-- Hàng dưới: 1 ô trải ngang --}}
                            <div class="uni-feature-cell uni-cell-border-top">
                                <span class="uni-icon-badge uni-icon-slate">
                                    <i class="bx bx-chalkboard"></i>
                                </span>
                                <h3 class="uni-feature-title">
                                    Các hoạt động đào tạo và hỗ trợ sinh viên
                                </h3>
                                <p class="small text-muted mb-2">
                                    Workshop đào tạo chuyên sâu về thị trường lao động, quy trình tuyển dụng và các kỹ
                                    năng cần thiết trong bối cảnh mới.
                                </p>
                                <p class="small text-muted mb-0">
                                    Các hoạt động hướng nghiệp, tư vấn trực tiếp cùng HR doanh nghiệp: Sửa CV 1-1, Phỏng
                                    vấn thử (Mock Interview).
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Cột phải: Slider ảnh sự kiện --}}
                    <div class="col-lg-6">
                        <div id="uniEventCarousel" class="carousel slide uni-event-carousel" data-bs-ride="carousel"
                            data-bs-interval="4500">
                            <div class="carousel-indicators">
                                @foreach ($uniEvents as $idx => $ev)
                                <button type="button" data-bs-target="#uniEventCarousel" data-bs-slide-to="{{ $idx }}"
                                    class="{{ $idx === 0 ? 'active' : '' }}"
                                    aria-label="Sự kiện {{ $idx + 1 }}"></button>
                                @endforeach
                            </div>

                            <div class="carousel-inner">
                                @foreach ($uniEvents as $idx => $ev)
                                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                    @if ($ev['img'])
                                    <img src="{{ $ev['img'] }}" alt="{{ $ev['title'] }}" class="uni-event-img">
                                    <div class="uni-event-caption-bar">
                                        <span class="badge rounded-pill mb-1"
                                            style="background: #10b981;">{{ $ev['tag'] }}</span>
                                        <div class="fw-bold small">{{ $ev['title'] }}</div>
                                    </div>
                                    @else
                                    <div class="uni-event-fallback {{ $ev['class'] }}">
                                        <div class="mb-auto">
                                            <span
                                                class="badge rounded-pill px-3 py-2 bg-white bg-opacity-25 text-white">
                                                <i class="bx bx-camera me-1"></i>{{ $ev['tag'] }}
                                            </span>
                                        </div>
                                        <div>
                                            <h4 class="h5 fw-bold text-white mb-2">{{ $ev['title'] }}</h4>
                                            <p class="small text-white-50 mb-4">{{ $ev['desc'] }}</p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>

                            <button class="carousel-control-prev uni-carousel-arrow ms-3" type="button"
                                data-bs-target="#uniEventCarousel" data-bs-slide="prev">
                                <i class="bx bx-chevron-left fs-4"></i>
                                <span class="visually-hidden">Ảnh trước</span>
                            </button>
                            <button class="carousel-control-next uni-carousel-arrow me-3" type="button"
                                data-bs-target="#uniEventCarousel" data-bs-slide="next">
                                <i class="bx bx-chevron-right fs-4"></i>
                                <span class="visually-hidden">Ảnh sau</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- ==================== 4. GIỚI THIỆU DỊCH VỤ (XEN KẼ 2 CỘT) ==================== --}}
    @include('employer.partials._services_stack')


    {{-- ==================== 5. BẢNG GIÁ CÁC GÓI PACKAGE ==================== --}}
    <section id="pricing" class="pricing-section py-5">
        <div class="container py-3">
            <div class="text-center mx-auto mb-4" style="max-width: 680px;">
                <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold"
                    style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                    <i class="bx bx-purchase-tag-alt me-1"></i>Bảng giá minh bạch
                </span>
                <h2 class="fw-bold mb-2" style="color: #0f172a;">
                    Các gói dịch vụ tuyển dụng linh hoạt
                </h2>
                <p class="text-muted mb-0">
                    Chọn đúng gói theo nhu cầu đăng tin, mở khóa hồ sơ CV hoặc gói tổng hợp tiết kiệm chi phí cho doanh
                    nghiệp.
                </p>
            </div>

            {{-- Bộ lọc tự động sinh từ Package::TYPES --}}
            <div class="text-center mb-5">
                <div class="pricing-filter-bar" id="packageFilterBtns">
                    <button type="button" class="btn btn-sm btn-brand active" data-filter="all">
                        Tất cả gói
                    </button>
                    @foreach ($packageTypes as $typeKey => $typeLabel)
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-filter="{{ $typeKey }}">
                        {{ $typeLabel }}
                    </button>
                    @endforeach
                </div>
            </div>

            <div class="row g-4 justify-content-center align-items-stretch pt-lg-2">
                @php
                $paidPackages = $packages->reject(
                fn ($pkg) => strtolower((string) $pkg->ma_goi) === 'free'
                );
                @endphp

                @forelse ($paidPackages as $pkg)
                @php
                $isFeatured = (bool) $pkg->hien_thi_noi_bat;
                $buyUrl = Auth::check() && Auth::user()->role === 'employer'
                ? route('employer.packages.index', ['loai' => $pkg->loai])
                : $registerUrl;
                @endphp



                <div class="col-md-6 col-lg-4 package-col" data-type="{{ $pkg->loai }}">
                    <div class="card pricing-card h-100 d-flex flex-column {{ $isFeatured ? 'featured' : '' }}">
                        {{-- Header: Loại gói + Badge phổ biến --}}
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                            <span class="pricing-type-pill">
                                {{ $pkg->type_label }}
                            </span>
                            @if ($isFeatured)
                            <span class="pricing-popular-badge">
                                <i class="bx bxs-star"></i>Phổ biến nhất
                            </span>
                            @endif
                        </div>

                        {{-- Tên gói & mô tả --}}
                        <h5 class="fw-bold mb-1 {{ $isFeatured ? 'text-white' : 'text-dark' }}">
                            {{ $pkg->ten_goi }}
                        </h5>
                        @if ($pkg->mo_ta)
                        <p class="small mb-0 {{ $isFeatured ? 'text-white-50' : 'text-muted' }}"
                            style="min-height: 2.5rem;">
                            {{ $pkg->mo_ta }}
                        </p>
                        @endif

                        {{-- Khung giá nổi bật --}}
                        <div class="pricing-price-box">
                            <div class="d-flex align-items-baseline flex-wrap gap-1">
                                @if ($pkg->gia > 0)
                                <span class="pricing-amount">{{ number_format($pkg->gia) }}</span>
                                <span class="pricing-currency">đ</span>
                                @else
                                <span class="pricing-amount"
                                    style=`{{ $isFeatured ? 'color: #34d399;' : 'color: #059669;' }}`>
                                    Miễn phí
                                </span>
                                @endif
                                <span class="pricing-duration ms-1">/ {{ $pkg->so_ngay_hieu_luc }} ngày</span>
                            </div>
                        </div>

                        {{-- Danh sách quyền lợi --}}
                        <ul class="pricing-feature-list flex-grow-1">
                            @if ($pkg->so_luot > 0)
                            <li>
                                <span class="pricing-check"><i class="bx bx-check"></i></span>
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
                            <li>
                                <span class="pricing-check"><i class="bx bx-check"></i></span>
                                <span><strong>{{ $pkg->so_tin_xem_cv_day_du }}</strong> tin mở khóa Full CV ứng
                                    viên</span>
                            </li>
                            @endif

                            @if ($pkg->so_tin_uu_tien > 0)
                            <li>
                                <span class="pricing-check"><i class="bx bx-check"></i></span>
                                <span><strong>{{ $pkg->so_tin_uu_tien }}</strong> lượt đẩy tin ưu tiên lên Top</span>
                            </li>
                            @endif

                            @if ($pkg->so_tin_hot > 0)
                            <li>
                                <span class="pricing-check"><i class="bx bx-check"></i></span>
                                <span><strong>{{ $pkg->so_tin_hot }}</strong> tin gắn nhãn HOT nổi bật</span>
                            </li>
                            @endif

                            <li>
                                <span class="pricing-check"><i class="bx bx-check"></i></span>
                                <span>Thời hạn sử dụng <strong>{{ $pkg->so_ngay_hieu_luc }} ngày</strong></span>
                            </li>
                        </ul>

                        {{-- Nút hành động --}}
                        <a href="{{ $buyUrl }}"
                            class="btn w-100 d-inline-flex align-items-center justify-content-center gap-1 {{ $isFeatured ? 'btn-pricing-featured' : 'btn-pricing-std' }}">
                            <span>{{ Auth::check() && Auth::user()->role === 'employer' ? 'Mua gói ngay' : 'Đăng ký để mua gói' }}</span>
                            <i class="bx bx-right-arrow-alt fs-5"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="text-center py-5 bg-white border rounded-4 text-muted">
                        <i class="bx bx-package fs-1 d-block mb-2 opacity-50"></i>
                        Hiện chưa có gói dịch vụ nào đang mở bán.
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ==================== VỀ CHÚNG TÔI, HOTLINE VÙNG MIỀN & ĐỐI TÁC ==================== --}}
    @include('employer.partials._about_partners')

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
    @include('employer.partials._footer')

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
            baseColor: [0.06, 0.73, 0.51],
            markerColor: [0.02, 0.59, 0.41],
            glowColor: [0.82, 0.98, 0.90],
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