@php
$employerBrand = $employerBrand ?? config('jobnest.employer_brand_name', 'Tuyendungso1');
$candidateBrand = config('jobnest.brand_name', 'JobNest');
$support = config('jobnest.support', []);
$branches = config('jobnest.branches', []);

$loginUrl = $loginUrl ?? (\Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/login'));
$registerUrl = $registerUrl ?? (\Illuminate\Support\Facades\Route::has('employer.register.step1')
? route('employer.register.step1')
: url('/employer/register'));

$logoImg = file_exists(public_path('images/logo_jobnest.png'))
? asset('images/logo_jobnest.png')
: null;

$qrImg = collect(['images/employer/footer-qr.png', 'images/candidate/footer-qr.png'])
->map(fn ($path) => file_exists(public_path($path)) ? asset($path) : null)
->filter()
->first();
@endphp

<style>
/* ==================== FOOTER NHÀ TUYỂN DỤNG ==================== */
.emp-footer {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    color: #475569;
    font-size: 0.875rem;
}

.emp-footer-heading {
    font-size: 0.9rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.85rem;
}

.emp-footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.emp-footer-links a {
    color: #475569;
    text-decoration: none;
    transition: color 0.15s ease;
}

.emp-footer-links a:hover {
    color: #10b981;
}

.emp-store-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #0f172a;
    color: #ffffff !important;
    border-radius: 8px;
    padding: 0.42rem 0.85rem;
    text-decoration: none;
    line-height: 1.15;
    transition: transform 0.15s ease, background-color 0.15s ease;
}

.emp-store-btn:hover {
    background: #1e293b;
    transform: translateY(-1px);
}

.emp-social-circle {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    color: #ffffff !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.05rem;
    text-decoration: none;
    transition: transform 0.15s ease, opacity 0.15s ease;
}

.emp-social-circle:hover {
    transform: translateY(-2px);
    opacity: 0.9;
}

.emp-social-fb {
    background: #1877f2;
}

.emp-social-in {
    background: #0a66c2;
}

.emp-social-yt {
    background: #ff0000;
}

.emp-social-zalo {
    background: #0068ff;
    font-size: 0.68rem;
    font-weight: 800;
}

.emp-qr-card {
    width: 96px;
    height: 96px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 6px;
    background: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.emp-trust-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 0.42rem 0.8rem;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 0.78rem;
    font-weight: 700;
    color: #1e293b;
}

/* Dãy thẻ Hệ sinh thái HR Tech nền pastel sáng giống mẫu */
.emp-eco-tile {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    padding: 1rem 1.05rem;
    border-radius: 14px;
    text-decoration: none;
    height: 100%;
    border: 1px solid transparent;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.emp-eco-tile:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
}

.emp-eco-tile.eco-soft-emerald {
    background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
    border-color: rgba(16, 185, 129, 0.22);
}

.emp-eco-tile.eco-soft-amber {
    background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    border-color: rgba(245, 158, 11, 0.25);
}

.emp-eco-tile.eco-soft-brand {
    background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
    border-color: rgba(105, 108, 255, 0.22);
}

.emp-eco-tile.eco-soft-slate {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-color: rgba(30, 41, 59, 0.14);
}

.emp-eco-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.45rem;
    flex-shrink: 0;
    background: #ffffff;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
}
</style>

<footer class="emp-footer">
    {{-- ==================== PHẦN 1: THƯƠNG HIỆU, LIÊN KẾT & MÃ QR ==================== --}}
    <div class="container py-5">
        <div class="row g-4">
            {{-- Cột 1: Brand + Mô tả cổng Doanh nghiệp + Tải app + Cộng đồng --}}
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none mb-2">
                    @if ($logoImg)
                    <img src="{{ $logoImg }}" alt="{{ $employerBrand }}" class="rounded-3 object-fit-contain"
                        style="height: 38px; width: auto;">
                    @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                        style="width: 38px; height: 38px; background: var(--brand);">
                        <i class="bx bx-briefcase-alt-2 fs-4"></i>
                    </span>
                    @endif
                    <span class="fs-4 fw-bold" style="color: #1e293b;">{{ $employerBrand }}</span>
                </a>

                <div class="fw-bold small mb-2" style="color: #10b981;">
                    Tiếp lợi thế, nối thành công
                </div>

                <p class="small text-muted mb-3" style="line-height: 1.65;">
                    <strong class="text-dark">{{ $employerBrand }}</strong> là nền tảng đăng tin tuyển dụng dành riêng
                    cho Doanh nghiệp, thuộc hệ sinh thái {{ $candidateBrand }}. Nếu bạn là người tìm việc, vui lòng truy
                    cập cổng thông tin ứng viên tại
                    <a href="{{ route('candidate.home') }}" class="fw-bold text-dark text-decoration-none">
                        {{ $candidateBrand }}
                    </a>.
                </p>

                {{-- Ứng dụng tải xuống --}}
                <div class="mb-3">
                    <div class="emp-footer-heading mb-2" style="font-size: 0.84rem;">Ứng dụng tải xuống</div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="emp-store-btn">
                            <i class="bx bxl-apple fs-4"></i>
                            <div>
                                <div style="font-size: 0.6rem; opacity: 0.8;">Available on the</div>
                                <div class="fw-semibold" style="font-size: 0.8rem;">App Store</div>
                            </div>
                        </a>
                        <a href="#" class="emp-store-btn">
                            <i class="bx bxl-play-store fs-4"></i>
                            <div>
                                <div style="font-size: 0.6rem; opacity: 0.8;">GET IT ON</div>
                                <div class="fw-semibold" style="font-size: 0.8rem;">Google Play</div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Cộng đồng --}}
                <div>
                    <div class="emp-footer-heading mb-2" style="font-size: 0.84rem;">Cộng đồng {{ $employerBrand }}
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="#" target="_blank" rel="noopener" class="emp-social-circle emp-social-fb"
                            title="Facebook">
                            <i class="bx bxl-facebook"></i>
                        </a>
                        <a href="#" target="_blank" rel="noopener" class="emp-social-circle emp-social-in"
                            title="LinkedIn">
                            <i class="bx bxl-linkedin"></i>
                        </a>
                        <a href="#" target="_blank" rel="noopener" class="emp-social-circle emp-social-yt"
                            title="YouTube">
                            <i class="bx bxl-youtube"></i>
                        </a>
                        <a href="https://zalo.me/0834517229" target="_blank" rel="noopener noreferrer"
                            class="emp-social-circle emp-social-zalo" title="Zalo hỗ trợ">
                            Zalo
                        </a>
                    </div>
                </div>
            </div>

            {{-- Cột 2: Dịch vụ & Giải pháp --}}
            <div class="col-lg-2 col-md-6 col-6">
                <div class="emp-footer-heading">Dịch vụ & Giải pháp</div>
                <ul class="emp-footer-links">
                    <li><a href="#services">Giới thiệu dịch vụ</a></li>
                    <li><a href="#pricing">Bảng giá dịch vụ</a></li>
                    <li><a href="#university-network">Mạng lưới đại học</a></li>
                    <li><a href="#regional-hotlines">Liên hệ tư vấn</a></li>
                    <li><a href="#support">Hỗ trợ doanh nghiệp</a></li>
                </ul>
            </div>

            {{-- Cột 3: Về doanh nghiệp & Tài khoản --}}
            <div class="col-lg-2 col-md-6 col-6">
                <div class="emp-footer-heading">Về {{ $employerBrand }}</div>
                <ul class="emp-footer-links">
                    <li><a href="#about-us">Giới thiệu</a></li>
                    <li><a href="#partners">Khách hàng & Đối tác</a></li>
                    <li><a href="{{ $loginUrl }}">Đăng nhập HR</a></li>
                    <li><a href="{{ $registerUrl }}">Đăng ký Nhà tuyển dụng</a></li>
                    <li><a href="{{ route('candidate.home') }}">Cổng người tìm việc</a></li>
                </ul>
            </div>

            {{-- Cột 4: Thông tin & Pháp lý --}}
            <div class="col-lg-2 col-md-6 col-7">
                <div class="emp-footer-heading">Thông tin & Pháp lý</div>
                <ul class="emp-footer-links mb-3">
                    <li><a href="#">Quy chế hoạt động</a></li>
                    <li><a href="#">Điều khoản dịch vụ</a></li>
                    <li><a href="#">Chính sách quyền riêng tư</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                </ul>
                <a href="tel:{{ $support['hotline_href'] ?? '19001234' }}"
                    class="btn btn-sm rounded-pill px-3 fw-semibold"
                    style="border: 1px solid #10b981; color: #059669; font-size: 0.78rem;">
                    Hotline: {{ $support['hotline'] ?? '1900 1234' }} <i class="bx bx-right-arrow-alt"></i>
                </a>
            </div>

            {{-- Cột 5: Mã QR truy cập nhanh --}}
            <div class="col-lg-2 col-md-6 col-5 text-lg-end text-center">
                <div class="d-inline-flex flex-column align-items-center">
                    <div class="emp-qr-card mb-1">
                        @if ($qrImg)
                        <img src="{{ $qrImg }}" alt="QR {{ $employerBrand }}" class="w-100 h-100 object-fit-contain">
                        @else
                        <i class="bx bx-qr text-dark" style="font-size: 4.5rem;"></i>
                        @endif
                    </div>
                    <div class="fw-semibold" style="font-size: 0.74rem; color: #10b981;">
                        {{ strtolower($employerBrand) }}.vn
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PHẦN 2: PHÁP LÝ, ĐA CHI NHÁNH & CHỨNG NHẬN ==================== --}}
    <div class="border-top">
        <div class="container py-4">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 small">
                        <li class="d-flex align-items-start gap-2">
                            <i class="bx bx-file-blank fs-5 flex-shrink-0" style="color: #10b981;"></i>
                            <div>
                                <span class="text-muted d-inline-block" style="min-width: 145px;">Đăng ký kinh doanh
                                    số:</span>
                                <strong class="text-dark">0107307178</strong>
                            </div>
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bx bx-spreadsheet fs-5 flex-shrink-0" style="color: #10b981;"></i>
                            <div>
                                <span class="text-muted d-inline-block" style="min-width: 145px;">Giấy phép hoạt
                                    động:</span>
                                <strong class="text-dark">18/SLĐTBXH-GP</strong>
                            </div>
                        </li>
                        @foreach ($branches as $branch)
                        <li class="d-flex align-items-start gap-2">
                            <i class="bx bxs-map fs-5 flex-shrink-0" style="color: #10b981;"></i>
                            <div>
                                <span class="text-muted d-inline-block"
                                    style="min-width: 145px;">{{ $branch['label'] }}:</span>
                                <strong class="text-dark fw-medium">{{ $branch['address'] }}</strong>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-lg-4 d-flex flex-wrap justify-content-lg-end gap-2">
                    <span class="emp-trust-pill">
                        <i class="bx bxs-shield-check text-success fs-5"></i>
                        <span>DMCA Protected</span>
                    </span>
                    <span class="emp-trust-pill">
                        <i class="bx bxs-check-circle text-danger fs-5"></i>
                        <span>Đã đăng ký BCT</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== PHẦN 3: HỆ SINH THÁI HR TECH & BẢN QUYỀN ==================== --}}
    <div class="border-top bg-light bg-opacity-50">
        <div class="container py-4">
            <div class="text-center fw-bold small text-dark mb-3">
                Hệ sinh thái HR Tech của {{ $employerBrand }}
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('candidate.jobs.index') }}" class="emp-eco-tile eco-soft-emerald">
                        <div style="min-width: 0;">
                            <div class="fw-bold small mb-1" style="color: #059669;">{{ $candidateBrand }}</div>
                            <div class="text-muted" style="font-size: 0.76rem; line-height: 1.4;">
                                Nền tảng công nghệ tuyển dụng thông minh
                            </div>
                        </div>
                        <span class="emp-eco-badge" style="color: #10b981;">
                            <i class="bx bx-chip"></i>
                        </span>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <a href="#pricing" class="emp-eco-tile eco-soft-amber">
                        <div style="min-width: 0;">
                            <div class="fw-bold small mb-1" style="color: #d97706;">{{ $employerBrand }} Pro</div>
                            <div class="text-muted" style="font-size: 0.76rem; line-height: 1.4;">
                                Kết nối ứng viên chất lượng – doanh nghiệp hàng đầu
                            </div>
                        </div>
                        <span class="emp-eco-badge" style="color: #f59e0b;">
                            <i class="bx bx-crown"></i>
                        </span>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <a href="{{ route('candidate.cv-builder.templates') }}" class="emp-eco-tile eco-soft-brand">
                        <div style="min-width: 0;">
                            <div class="fw-bold small mb-1 text-brand">CV Builder</div>
                            <div class="text-muted" style="font-size: 0.76rem; line-height: 1.4;">
                                Công cụ tạo & chuẩn hóa hồ sơ ứng viên chuẩn HR
                            </div>
                        </div>
                        <span class="emp-eco-badge text-brand">
                            <i class="bx bx-file-blank"></i>
                        </span>
                    </a>
                </div>

                <div class="col-sm-6 col-lg-3">
                    <a href="#services" class="emp-eco-tile eco-soft-slate">
                        <div style="min-width: 0;">
                            <div class="fw-bold small mb-1" style="color: #1e293b;">HR Smart Hiring</div>
                            <div class="text-muted" style="font-size: 0.76rem; line-height: 1.4;">
                                Giải pháp quản trị tuyển dụng & săn CV hiệu suất cao
                            </div>
                        </div>
                        <span class="emp-eco-badge" style="color: #1e293b;">
                            <i class="bx bx-rocket"></i>
                        </span>
                    </a>
                </div>
            </div>

            <div class="text-center text-muted small pt-3 border-top">
                © 2024 - {{ date('Y') }} {{ $employerBrand }} Vietnam JSC. All rights reserved.
            </div>
        </div>
    </div>
</footer>