@php
$brandName = config('jobnest.brand_name', 'JobNest');
$support = config('jobnest.support', []);
$branches = config('jobnest.branches', []);

$footerRoute = fn (string $name, array $params = []) => \Illuminate\Support\Facades\Route::has($name)
? route($name, $params)
: '#';

$qrImgPath = file_exists(public_path('images/candidate/footer-qr.png'))
? asset('images/candidate/footer-qr.png')
: null;
@endphp

<footer class="jn-footer mt-auto">
    {{-- ==================== PHẦN 1: 4 CỘT THÔNG TIN & LIÊN KẾT ==================== --}}
    <div class="container py-5">
        <div class="row g-4">
            {{-- Cột 1: Brand + Chứng nhận + Liên hệ + Ứng dụng + MXH --}}
            <div class="col-lg-4 col-md-6">
                <a href="{{ $footerRoute('candidate.home') }}"
                    class="d-inline-flex align-items-center gap-2 text-decoration-none mb-3">
                    <img src="{{ asset('images/logo_jobnest.png') }}" alt="{{ $brandName }}"
                        class="rounded-3 object-fit-contain" style="height: 38px; width: auto;">
                    <span class="fs-4 fw-bold text-dark">{{ $brandName }}</span>
                </a>


                {{-- Liên hệ --}}
                <div class="mb-3">
                    <div class="jn-footer-title mb-2">Liên hệ</div>
                    <div class="mb-1">
                        Hotline:
                        <a href="tel:{{ $support['hotline_href'] ?? '' }}"
                            class="fw-bold text-dark text-decoration-none">
                            {{ $support['hotline'] ?? '1900 1234' }}
                        </a>
                        @if (!empty($support['working_hours']))
                        <span class="text-muted small">({{ $support['working_hours'] }})</span>
                        @endif
                    </div>
                    <div>
                        Email:
                        <a href="mailto:{{ $support['email'] ?? '' }}" class="fw-bold text-dark text-decoration-none">
                            {{ $support['email'] ?? 'support@jobnest.vn' }}
                        </a>
                    </div>
                </div>

                {{-- Ứng dụng tải xuống --}}
                <div class="mb-3">
                    <div class="jn-footer-title mb-2">Ứng dụng tải xuống</div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#" class="jn-store-btn">
                            <i class="bx bxl-apple fs-4"></i>
                            <div>
                                <div style="font-size: 0.62rem; opacity: 0.8;">Download on the</div>
                                <div class="fw-semibold" style="font-size: 0.82rem;">App Store</div>
                            </div>
                        </a>
                        <a href="#" class="jn-store-btn">
                            <i class="bx bxl-play-store fs-4"></i>
                            <div>
                                <div style="font-size: 0.62rem; opacity: 0.8;">GET IT ON</div>
                                <div class="fw-semibold" style="font-size: 0.82rem;">Google Play</div>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Cộng đồng --}}
                <div>
                    <div class="jn-footer-title mb-2">Cộng đồng {{ $brandName }}</div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="#" target="_blank" rel="noopener" class="jn-social-btn" title="Facebook">
                            <i class="bx bxl-facebook"></i>
                        </a>
                        <a href="#" target="_blank" rel="noopener" class="jn-social-btn" title="YouTube">
                            <i class="bx bxl-youtube"></i>
                        </a>
                        <a href="#" target="_blank" rel="noopener" class="jn-social-btn" title="TikTok">
                            <i class="bx bxl-tiktok"></i>
                        </a>
                        <a href="#" target="_blank" rel="noopener" class="jn-social-btn" title="LinkedIn">
                            <i class="bx bxl-linkedin"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Cột 2: Về JobNest + Nhà tuyển dụng --}}
            <div class="col-lg-2 col-md-6 col-6">
                <div class="jn-footer-title">Về {{ $brandName }}</div>
                <ul class="jn-footer-links mb-4">
                    <li><a href="{{ $footerRoute('candidate.home') }}">Giới thiệu</a></li>
                    <li><a href="{{ $footerRoute('candidate.companies.index') }}">Doanh nghiệp tiêu biểu</a></li>
                    <li><a href="mailto:{{ $support['email'] ?? '' }}">Liên hệ hợp tác</a></li>
                    <li><a href="#">Hỏi đáp (FAQ)</a></li>
                    <li><a href="#">Chính sách bảo mật</a></li>
                    <li><a href="#">Điều khoản dịch vụ</a></li>
                </ul>

                <div class="jn-footer-title">Nhà tuyển dụng</div>
                <ul class="jn-footer-links">
                    <li><a href="{{ $footerRoute('employer.dashboard') }}">Đăng tin tuyển dụng</a></li>
                    <li><a href="{{ $footerRoute('employer.login') }}">Đăng nhập HR</a></li>
                    <li><a href="{{ $footerRoute('candidate.reports.index') }}">Báo cáo vi phạm</a></li>
                </ul>
            </div>

            {{-- Cột 3: Hồ sơ và CV + Khám phá --}}
            <div class="col-lg-3 col-md-6 col-6">
                <div class="jn-footer-title">Hồ sơ và CV</div>
                <ul class="jn-footer-links mb-4">
                    <li><a href="{{ $footerRoute('candidate.cvs.index') }}">Quản lý CV của bạn</a></li>
                    <li><a href="{{ $footerRoute('candidate.cv-builder.templates') }}">Tạo CV online theo mẫu</a></li>
                    <li><a href="{{ $footerRoute('candidate.profile.edit') }}">{{ $brandName }} Profile</a></li>
                    <li><a href="{{ $footerRoute('candidate.applications.index') }}">Việc làm đã ứng tuyển</a></li>
                    <li><a href="{{ $footerRoute('candidate.saved-jobs.index') }}">Việc làm đã lưu</a></li>
                </ul>

                <div class="jn-footer-title">Khám phá</div>
                <ul class="jn-footer-links">
                    <li><a href="{{ $footerRoute('candidate.companies.index') }}">Danh sách công ty</a></li>
                    <li><a href="{{ $footerRoute('candidate.followed-companies.index') }}">Công ty đang theo dõi</a>
                    </li>
                </ul>
            </div>

            {{-- Cột 4: Xây dựng sự nghiệp + Hỗ trợ ứng viên --}}
            <div class="col-lg-3 col-md-6">
                <div class="jn-footer-title">Xây dựng sự nghiệp</div>
                <ul class="jn-footer-links mb-4">
                    <li><a href="{{ $footerRoute('candidate.jobs.index') }}">Việc làm tốt nhất</a></li>
                    <li><a href="{{ $footerRoute('candidate.jobs.index', ['sort' => 'newest']) }}">Việc làm mới nhất</a>
                    </li>
                    <li><a href="{{ $footerRoute('candidate.jobs.index', ['sort' => 'salary']) }}">Việc làm lương
                            cao</a></li>
                    <li><a href="{{ $footerRoute('candidate.notifications.index') }}">Thông báo việc làm</a></li>
                </ul>

                <div class="jn-footer-title">Hỗ trợ ứng viên</div>
                <ul class="jn-footer-links">
                    <li><a href="{{ $support['zalo_url'] ?? '#' }}">Kênh hỗ trợ Zalo OA</a></li>
                    <li><span class="text-muted">Phản hồi:
                            {{ $support['response_time'] ?? 'trong 2 giờ làm việc' }}</span></li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ==================== PHẦN 2: ĐA CHI NHÁNH + MÃ QR + HỆ SINH THÁI ==================== --}}
    <div class="border-top">
        <div class="container py-4">
            {{-- Hàng 1: Danh sách chi nhánh (trái) + QR Code (phải) --}}
            <div class="row g-4 align-items-center mb-4">
                <div class="col-lg-9">
                    <h6 class="fw-bold text-dark text-uppercase mb-3" style="letter-spacing: 0.3px;">
                        NỀN TẢNG TUYỂN DỤNG & VIỆC LÀM HÀNG ĐẦU VIỆT NAM
                    </h6>

                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0">
                        @foreach ($branches as $branch)
                        <li class="d-flex align-items-start gap-2">
                            <i class="bx bxs-map text-success fs-5 flex-shrink-0" style="margin-top: 1px;"></i>
                            <div>
                                <span class="text-muted">{{ $branch['label'] }}:</span>
                                <strong class="text-dark fw-medium">{{ $branch['address'] }}</strong>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                </div>

                <div class="col-lg-3 text-lg-end text-center">
                    <div class="d-inline-flex flex-column align-items-center">
                        <div class="jn-qr-box mb-1">
                            @if ($qrImgPath)
                            <img src="{{ $qrImgPath }}" alt="QR {{ $brandName }}"
                                class="w-100 h-100 object-fit-contain">
                            @else
                            <i class="bx bx-qr text-dark" style="font-size: 4.5rem;"></i>
                            @endif
                        </div>
                        <div class="text-success fw-semibold text-center"
                            style="font-size: 0.72rem; max-width: 120px; line-height: 1.3;">
                            Quét mã để truy cập {{ $brandName }} nhanh hơn
                        </div>
                    </div>
                </div>
            </div>

            {{-- Hàng 2: Hệ sinh thái HR Tech (4 thẻ màu ngang) --}}
            <div class="mb-4">
                <div class="jn-footer-title mb-3">Hệ sinh thái HR Tech của {{ $brandName }}</div>
                <div class="row g-3">
                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ $footerRoute('candidate.jobs.index') }}" class="jn-eco-card eco-emerald">
                            <span class="jn-eco-icon"><i class="bx bx-chip"></i></span>
                            <div style="min-width: 0;">
                                <div class="fw-semibold" style="font-size: 0.8rem; line-height: 1.35;">
                                    Nền tảng công nghệ tuyển dụng thông minh
                                </div>
                                <div class="small mt-1" style="font-size: 0.72rem; opacity: 0.85;">{{ $brandName }}
                                    Platform</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ $footerRoute('candidate.cv-builder.templates') }}" class="jn-eco-card eco-amber">
                            <span class="jn-eco-icon"><i class="bx bx-file-blank"></i></span>
                            <div style="min-width: 0;">
                                <div class="fw-semibold" style="font-size: 0.8rem; line-height: 1.35;">
                                    Công cụ tạo & chuẩn hóa CV chuyên nghiệp
                                </div>
                                <div class="small mt-1" style="font-size: 0.72rem; opacity: 0.85;">{{ $brandName }} CV
                                    Builder</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ $footerRoute('candidate.companies.index') }}" class="jn-eco-card eco-blue">
                            <span class="jn-eco-icon"><i class="bx bx-shield-quarter"></i></span>
                            <div style="min-width: 0;">
                                <div class="fw-semibold" style="font-size: 0.8rem; line-height: 1.35;">
                                    Xác thực doanh nghiệp & đánh giá minh bạch
                                </div>
                                <div class="small mt-1" style="font-size: 0.72rem; opacity: 0.85;">{{ $brandName }}
                                    Reviews</div>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-lg-3">
                        <a href="{{ $footerRoute('employer.dashboard') }}" class="jn-eco-card eco-green">
                            <span class="jn-eco-icon"><i class="bx bx-rocket"></i></span>
                            <div style="min-width: 0;">
                                <div class="fw-semibold" style="font-size: 0.8rem; line-height: 1.35;">
                                    Giải pháp quản trị tuyển dụng hiệu suất cao
                                </div>
                                <div class="small mt-1" style="font-size: 0.72rem; opacity: 0.85;">{{ $brandName }}
                                    Employer</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Hàng 3: Bản quyền --}}
            <div class="text-center text-muted small pt-3 border-top">
                © 2024 - {{ date('Y') }} {{ $brandName }} Vietnam JSC. All rights reserved.
            </div>
        </div>
    </div>
</footer>