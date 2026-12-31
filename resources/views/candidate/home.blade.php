@extends('layouts.candidate')

@section('title', 'Tìm việc làm & Tạo CV chuyên nghiệp')

@push('styles')
<style>
/* ==================== 1. HERO KIỂU PORTAL (NỀN TỐI SANG TRỌNG) ==================== */
.top-hero-section {
    background: radial-gradient(circle at 15% 20%, rgba(105, 108, 255, 0.35), transparent 45%),
        radial-gradient(circle at 85% 80%, rgba(56, 189, 248, 0.22), transparent 45%),
        linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #1e293b 100%);
    padding: 2rem 0 2.5rem;
    position: relative;
    overflow: hidden;
}

.top-search-bar {
    background: #ffffff;
    border-radius: 999px;
    padding: 0.45rem 0.5rem 0.45rem 1rem;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
}

@media (max-width: 991.98px) {
    .top-search-bar {
        border-radius: 1rem;
        padding: 0.75rem;
    }
}

.top-search-divider {
    width: 1px;
    height: 26px;
    background: #e2e8f0;
}

/* Cột trái Hero: Danh mục ngành nghề */
.hero-category-card {
    background: #ffffff;
    border-radius: 1rem;
    height: 320px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.16);
}

.hero-category-list {
    flex: 1;
    overflow-y: auto;
    padding: 0.4rem 0;
}

.hero-category-list::-webkit-scrollbar {
    width: 5px;
}

.hero-category-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

.hero-category-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0.55rem 1rem;
    color: #1e293b;
    font-size: 0.875rem;
    font-weight: 500;
    text-decoration: none;
    transition: background-color 0.15s ease, color 0.15s ease, padding-left 0.15s ease;
}

.hero-category-item:hover {
    background: #f3f4ff;
    color: var(--brand);
    padding-left: 1.2rem;
}

/* Cột phải Hero: Slider Banner */
.hero-banner-carousel {
    border-radius: 1rem;
    overflow: hidden;
    height: 320px;
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.18);
    background: #1e293b;
}

.hero-banner-carousel .carousel-inner,
.hero-banner-carousel .carousel-item {
    height: 100%;
}

.hero-banner-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* Fallback banner đẹp mắt khi chưa bỏ ảnh vào public/images/candidate/ */
.hero-banner-fallback {
    width: 100%;
    height: 100%;
    padding: 2rem 2.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: #ffffff;
    position: relative;
    overflow: hidden;
}

.hero-banner-fallback.slide-1 {
    background: linear-gradient(120deg, #4338ca 0%, #6366f1 55%, #06b6d4 100%);
}

.hero-banner-fallback.slide-2 {
    background: linear-gradient(120deg, #0f766e 0%, #10b981 60%, #34d399 100%);
}

.hero-banner-fallback.slide-3 {
    background: linear-gradient(120deg, #7c2d12 0%, #ea580c 55%, #f59e0b 100%);
}

.hero-banner-fallback::after {
    content: '';
    position: absolute;
    right: -40px;
    bottom: -60px;
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.12);
    pointer-events: none;
}

.hero-carousel-btn {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: rgba(15, 23, 42, 0.45);
    backdrop-filter: blur(4px);
    top: 50%;
    transform: translateY(-50%);
    opacity: 0.85;
}

.hero-carousel-btn:hover {
    opacity: 1;
    background: rgba(15, 23, 42, 0.75);
}

/* Thanh thống kê gọn dưới Hero */
.hero-stats-strip {
    background: #ffffff;
    border-bottom: 1px solid #eceef1;
}

.stat-mini-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

/* ==================== 2. DÃY 3 PROMO BANNER NHỎ ==================== */
.promo-banner-card {
    display: block;
    border-radius: 1rem;
    overflow: hidden;
    height: 150px;
    position: relative;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
}

.promo-banner-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px rgba(15, 23, 42, 0.12);
}

.promo-banner-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.promo-fallback {
    width: 100%;
    height: 100%;
    padding: 1.25rem 1.4rem;
    color: #ffffff;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.promo-fallback.p1 {
    background: linear-gradient(135deg, #4f46e5 0%, #818cf8 100%);
}

.promo-fallback.p2 {
    background: linear-gradient(135deg, #059669 0%, #34d399 100%);
}

.promo-fallback.p3 {
    background: linear-gradient(135deg, #d97706 0%, #fbbf24 100%);
}

/* ==================== 3. CARD VIỆC LÀM, CÔNG TY, NGÀNH NGHỀ ==================== */
.filter-chip-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.4rem 0.95rem;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 500;
    background: #ffffff;
    color: #475569;
    border: 1px solid #e2e8f0;
    text-decoration: none;
    transition: all 0.15s ease;
    white-space: nowrap;
}

.filter-chip-pill:hover,
.filter-chip-pill.active {
    background: var(--brand);
    color: #ffffff;
    border-color: var(--brand);
}

.company-logo-box {
    width: 58px;
    height: 58px;
    border-radius: 0.75rem;
    border: 1px solid #eceef1;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.company-logo-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 4px;
}

.company-brand-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #ffffff;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.company-brand-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(56, 69, 81, 0.09);
    border-color: var(--brand-border);
}

.industry-tile-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #f8fafc;
    padding: 1.25rem 1rem;
    text-align: center;
    text-decoration: none;
    color: #1e293b;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: all 0.2s ease;
}

.industry-tile-card:hover {
    background: #ffffff;
    border-color: var(--brand);
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(105, 108, 255, 0.12);
    color: var(--brand);
}

.industry-tile-icon {
    width: 54px;
    height: 54px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    margin-bottom: 0.75rem;
}

/* ==================== 4. KHỐI HỖ TRỢ & CTA CUỐI TRANG ==================== */
.support-banner-box {
    background: linear-gradient(135deg, #0f172a 0%, var(--brand-deep) 55%, var(--brand) 100%);
    border-radius: 1.25rem;
    color: #ffffff;
    position: relative;
    overflow: hidden;
}


/* ==================== KHỐI CON SỐ ẤN TƯỢNG & THÀNH TỰU ==================== */
.impact-section {
    background:
        radial-gradient(circle at 12% 18%, rgba(105, 108, 255, 0.28), transparent 42%),
        radial-gradient(circle at 88% 72%, rgba(16, 185, 129, 0.2), transparent 42%),
        linear-gradient(155deg, #0b1120 0%, #161d38 52%, #0f172a 100%);
    color: #ffffff;
    position: relative;
    overflow: hidden;
}

.impact-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #38bdf8;
    font-weight: 700;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.impact-eyebrow::before,
.impact-eyebrow::after {
    content: '';
    width: 36px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #38bdf8);
    border-radius: 99px;
}

.impact-eyebrow::after {
    background: linear-gradient(90deg, #38bdf8, transparent);
}

/* Thẻ số liệu Glassmorphism */
.impact-stat-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 1.15rem;
    padding: 1.4rem 1.5rem;
    height: 100%;
    transition: transform 0.22s ease, border-color 0.22s ease, background-color 0.22s ease;
}

.impact-stat-card:hover {
    transform: translateY(-4px);
    background: rgba(255, 255, 255, 0.09);
    border-color: rgba(129, 140, 248, 0.55);
}

.impact-stat-number {
    font-size: 2.1rem;
    font-weight: 800;
    line-height: 1.1;
    background: linear-gradient(90deg, #ffffff 0%, #c7d2fe 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.impact-stat-label {
    font-size: 0.95rem;
    font-weight: 700;
    margin-top: 0.35rem;
    margin-bottom: 0.45rem;
}

/* Biểu tượng trung tâm phát sáng */
.impact-core-wrap {
    position: relative;
    width: 190px;
    height: 190px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

.impact-core-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 1px dashed rgba(129, 140, 248, 0.45);
    animation: impactSpin 24s linear infinite;
}

.impact-core-glow {
    position: absolute;
    inset: 22px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(105, 108, 255, 0.45) 0%, rgba(56, 189, 248, 0.12) 60%, transparent 75%);
    filter: blur(8px);
}

.impact-core-badge {
    position: relative;
    z-index: 2;
    width: 112px;
    height: 112px;
    border-radius: 1.75rem;
    background: linear-gradient(145deg, rgba(255, 255, 255, 0.16), rgba(255, 255, 255, 0.05));
    border: 1px solid rgba(255, 255, 255, 0.22);
    backdrop-filter: blur(12px);
    box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
}

@keyframes impactSpin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}

/* Thẻ bài viết Thành tựu bên dưới */
.achievement-card {
    background: #ffffff;
    border-radius: 1.1rem;
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
    color: #0f172a;
    text-decoration: none;
    border: 1px solid rgba(255, 255, 255, 0.15);
    box-shadow: 0 14px 32px rgba(0, 0, 0, 0.22);
    transition: transform 0.22s ease, box-shadow 0.22s ease;
}

.achievement-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.32);
    color: #0f172a;
}

.achievement-thumb {
    height: 148px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.achievement-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.35s ease;
}

.achievement-card:hover .achievement-thumb img {
    transform: scale(1.05);
}

.achievement-thumb-fallback {
    width: 100%;
    height: 100%;
    padding: 1.25rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #ffffff;
}

.achievement-thumb-fallback.bg-ach-1 {
    background: linear-gradient(135deg, #4338ca 0%, #6366f1 100%);
}

.achievement-thumb-fallback.bg-ach-2 {
    background: linear-gradient(135deg, #047857 0%, #10b981 100%);
}

.achievement-thumb-fallback.bg-ach-3 {
    background: linear-gradient(135deg, #b45309 0%, #f59e0b 100%);
}

.achievement-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}

.achievement-excerpt {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.55;
}
</style>
@endpush

@section('content')
@php
$safeRoute = fn (string $name, array $params = []) => \Illuminate\Support\Facades\Route::has($name)
? route($name, $params)
: '#';
$searchAction = \Illuminate\Support\Facades\Route::has('candidate.jobs.index')
? route('candidate.jobs.index')
: route('candidate.home');

// Helper kiểm tra nhanh ảnh có tồn tại trong public/images/candidate/ hay chưa
$candidateImg = fn (string $filename) => file_exists(public_path('images/candidate/' . $filename))
? asset('images/candidate/' . $filename)
: null;

$heroSlides = [
[
'img' => $candidateImg('hero-banner-1.png'),
'class' => 'slide-1',
'badge' => 'Cơ hội nghề nghiệp 2026',
'title' => 'Hàng trăm việc làm chất lượng đang chờ bạn ứng tuyển',
'desc' => 'Kết nối trực tiếp với nhà tuyển dụng uy tín, cập nhật trạng thái hồ sơ minh bạch theo thời gian thực.',
'btn_text' => 'Khám phá việc làm ngay',
'url' => $safeRoute('candidate.jobs.index'),
],
[
'img' => $candidateImg('hero-banner-2.jpg'),
'class' => 'slide-2',
'badge' => 'Công cụ tạo CV online',
'title' => 'Thiết kế CV chuyên nghiệp chuẩn HR chỉ trong 5 phút',
'desc' => 'Đa dạng mẫu CV hiện đại, xuất file PDF sắc nét và dùng trực tiếp để ứng tuyển một chạm.',
'btn_text' => 'Tạo CV miễn phí',
'url' => $safeRoute('candidate.cv-builder.templates'),
],
[
'img' => $candidateImg('hero-banner-3.png'),
'class' => 'slide-3',
'badge' => 'Doanh nghiệp xác thực',
'title' => 'Theo dõi công ty yêu thích & đón đầu vị trí mới nhất',
'desc' => 'Xem đánh giá thực tế về môi trường làm việc, quy mô và văn hóa doanh nghiệp trước khi nộp đơn.',
'btn_text' => 'Xem danh sách công ty',
'url' => $safeRoute('candidate.companies.index'),
],
];

$promoBanners = [
[
'img' => $candidateImg('promo-1.jpg'),
'class' => 'p1',
'icon' => 'bx-edit',
'title' => 'Tạo CV chuẩn HR',
'sub' => 'Chọn mẫu đẹp, xuất PDF miễn phí',
'url' => $safeRoute('candidate.cv-builder.templates'),
],
[
'img' => $candidateImg('promo-2.jpg'),
'class' => 'p2',
'icon' => 'bx-buildings',
'title' => 'Khám phá Công ty',
'sub' => 'Xem đánh giá & theo dõi doanh nghiệp',
'url' => $safeRoute('candidate.companies.index'),
],
[
'img' => $candidateImg('promo-3.jpg'),
'class' => 'p3',
'icon' => 'bx-rocket',
'title' => 'Việc làm tuyển gấp',
'sub' => 'Ưu tiên duyệt hồ sơ, đi làm ngay',
'url' => $safeRoute('candidate.jobs.index'),
],
];

$supportImg = $candidateImg('support-banner.png');
@endphp

{{-- ==================== 1. HERO NỀN TỐI + TÌM KIẾM + DANH MỤC & BANNER SLIDER ==================== --}}
<section class="top-hero-section">
    <div class="container">
        {{-- Tiêu đề ngắn gọn trên thanh tìm kiếm --}}
        <div class="text-center mb-3">
            <h1 class="h4 fw-bold text-white mb-1">
                Tìm việc làm nhanh, việc làm mới nhất trên <span style="color: #93c5fd;">JobNest</span>
            </h1>
            <p class="small text-white-50 mb-0">
                Tiếp cận hàng trăm tin tuyển dụng đã kiểm duyệt mỗi ngày từ các doanh nghiệp hàng đầu
            </p>
        </div>

        {{-- Thanh tìm kiếm pill --}}
        <form method="GET" action="{{ $searchAction }}" class="top-search-bar mx-auto mb-3" style="max-width: 1020px;">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-muted pe-1">
                            <i class="bx bx-search fs-5"></i>
                        </span>
                        <input type="text" name="q" class="form-control border-0 shadow-none"
                            placeholder="Vị trí tuyển dụng, tên công ty, kỹ năng...">
                    </div>
                </div>

                <div class="col-12 col-md-5 col-lg-3 d-flex align-items-center">
                    <div class="top-search-divider d-none d-lg-block me-2"></div>
                    <select name="industry_id" class="form-select border-0 shadow-none text-dark">
                        <option value="">Tất cả ngành nghề</option>
                        @foreach ($industries as $industry)
                        <option value="{{ $industry->id }}">{{ $industry->ten_nganh }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-5 col-lg-2 d-flex align-items-center">
                    <div class="top-search-divider d-none d-lg-block me-2"></div>
                    <select name="province_id" class="form-select border-0 shadow-none text-dark">
                        <option value="">Địa điểm</option>
                        @foreach ($provinces as $province)
                        <option value="{{ $province->id }}">{{ $province->ten_tinh }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2 col-lg-2 d-grid">
                    <button type="submit" class="btn btn-brand rounded-pill py-2 fw-semibold">
                        <i class="bx bx-search-alt me-1"></i>Tìm kiếm
                    </button>
                </div>
            </div>
        </form>

        {{-- Từ khóa gợi ý --}}
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mb-4 small">
            <span class="text-white-50">Gợi ý:</span>
            @foreach (['Laravel', 'Marketing', 'Kế toán', 'Kinh doanh', 'Thiết kế', 'Nhân sự'] as $chip)
            <a href="{{ $searchAction }}?q={{ urlencode($chip) }}"
                class="badge rounded-pill bg-white bg-opacity-10 text-white border border-white border-opacity-25 text-decoration-none px-3 py-1 fw-normal">
                {{ $chip }}
            </a>
            @endforeach
        </div>

        {{-- Khối 2 cột: Danh mục ngành nghề (trái) + Banner Carousel (phải) --}}
        <div class="row g-3 align-items-stretch">
            {{-- Cột trái: Danh mục ngành nghề --}}
            <div class="col-lg-3 d-none d-lg-block">
                <div class="hero-category-card">
                    <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center bg-light">
                        <span class="small fw-bold text-dark">
                            <i class="bx bx-category text-brand me-1"></i>Danh mục nghề
                        </span>
                        <a href="{{ $searchAction }}" class="small text-brand text-decoration-none"
                            style="font-size: 0.78rem;">Tất cả</a>
                    </div>
                    <div class="hero-category-list">
                        @foreach ($industries->take(10) as $industry)
                        <a href="{{ $searchAction }}?industry_id={{ $industry->id }}" class="hero-category-item">
                            <span class="text-truncate pe-2">{{ $industry->ten_nganh }}</span>
                            <i class="bx bx-chevron-right text-muted flex-shrink-0"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Cột phải: Slider Banner --}}
            <div class="col-12 col-lg-9">
                <div id="heroBannerCarousel" class="carousel slide hero-banner-carousel" data-bs-ride="carousel"
                    data-bs-interval="4500">
                    <div class="carousel-indicators mb-2">
                        @foreach ($heroSlides as $idx => $slide)
                        <button type="button" data-bs-target="#heroBannerCarousel" data-bs-slide-to="{{ $idx }}"
                            class="{{ $idx === 0 ? 'active' : '' }}" aria-label="Slide {{ $idx + 1 }}"></button>
                        @endforeach
                    </div>

                    <div class="carousel-inner">
                        @foreach ($heroSlides as $idx => $slide)
                        <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                            @if ($slide['img'])
                            <a href="{{ $slide['url'] }}" class="d-block w-100 h-100">
                                <img src="{{ $slide['img'] }}" alt="{{ $slide['title'] }}" class="hero-banner-img">
                            </a>
                            @else
                            <div class="hero-banner-fallback {{ $slide['class'] }}">
                                <span
                                    class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 mb-2 align-self-start">
                                    <i class="bx bx-sparkles me-1"></i>{{ $slide['badge'] }}
                                </span>
                                <h2 class="h3 fw-bold mb-2" style="max-width: 580px;">{{ $slide['title'] }}</h2>
                                <p class="small text-white-50 mb-3" style="max-width: 540px;">{{ $slide['desc'] }}</p>
                                <div>
                                    <a href="{{ $slide['url'] }}"
                                        class="btn btn-light text-dark fw-semibold rounded-pill px-4 btn-sm py-2">
                                        {{ $slide['btn_text'] }} <i class="bx bx-right-arrow-alt ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev hero-carousel-btn ms-2" type="button"
                        data-bs-target="#heroBannerCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" style="width: 1rem; height: 1rem;"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Trước</span>
                    </button>
                    <button class="carousel-control-next hero-carousel-btn me-2" type="button"
                        data-bs-target="#heroBannerCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" style="width: 1rem; height: 1rem;"
                            aria-hidden="true"></span>
                        <span class="visually-hidden">Sau</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- ==================== 2. VIỆC LÀM TỐT NHẤT / NỔI BẬT ==================== --}}
<section class="py-5 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h4 fw-bold mb-1">Việc làm <span class="text-brand">tốt nhất</span></h2>
                <p class="small text-muted mb-0">Cơ hội mới nhất từ các doanh nghiệp đã xác thực trên JobNest.</p>
            </div>
            <a href="{{ $safeRoute('candidate.jobs.index') }}" class="btn btn-pill-outline btn-sm px-3">
                Xem tất cả <i class="bx bx-right-arrow-alt ms-1"></i>
            </a>
        </div>

        {{-- Thanh lọc nhanh theo địa điểm giống TopCV --}}
        <div class="d-flex align-items-center gap-2 overflow-auto pb-2 mb-3">
            <span class="small text-muted text-nowrap me-1"><i class="bx bx-filter-alt me-1"></i>Lọc nhanh:</span>
            <a href="{{ $searchAction }}" class="filter-chip-pill active">Tất cả</a>
            @foreach ($provinces->take(6) as $prov)
            <a href="{{ $searchAction }}?province_id={{ $prov->id }}" class="filter-chip-pill">
                {{ $prov->ten_tinh }}
            </a>
            @endforeach
        </div>

        <div class="row g-3">
            @forelse ($featuredJobs as $job)
            @php
            $isHot = $job->hot_until && \Carbon\Carbon::parse($job->hot_until)->isFuture();
            $isUrgent = $job->urgent_until && \Carbon\Carbon::parse($job->urgent_until)->isFuture();
            $isHighlight = $job->highlight_until && \Carbon\Carbon::parse($job->highlight_until)->isFuture();
            $hasSpecial = $isHot || $isUrgent || $isHighlight;
            $isSaved = in_array($job->id, $savedJobIds, true);

            if ($job->luong_thoa_thuan) {
            $salaryText = 'Thỏa thuận';
            } elseif ($job->luong_toi_thieu && $job->luong_toi_da) {
            $salaryText = number_format($job->luong_toi_thieu / 1_000_000, 1) . ' - ' . number_format($job->luong_toi_da
            / 1_000_000, 1) . ' triệu';
            } elseif ($job->luong_toi_thieu) {
            $salaryText = 'Từ ' . number_format($job->luong_toi_thieu / 1_000_000, 1) . ' triệu';
            } elseif ($job->luong_toi_da) {
            $salaryText = 'Đến ' . number_format($job->luong_toi_da / 1_000_000, 1) . ' triệu';
            } else {
            $salaryText = 'Thỏa thuận';
            }
            $salaryText = str_replace(['.0 ', '.0 triệu'], [' ', ' triệu'], $salaryText);

            $primaryLoc = $job->locations->firstWhere('la_dia_diem_chinh', 1) ?? $job->locations->first();
            $logoUrl = $job->company?->logo_full_url
            ?? ($job->company?->logo_url ? asset('storage/' . ltrim($job->company->logo_url, '/')) : null);

            $jobUrl = $safeRoute('candidate.jobs.show', ['slug' => $job->slug]);
            $companyUrl = $safeRoute('candidate.companies.show', ['slug' => $job->company->slug]);
            @endphp

            <div class="col-md-6 col-lg-4">
                <div class="job-card-special h-100 p-3 d-flex flex-column {{ $isHighlight ? 'is-highlight' : '' }}">
                    @if ($hasSpecial)
                    <span class="job-flame-badge" title="Tin tuyển dụng nổi bật">
                        <svg viewBox="0 0 36 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="flameGradHome{{ $job->id }}" x1="4" y1="36" x2="32" y2="2"
                                    gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#ff6d00" />
                                    <stop offset="0.6" stop-color="#ff9100" />
                                    <stop offset="1" stop-color="#ffc400" />
                                </linearGradient>
                            </defs>
                            <path
                                d="M18 36C27.4 36 34 29.2 34 20.5C34 14.5 31.8 8.2 32.8 2.2C27.5 4.2 24.2 7.2 22.8 9.2C20.8 5.2 17.5 3 14.5 1.8C15.2 6.8 11.2 10.5 7.2 14.5C3.8 17.9 2 21.8 2 25.5C2 31.5 8.8 36 18 36Z"
                                fill="url(#flameGradHome{{ $job->id }})" />
                            <path
                                d="M18 13.5L19.85 17.25L24 17.85L21 20.78L21.71 24.9L18 22.95L14.29 24.9L15 20.78L12 17.85L16.15 17.25L18 13.5Z"
                                fill="#ffffff" />
                        </svg>
                    </span>
                    @endif

                    <div class="d-flex gap-3 mb-3 align-items-start">
                        <a href="{{ $companyUrl }}" class="company-logo-box" style="width: 62px; height: 62px;">
                            @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $job->company->ten_cong_ty }}">
                            @else
                            <span class="fw-bold text-brand fs-5">
                                {{ mb_strtoupper(mb_substr($job->company->ten_cong_ty ?? 'C', 0, 1)) }}
                            </span>
                            @endif
                        </a>

                        <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                            @if ($isHot || $isUrgent)
                            <div class="d-flex gap-1 flex-wrap mb-1">
                                @if ($isHot)<span class="badge-hot-pill">HOT</span>@endif
                                @if ($isUrgent)<span class="badge-urgent-pill">GẤP</span>@endif
                            </div>
                            @endif

                            <a href="{{ $jobUrl }}" title="{{ $job->tieu_de }}"
                                class="fw-bold text-dark text-decoration-none d-block text-truncate {{ $isHighlight ? 'job-title-highlight' : '' }}">
                                {{ $job->tieu_de }}
                            </a>
                            <a href="{{ $companyUrl }}" title="{{ $job->company->ten_cong_ty }}"
                                class="small text-muted text-decoration-none d-block text-truncate text-uppercase mt-1"
                                style="font-size: 0.78rem;">
                                {{ $job->company->ten_cong_ty }}
                            </a>
                        </div>
                    </div>

                    <div class="mt-auto d-flex align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap gap-2">
                            <span class="job-meta-pill">{{ $salaryText }}</span>
                            @if ($primaryLoc?->province)
                            <span class="job-meta-pill">{{ $primaryLoc->province->ten_tinh }}</span>
                            @endif
                        </div>

                        @if (auth()->check() && auth()->user()->role === 'candidate' &&
                        \Illuminate\Support\Facades\Route::has('candidate.jobs.save'))
                        <form method="POST" action="{{ route('candidate.jobs.save', $job->id) }}">
                            @csrf
                            <button type="submit" class="btn-save-circle {{ $isSaved ? 'is-saved' : '' }}"
                                title="{{ $isSaved ? 'Bỏ lưu' : 'Lưu việc làm' }}">
                                <i class="bx {{ $isSaved ? 'bxs-heart' : 'bx-heart' }} fs-6"></i>
                            </button>
                        </form>
                        @else
                        <a href="{{ $safeRoute('candidate.login') }}" class="btn-save-circle text-decoration-none"
                            title="Đăng nhập để lưu việc">
                            <i class="bx bx-heart fs-6"></i>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="text-center py-5 text-muted bg-white border rounded-4">
                    Hiện chưa có tin tuyển dụng phù hợp. Hãy quay lại sau!
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ==================== 3. DÃY 3 BANNER QUẢNG BÁ NỔI BẬT ==================== --}}
<section class="py-4 bg-white">
    <div class="container">
        <div class="row g-3">
            @foreach ($promoBanners as $banner)
            <div class="col-md-4">
                <a href="{{ $banner['url'] }}" class="promo-banner-card">
                    @if ($banner['img'])
                    <img src="{{ $banner['img'] }}" alt="{{ $banner['title'] }}">
                    @else
                    <div class="promo-fallback {{ $banner['class'] }}">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="fw-bold fs-5 mb-1">{{ $banner['title'] }}</div>
                                <div class="small text-white-50">{{ $banner['sub'] }}</div>
                                <span class="badge bg-white text-dark rounded-pill mt-2 px-3 py-1 fw-semibold">
                                    Khám phá <i class="bx bx-right-arrow-alt"></i>
                                </span>
                            </div>
                            <i class="bx {{ $banner['icon'] }}" style="font-size: 3.2rem; opacity: 0.28;"></i>
                        </div>
                    </div>
                    @endif
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== 4. THƯƠNG HIỆU LỚN TIÊU BIỂU / CÔNG TY HÀNG ĐẦU ==================== --}}
<section class="py-5 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Thương hiệu lớn <span class="text-brand">tiêu biểu</span></h2>
                <p class="small text-muted mb-0">Xem hồ sơ doanh nghiệp, môi trường làm việc và đánh giá thực tế từ ứng
                    viên.</p>
            </div>
            <a href="{{ $safeRoute('candidate.companies.index') }}" class="btn btn-pill-outline btn-sm px-3">
                Khám phá công ty <i class="bx bx-right-arrow-alt ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @foreach ($featuredCompanies as $company)
            @php
            $cLogo = $company->logo_full_url
            ?? ($company->logo_url ? asset('storage/' . ltrim($company->logo_url, '/')) : null);
            $cCover = $company->cover_full_url ?? null;
            @endphp
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ $safeRoute('candidate.companies.show', ['slug' => $company->slug]) }}"
                    class="company-brand-card h-100 d-flex flex-column text-decoration-none text-dark">
                    <div style="height: 64px; background: linear-gradient(135deg, #1e293b 0%, var(--brand) 100%);">
                        @if ($cCover)
                        <img src="{{ $cCover }}" alt="" class="w-100 h-100 object-fit-cover">
                        @endif
                    </div>

                    <div class="p-3 pt-0 d-flex flex-column align-items-center text-center flex-grow-1">
                        <div class="company-logo-box shadow-sm mb-2"
                            style="width: 64px; height: 64px; margin-top: -32px; position: relative; z-index: 2;">
                            @if ($cLogo)
                            <img src="{{ $cLogo }}" alt="{{ $company->ten_cong_ty }}">
                            @else
                            <span class="fw-bold text-brand fs-4">
                                {{ mb_strtoupper(mb_substr($company->ten_cong_ty, 0, 1)) }}
                            </span>
                            @endif
                        </div>

                        <h6 class="fw-bold mb-1 text-truncate w-100">{{ $company->ten_cong_ty }}</h6>
                        <div class="small text-muted mb-3 text-truncate w-100">
                            {{ $company->industry?->ten_nganh ?? 'Đa ngành nghề' }}
                        </div>

                        <div class="mt-auto d-flex flex-wrap justify-content-center gap-1 small w-100 pt-2 border-top">
                            <span class="badge bg-brand-soft text-brand">{{ $company->active_jobs_count }} việc đang
                                tuyển</span>
                            <span
                                class="badge bg-light text-muted border">{{ number_format($company->so_nguoi_theo_doi) }}
                                theo dõi</span>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== CON SỐ ẤN TƯỢNG & BÀI VIẾT THÀNH TỰU ==================== --}}
@php
$brandName = config('jobnest.brand_name', 'JobNest');
$achievements = [
[
'img' => $candidateImg('achievement-1.jpg'),
'bg' => 'bg-ach-1',
'icon' => 'bx-trophy',
'tag' => 'Giải thưởng HR Tech',
'date' => '12/2026',
'title' => $brandName . ' lọt Top nền tảng kết nối việc làm và tạo CV được ứng viên yêu thích nhất',
'excerpt' => 'Với giao diện trực quan và quy trình ứng tuyển minh bạch theo thời gian thực, nền tảng giúp rút ngắn 40%
thời gian tìm việc.',
'url' => $safeRoute('candidate.jobs.index'),
],
[
'img' => $candidateImg('achievement-2.jpg'),
'bg' => 'bg-ach-2',
'icon' => 'bx-check-shield',
'tag' => 'Cột mốc doanh nghiệp',
'date' => '10/2026',
'title' => '100% doanh nghiệp trên ' . $brandName . ' được kiểm duyệt thông tin & đánh giá minh bạch',
'excerpt' => 'Hệ thống xác thực doanh nghiệp kết hợp đánh giá thực tế từ ứng viên giúp bảo vệ quyền lợi người tìm việc
ngay từ bước đầu.',
'url' => $safeRoute('candidate.companies.index'),
],
[
'img' => $candidateImg('achievement-3.jpg'),
'bg' => 'bg-ach-3',
'icon' => 'bx-file-blank',
'tag' => 'Công nghệ CV Builder',
'date' => '08/2026',
'title' => 'Bộ công cụ tạo CV chuẩn ATS hỗ trợ ứng viên tăng gấp đôi tỷ lệ qua vòng hồ sơ',
'excerpt' => 'Đa dạng mẫu CV hiện đại theo từng ngành nghề, xuất PDF sắc nét chỉ với một cú click và lưu trữ đồng bộ
trên tài khoản.',
'url' => $safeRoute('candidate.cv-builder.templates'),
],
];
@endphp

<section class="impact-section py-5">
    <div class="container py-2">
        {{-- 1. Tiêu đề & Giới thiệu ngắn --}}
        <div class="text-center mx-auto mb-5" style="max-width: 780px;">
            <div class="impact-eyebrow mb-2">Con số ấn tượng</div>
            <h2 class="h3 fw-bold text-white mb-3">
                Đồng hành cùng sự nghiệp của hàng nghìn ứng viên Việt
            </h2>
            <p class="small text-white-50 mb-0" style="line-height: 1.7;">
                {{ $brandName }} là nền tảng công nghệ nhân sự kết nối trực tiếp ứng viên với doanh nghiệp đã xác thực.
                Chúng tôi giúp bạn xây dựng hồ sơ chuyên nghiệp, tạo CV chuẩn HR và theo dõi tiến độ ứng tuyển minh bạch
                mỗi ngày.
            </p>
        </div>

        {{-- 2. Khối 4 số liệu xoay quanh Logo trung tâm --}}
        <div class="row g-4 align-items-center mb-5">
            {{-- Cột trái: 2 chỉ số --}}
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    <div class="impact-stat-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="impact-stat-number">{{ number_format($stats['active_jobs']) }}+</span>
                            <span class="badge rounded-3 bg-primary bg-opacity-25 text-info p-2">
                                <i class="bx bx-briefcase fs-4"></i>
                            </span>
                        </div>
                        <div class="impact-stat-label text-info">Việc làm đang tuyển</div>
                        <p class="small text-white-50 mb-0">
                            Tin tuyển dụng mới được kiểm duyệt liên tục, mức lương rõ ràng và cập nhật trạng thái hồ sơ
                            tức thì.
                        </p>
                    </div>

                    <div class="impact-stat-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="impact-stat-number">{{ number_format($stats['industries']) }}+</span>
                            <span class="badge rounded-3 bg-warning bg-opacity-25 text-warning p-2">
                                <i class="bx bx-category-alt fs-4"></i>
                            </span>
                        </div>
                        <div class="impact-stat-label text-warning">Ngành nghề đa dạng</div>
                        <p class="small text-white-50 mb-0">
                            Trải rộng từ Công nghệ thông tin, Marketing, Kinh doanh đến Kế toán, Logistics và Thiết kế
                            sáng tạo.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Cột giữa: Biểu tượng trung tâm phát sáng --}}
            <div class="col-lg-4 text-center py-2">
                <div class="impact-core-wrap">
                    <div class="impact-core-ring"></div>
                    <div class="impact-core-glow"></div>
                    <div class="impact-core-badge">
                        <img src="{{ asset('images/logo_jobnest.png') }}" alt="{{ $brandName }}"
                            class="object-fit-contain" style="height: 46px; width: auto;"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                        <span class="align-items-center justify-content-center text-white" style="display: none;">
                            <i class="bx bx-briefcase-alt-2" style="font-size: 2.5rem;"></i>
                        </span>
                        <span class="small fw-bold text-white" style="letter-spacing: 0.4px;">{{ $brandName }}</span>
                    </div>
                </div>
                <div class="small text-white-50 mt-3">
                    Hệ sinh thái tuyển dụng thông minh
                </div>
            </div>

            {{-- Cột phải: 2 chỉ số --}}
            <div class="col-lg-4">
                <div class="d-flex flex-column gap-4">
                    <div class="impact-stat-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="impact-stat-number">{{ number_format($stats['companies']) }}+</span>
                            <span class="badge rounded-3 bg-success bg-opacity-25 text-success p-2">
                                <i class="bx bx-buildings fs-4"></i>
                            </span>
                        </div>
                        <div class="impact-stat-label" style="color: #34d399;">Doanh nghiệp xác thực</div>
                        <p class="small text-white-50 mb-0">
                            Quy tụ các doanh nghiệp uy tín đã qua phê duyệt hồ sơ, công khai thông tin và đánh giá thực
                            tế từ ứng viên.
                        </p>
                    </div>

                    <div class="impact-stat-card">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="impact-stat-number">{{ number_format($stats['candidates']) }}+</span>
                            <span class="badge rounded-3 bg-info bg-opacity-25 text-info p-2">
                                <i class="bx bx-group fs-4"></i>
                            </span>
                        </div>
                        <div class="impact-stat-label" style="color: #a5b4fc;">Ứng viên đồng hành</div>
                        <p class="small text-white-50 mb-0">
                            Cộng đồng ứng viên tin chọn {{ $brandName }} để tạo CV chuyên nghiệp và nắm bắt cơ hội việc
                            làm phù hợp.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. Bài viết về Thành tựu & Dấu ấn nổi bật --}}
        <div class="pt-4 border-top border-white border-opacity-10">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="badge bg-white bg-opacity-10 text-info rounded-pill px-3 py-1 mb-2">
                        <i class="bx bx-award me-1"></i>Thành tựu & Dấu ấn
                    </span>
                    <h3 class="h4 fw-bold text-white mb-0">
                        Những cột mốc nổi bật của {{ $brandName }}
                    </h3>
                </div>
                <a href="{{ $safeRoute('candidate.companies.index') }}"
                    class="btn btn-sm btn-outline-light rounded-pill px-3">
                    Khám phá hệ sinh thái <i class="bx bx-right-arrow-alt ms-1"></i>
                </a>
            </div>

            <div class="row g-3 g-lg-4">
                @foreach ($achievements as $item)
                <div class="col-md-4">
                    <a href="{{ $item['url'] }}" class="achievement-card">
                        <div class="achievement-thumb">
                            @if ($item['img'])
                            <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}">
                            @else
                            <div class="achievement-thumb-fallback {{ $item['bg'] }}">
                                <div>
                                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-2 py-1 mb-2">
                                        {{ $item['tag'] }}
                                    </span>
                                    <div class="fw-bold fs-6 text-white">{{ $brandName }} Milestones</div>
                                </div>
                                <i class="bx {{ $item['icon'] }}" style="font-size: 3.4rem; opacity: 0.28;"></i>
                            </div>
                            @endif
                        </div>

                        <div class="p-3 p-lg-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between gap-2 small mb-2">
                                <span class="badge bg-brand-soft text-brand rounded-pill">{{ $item['tag'] }}</span>
                                <span class="text-muted"><i class="bx bx-calendar me-1"></i>{{ $item['date'] }}</span>
                            </div>
                            <h4 class="h6 fw-bold text-dark achievement-title mb-2">
                                {{ $item['title'] }}
                            </h4>
                            <p class="small text-muted achievement-excerpt mb-3">
                                {{ $item['excerpt'] }}
                            </p>
                            <div class="mt-auto small fw-semibold text-brand">
                                Xem chi tiết <i class="bx bx-right-arrow-alt"></i>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ==================== 5. TOP NGÀNH NGHỀ NỔI BẬT (LƯỚI 8 Ô GIỐNG TOPCV) ==================== --}}
@if ($industries->isNotEmpty())
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Top ngành nghề <span class="text-brand">nổi bật</span></h2>
                <p class="small text-muted mb-0">Chọn nhanh lĩnh vực thế mạnh để xem các cơ hội việc làm phù hợp nhất.
                </p>
            </div>
            <a href="{{ $searchAction }}" class="btn btn-pill-outline btn-sm px-3">
                Xem tất cả ngành <i class="bx bx-right-arrow-alt ms-1"></i>
            </a>
        </div>

        @php
        $tileIcons = [
        ['bx-donate-heart', 'bg-primary bg-opacity-10 text-primary'],
        ['bx-line-chart', 'bg-success bg-opacity-10 text-success'],
        ['bx-code-alt', 'bg-warning bg-opacity-10 text-warning'],
        ['bx-calculator', 'bg-info bg-opacity-10 text-info'],
        ['bx-palette', 'bg-danger bg-opacity-10 text-danger'],
        ['bx-group', 'bg-primary bg-opacity-10 text-primary'],
        ['bx-package', 'bg-success bg-opacity-10 text-success'],
        ['bx-headphone', 'bg-warning bg-opacity-10 text-warning'],
        ];
        @endphp

        <div class="row g-3">
            @foreach ($industries->take(8) as $idx => $industry)
            @php [$iconName, $iconBg] = $tileIcons[$idx % count($tileIcons)]; @endphp
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ $searchAction }}?industry_id={{ $industry->id }}" class="industry-tile-card h-100">
                    <div class="industry-tile-icon {{ $iconBg }}">
                        <i class="bx {{ $iconName }}"></i>
                    </div>
                    <div class="fw-bold small mb-1 text-truncate w-100">{{ $industry->ten_nganh }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Xem việc làm <i
                            class="bx bx-right-arrow-alt"></i></div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ==================== 6. KHỐI TẠO CV & HỖ TRỢ ỨNG VIÊN ==================== --}}
<section class="py-5 bg-surface">
    <div class="container">
        <div class="support-banner-box p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-1 mb-2">
                        <i class="bx bx-file-blank me-1"></i>Tạo ấn tượng ngay từ vòng hồ sơ
                    </span>
                    <h2 class="h3 fw-bold mb-2">Tạo CV chuyên nghiệp & Nhận hỗ trợ 24/7</h2>
                    <p class="text-white-50 mb-4">
                        Chọn mẫu CV chuẩn nhà tuyển dụng để soạn trực tiếp trên web, hoặc tải lên file CV sẵn có từ máy
                        tính của bạn.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ $safeRoute('candidate.cv-builder.templates') }}"
                            class="btn btn-light text-brand fw-semibold px-4 rounded-pill">
                            <i class="bx bx-edit me-1"></i>Tạo CV theo mẫu
                        </a>
                        <a href="{{ $safeRoute('candidate.cvs.index') }}"
                            class="btn btn-outline-light fw-semibold px-4 rounded-pill">
                            <i class="bx bx-upload me-1"></i>Tải CV từ máy tính
                        </a>
                    </div>

                    <div
                        class="d-flex flex-wrap gap-4 small text-white-50 pt-3 border-top border-white border-opacity-25">
                        <div>
                            <i class="bx bx-phone-call text-white me-1"></i>Hotline:
                            <strong class="text-white">{{ config('jobnest.support.hotline') }}</strong>
                        </div>
                        <div>
                            <i class="bx bx-envelope text-white me-1"></i>Email:
                            <strong class="text-white">{{ config('jobnest.support.email') }}</strong>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 text-center">
                    @if ($supportImg)
                    <img src="{{ $supportImg }}" alt="Hỗ trợ ứng viên JobNest" class="img-fluid rounded-4"
                        style="max-height: 250px; object-fit: contain;">
                    @else
                    <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-4 text-start">
                        <div class="fw-bold mb-2 d-flex align-items-center gap-2">
                            <span class="badge bg-warning text-dark rounded-circle p-2"><i
                                    class="bx bx-bell-plus fs-5"></i></span>
                            <span>Cảnh báo việc làm tự động</span>
                        </div>
                        <p class="small text-white-50 mb-3">
                            Đăng ký Job Alerts để nhận gợi ý việc làm hằng ngày hoặc hằng tuần theo đúng ngành nghề, mức
                            lương và khu vực mong muốn.
                        </p>
                        <div class="d-flex align-items-center gap-2 small text-white">
                            <i class="bx bx-check-circle text-success"></i> Miễn phí 100% cho ứng viên
                        </div>
                        <div class="d-flex align-items-center gap-2 small text-white mt-1">
                            <i class="bx bx-check-circle text-success"></i> Cập nhật trạng thái hồ sơ tức thì
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@include('candidate.partials._support_widget')
@endsection