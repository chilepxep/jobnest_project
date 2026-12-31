@php
$employerBrand = $employerBrand ?? config('jobnest.employer_brand_name', 'Tuyendungso1');

// Helper tìm ảnh tự động trong public/images/employer/
$empImg = function (string $subPath) {
$full = public_path('images/employer/' . ltrim($subPath, '/'));
return file_exists($full) ? asset('images/employer/' . ltrim($subPath, '/')) : null;
};

$aboutMainImg = $empImg('about/team-main.jpg') ?? $empImg('about/team-main.png');
$aboutAvatars = [
$empImg('about/avatar-1.jpg') ?? $empImg('about/avatar-1.png'),
$empImg('about/avatar-2.jpg') ?? $empImg('about/avatar-2.png'),
$empImg('about/avatar-3.jpg') ?? $empImg('about/avatar-3.png'),
];

// Danh sách hotline theo khu vực vùng miền (dễ sửa trực tiếp tại đây)
$regionalHotlines = [
[
'region' => 'Hotline Tư vấn Tuyển dụng miền Bắc',
'accent' => 'emerald',
'contacts' => [
['phone' => '0399 176 339', 'href' => '0399176339', 'person' => 'Mr. Hiền'],
['phone' => '0398 407 739', 'href' => '0398407739', 'person' => 'Mr. Nam'],
],
],
[
'region' => 'Hotline Tư vấn Tuyển dụng miền Nam',
'accent' => 'brand',
'contacts' => [
['phone' => '0333 661 149', 'href' => '0333661149', 'person' => 'Mr. Hải'],
['phone' => '0834 517 229', 'href' => '0834517229', 'person' => 'Ms. Thảo'],
],
],
[
'region' => 'Hotline Hỗ trợ khách hàng & Khiếu nại',
'accent' => 'slate',
'contacts' => [
[
'phone' => config('jobnest.support.hotline', '1900 1234'),
'href' => config('jobnest.support.hotline_href', '19001234'),
'person' => 'CSKH Doanh nghiệp (8:00 – 17:30)',
],
],
],
];

// Danh sách đối tác (tự động lấy ảnh nếu có, chưa có sẽ hiện chữ thương hiệu gọn gàng)
$featuredClients = [
['name' => 'FPT Education', 'file' => 'partners/client-1.png', 'color' => '#ea580c'],
['name' => 'Shinhan Bank', 'file' => 'partners/client-2.png', 'color' => '#1d4ed8'],
['name' => 'Viettel', 'file' => 'partners/client-3.png', 'color' => '#dc2626'],
['name' => 'TEKY', 'file' => 'partners/client-4.png', 'color' => '#059669'],
['name' => 'Edupia', 'file' => 'partners/client-5.png', 'color' => '#2563eb'],
['name' => 'VTC10', 'file' => 'partners/client-6.png', 'color' => '#4338ca'],
];

$mediaPartners = [
['name' => 'GENK', 'file' => 'partners/media-1.png', 'color' => '#dc2626'],
['name' => 'VTV1', 'file' => 'partners/media-2.png', 'color' => '#1e293b'],
['name' => 'CafeF', 'file' => 'partners/media-3.png', 'color' => '#0f766e'],
];
@endphp

<style>
/* ==================== 1. VỀ CHÚNG TÔI (ABOUT US) ==================== */
.emp-about-section {
    background: #ffffff;
}

.emp-section-eyebrow {
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: #10b981;
}

.emp-about-shell {
    background: linear-gradient(145deg, #f8fafc 0%, #f1f5f9 100%);
    border: 1px solid #e2e8f0;
    border-radius: 1.5rem;
    padding: 3rem 2.75rem;
    position: relative;
    overflow: hidden;
}

.emp-about-copy p {
    color: #475569;
    font-size: 0.94rem;
    line-height: 1.75;
    margin-bottom: 1rem;
}

.emp-about-copy p:last-child {
    margin-bottom: 0;
}

/* Vòng tròn ảnh trung tâm & các vệ tinh xoay quanh */
.emp-about-visual {
    position: relative;
    width: 360px;
    height: 360px;
    max-width: 100%;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
}

.emp-about-orbit-outer {
    position: absolute;
    inset: 4px;
    border-radius: 50%;
    border: 1.5px dashed rgba(30, 41, 59, 0.16);
}

.emp-about-orbit-inner {
    position: absolute;
    inset: 38px;
    border-radius: 50%;
    border: 1px dashed rgba(105, 108, 255, 0.28);
}

.emp-about-ring {
    position: relative;
    z-index: 2;
    width: 248px;
    height: 248px;
    border-radius: 50%;
    padding: 18px;
    background: linear-gradient(135deg, #10b981 0%, #34d399 65%, #696cff 100%);
    box-shadow: 0 20px 44px rgba(16, 185, 129, 0.24);
}

.emp-about-photo {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    overflow: hidden;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
}

.emp-about-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.emp-about-photo-fallback {
    width: 100%;
    height: 100%;
    background: linear-gradient(145deg, #0f172a 0%, #1e293b 55%, #334155 100%);
    color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 1rem;
}

/* Icon & Avatar vệ tinh */
.emp-orbit-node {
    position: absolute;
    z-index: 3;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
}

.emp-orbit-icon {
    width: 40px;
    height: 40px;
    color: #ffffff;
    font-size: 1.2rem;
}

.emp-orbit-icon.node-tl {
    top: 52px;
    left: 16px;
    background: #10b981;
}

.emp-orbit-icon.node-mr {
    top: 50%;
    right: -6px;
    transform: translateY(-50%);
    background: var(--brand);
}

.emp-orbit-icon.node-bm {
    bottom: 6px;
    left: 58%;
    background: #1e293b;
}

.emp-orbit-avatar {
    width: 54px;
    height: 54px;
    border: 3px solid #ffffff;
    overflow: hidden;
    background: #e2e8f0;
    color: #1e293b;
    font-weight: 700;
    font-size: 0.85rem;
}

.emp-orbit-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.emp-orbit-avatar.av-top {
    top: -4px;
    left: 54%;
    transform: translateX(-50%);
}

.emp-orbit-avatar.av-bl {
    bottom: 42px;
    left: 0;
    width: 60px;
    height: 60px;
}

.emp-orbit-avatar.av-br {
    bottom: 54px;
    right: 12px;
    width: 46px;
    height: 46px;
}

/* ==================== 2. HOTLINE THEO KHU VỰC VÙNG MIỀN ==================== */
.emp-hotline-section {
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}

.emp-title-accent {
    border-left: 4px solid #10b981;
    padding-left: 0.85rem;
}

.emp-hotline-card {
    display: flex;
    align-items: center;
    gap: 0.9rem;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1rem;
    padding: 0.95rem 1.15rem;
    text-decoration: none;
    transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease;
}

.emp-hotline-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
    border-color: #10b981;
}

.emp-hotline-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.emp-hotline-icon.accent-emerald {
    background: rgba(16, 185, 129, 0.14);
    color: #059669;
}

.emp-hotline-icon.accent-brand {
    background: rgba(105, 108, 255, 0.14);
    color: var(--brand);
}

.emp-hotline-icon.accent-slate {
    background: rgba(30, 41, 59, 0.1);
    color: #1e293b;
}

.emp-hotline-phone {
    font-size: 0.98rem;
    font-weight: 800;
    color: #059669;
    line-height: 1.25;
}

.emp-hotline-card.card-brand .emp-hotline-phone {
    color: var(--brand);
}

.emp-hotline-card.card-slate .emp-hotline-phone {
    color: #1e293b;
}

/* ==================== 3. KHÁCH HÀNG TIÊU BIỂU & ĐỐI TÁC TRUYỀN THÔNG ==================== */
.emp-partners-section {
    background: #ffffff;
}

.emp-partner-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 1.25rem;
    padding: 1.75rem 1.85rem;
    height: 100%;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
}

.emp-partner-logo-tile {
    height: 76px;
    border-radius: 0.85rem;
    border: 1px solid #f1f5f9;
    background: #f8fafc;
    padding: 0.75rem 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.18s ease, border-color 0.18s ease, transform 0.18s ease;
}

.emp-partner-logo-tile:hover {
    background: #ffffff;
    border-color: rgba(105, 108, 255, 0.35);
    transform: translateY(-2px);
}

.emp-partner-logo-tile img {
    max-height: 44px;
    max-width: 100%;
    object-fit: contain;
}

.emp-partner-text-fallback {
    font-weight: 800;
    font-size: 1rem;
    letter-spacing: 0.3px;
    text-align: center;
}

@media (max-width: 991.98px) {
    .emp-about-shell {
        padding: 2rem 1.5rem;
    }

    .emp-about-visual {
        width: 300px;
        height: 300px;
    }

    .emp-about-ring {
        width: 210px;
        height: 210px;
        padding: 14px;
    }
}
</style>

{{-- ==================== PHẦN 1: VỀ CHÚNG TÔI (ABOUT US) ==================== --}}
<section id="about-us" class="emp-about-section py-5">
    <div class="container py-2">
        <div class="text-center mb-4">
            <div class="emp-section-eyebrow mb-1">ABOUT US</div>
            <h2 class="fw-bold mb-0" style="color: #1e293b;">Về chúng tôi</h2>
        </div>

        <div class="emp-about-shell">
            <div class="row g-4 g-lg-5 align-items-center">
                {{-- Cột trái: Nội dung giới thiệu --}}
                <div class="col-lg-6 emp-about-copy">
                    <p>
                        <strong class="text-dark">{{ $employerBrand }}</strong> là nền tảng công nghệ nhân sự (HR Tech)
                        tiên phong tại Việt Nam, xây dựng hệ sinh thái kết nối toàn diện giữa doanh nghiệp và người lao
                        động với các giải pháp chủ lực:
                    </p>
                    <p>
                        Cổng đăng tin tuyển dụng thông minh <strong class="text-dark">{{ $employerBrand }}</strong>, hệ
                        thống tìm kiếm & mở khóa hồ sơ CV chủ động, quy trình quản lý ứng viên tập trung và công cụ xây
                        dựng thương hiệu tuyển dụng minh bạch.
                    </p>
                    <p>
                        Đồng hành cùng hàng nghìn doanh nghiệp và cộng đồng ứng viên chất lượng trên toàn quốc, chúng
                        tôi không ngừng cải tiến công nghệ để rút ngắn thời gian sàng lọc, nâng cao tỷ lệ khớp hồ sơ và
                        tối ưu ngân sách tuyển dụng.
                    </p>
                    <p>
                        {{ $employerBrand }} kỳ vọng mang tới trải nghiệm số vượt trội cho cả nhà tuyển dụng lẫn ứng
                        viên, giúp doanh nghiệp thu hút và giữ chân nhân tài bền vững.
                    </p>
                </div>

                {{-- Cột phải: Vòng tròn đồ họa trung tâm + Vệ tinh --}}
                <div class="col-lg-6">
                    <div class="emp-about-visual">
                        <div class="emp-about-orbit-outer"></div>
                        <div class="emp-about-orbit-inner"></div>

                        {{-- 3 Icon vệ tinh phối 3 màu: Xanh ngọc - Tím - Slate --}}
                        <span class="emp-orbit-node emp-orbit-icon node-tl" title="Giải pháp sáng tạo">
                            <i class="bx bx-bulb"></i>
                        </span>
                        <span class="emp-orbit-node emp-orbit-icon node-mr" title="Kết nối nhân tài">
                            <i class="bx bx-user-check"></i>
                        </span>
                        <span class="emp-orbit-node emp-orbit-icon node-bm" title="Tăng trưởng tuyển dụng">
                            <i class="bx bx-rocket"></i>
                        </span>

                        {{-- 3 Avatar vệ tinh --}}
                        <span class="emp-orbit-node emp-orbit-avatar av-top">
                            @if ($aboutAvatars[0])
                            <img src="{{ $aboutAvatars[0] }}" alt="Đội ngũ tư vấn">
                            @else
                            <i class="bx bx-user fs-4 text-secondary"></i>
                            @endif
                        </span>
                        <span class="emp-orbit-node emp-orbit-avatar av-bl">
                            @if ($aboutAvatars[1])
                            <img src="{{ $aboutAvatars[1] }}" alt="Chuyên gia HR">
                            @else
                            <i class="bx bx-briefcase fs-4 text-secondary"></i>
                            @endif
                        </span>
                        <span class="emp-orbit-node emp-orbit-avatar av-br">
                            @if ($aboutAvatars[2])
                            <img src="{{ $aboutAvatars[2] }}" alt="Ứng viên">
                            @else
                            <i class="bx bx-smile fs-4 text-secondary"></i>
                            @endif
                        </span>

                        {{-- Ảnh tròn trung tâm --}}
                        <div class="emp-about-ring">
                            <div class="emp-about-photo">
                                @if ($aboutMainImg)
                                <img src="{{ $aboutMainImg }}" alt="Đội ngũ {{ $employerBrand }}">
                                @else
                                <div class="emp-about-photo-fallback">
                                    <i class="bx bx-buildings mb-2" style="font-size: 2.75rem; color: #34d399;"></i>
                                    <div class="fw-bold fs-5">{{ $employerBrand }}</div>
                                    <div class="small text-white-50">HR Tech Ecosystem</div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== PHẦN 2: SỐ ĐIỆN THOẠI LIÊN HỆ THEO VÙNG MIỀN ==================== --}}
<section id="regional-hotlines" class="emp-hotline-section py-5">
    <div class="container py-2">
        <div class="emp-title-accent mb-4">
            <h3 class="h4 fw-bold mb-1" style="color: #1e293b;">
                {{ $employerBrand }} Việt Nam mong muốn được hợp tác cùng Doanh nghiệp
            </h3>
            <p class="small text-muted mb-0">
                Đội ngũ chuyên viên của {{ $employerBrand }} luôn sẵn sàng tư vấn giải pháp tuyển dụng theo từng khu vực
                và đồng hành cùng Quý nhà tuyển dụng.
            </p>
        </div>

        <div class="row g-4">
            @foreach ($regionalHotlines as $group)
            <div class="col-md-4">
                <h6 class="fw-bold mb-3" style="color: #1e293b; min-height: 2.4rem;">
                    {{ $group['region'] }}
                </h6>

                <div class="d-flex flex-column gap-3">
                    @foreach ($group['contacts'] as $contact)
                    <a href="tel:{{ $contact['href'] }}" class="emp-hotline-card card-{{ $group['accent'] }}">
                        <span class="emp-hotline-icon accent-{{ $group['accent'] }}">
                            <i class="bx bxs-phone-call"></i>
                        </span>
                        <div>
                            <div class="emp-hotline-phone">{{ $contact['phone'] }}</div>
                            @if (!empty($contact['person']))
                            <div class="small text-muted">{{ $contact['person'] }}</div>
                            @endif
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== PHẦN 3: KHÁCH HÀNG TIÊU BIỂU & ĐỐI TÁC TRUYỀN THÔNG ==================== --}}
<section id="partners" class="emp-partners-section py-5">
    <div class="container py-2">
        <div class="text-center mb-5">
            <div class="emp-section-eyebrow mb-1">OUR PARTNERS</div>
            <h2 class="fw-bold mb-0" style="color: #1e293b;">
                Khách hàng tiêu biểu và đối tác truyền thông của <span class="text-brand">{{ $employerBrand }}</span>
            </h2>
        </div>

        <div class="row g-4 align-items-stretch">
            {{-- Cột trái: Khách hàng tiêu biểu --}}
            <div class="col-lg-7">
                <div class="emp-partner-box">
                    <div class="emp-title-accent mb-4">
                        <h4 class="h5 fw-bold mb-0" style="color: #1e293b;">Khách hàng tiêu biểu</h4>
                    </div>

                    <div class="row g-3">
                        @foreach ($featuredClients as $client)
                        @php $clientLogo = $empImg($client['file']); @endphp
                        <div class="col-6 col-sm-4">
                            <div class="emp-partner-logo-tile" title="{{ $client['name'] }}">
                                @if ($clientLogo)
                                <img src="{{ $clientLogo }}" alt="{{ $client['name'] }}">
                                @else
                                <span class="emp-partner-text-fallback" style=`color: {{ $client['color'] }};`>
                                    {{ $client['name'] }}
                                </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Cột phải: Đối tác truyền thông --}}
            <div class="col-lg-5">
                <div class="emp-partner-box">
                    <div class="emp-title-accent mb-4" style="border-left-color: var(--brand);">
                        <h4 class="h5 fw-bold mb-0" style="color: #1e293b;">Đối tác truyền thông</h4>
                    </div>

                    <div class="row g-3">
                        @foreach ($mediaPartners as $media)
                        @php $mediaLogo = $empImg($media['file']); @endphp
                        <div class="col-6 col-sm-12">
                            <div class="emp-partner-logo-tile" title="{{ $media['name'] }}">
                                @if ($mediaLogo)
                                <img src="{{ $mediaLogo }}" alt="{{ $media['name'] }}">
                                @else
                                <span class="emp-partner-text-fallback fs-5" style=`color: {{ $media['color'] }};`>
                                    {{ $media['name'] }}
                                </span>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>