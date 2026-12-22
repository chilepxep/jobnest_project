@extends('layouts.candidate')

@section('title', 'Tìm việc làm & Tạo CV chuyên nghiệp')

@push('styles')
<style>
.hero-wrap {
    background: linear-gradient(180deg, #ffffff 0%, #f3f4ff 100%);
    padding: 4rem 0 0;
    position: relative;
    overflow: hidden;
}

.search-pill-box {
    background: #fff;
    border: 1px solid var(--brand-border);
    border-radius: 1.25rem;
    box-shadow: 0 16px 40px rgba(105, 108, 255, 0.12);
    padding: 0.65rem;
}

.hero-stat-bar {
    background: linear-gradient(90deg, var(--brand-deep) 0%, var(--brand) 100%);
    color: #fff;
}

.job-card,
.company-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #fff;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.job-card:hover,
.company-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(56, 69, 81, 0.08);
    border-color: var(--brand-border);
}

.job-card.is-highlight {
    border-color: var(--brand);
    background: linear-gradient(180deg, #fafaff 0%, #ffffff 100%);
}

.company-logo-box {
    width: 56px;
    height: 56px;
    border-radius: 0.75rem;
    border: 1px solid #eceef1;
    background: #fff;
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

.cta-banner {
    background: linear-gradient(135deg, var(--brand-deep) 0%, var(--brand) 100%);
    color: #fff;
    border-radius: 1.25rem;
}

.job-title-clamp {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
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
@endphp

{{-- ==================== 1. HERO + THANH TÌM KIẾM NHANH ==================== --}}
<section class="hero-wrap">
    <div class="container pb-5">
        <div class="text-center mx-auto mb-4" style="max-width: 760px;">
            <span class="badge bg-brand-soft text-brand rounded-pill px-3 py-2 fw-semibold mb-3">
                <i class="bx bx-sparkles me-1"></i>Tìm việc đúng ý — Tạo CV chuẩn HR
            </span>
            <h1 class="fw-bold display-5 mb-3">
                Tìm kiếm cơ hội nghề nghiệp tiếp theo cùng <span class="text-brand">JobNest</span>
            </h1>
            <p class="text-muted fs-6 mb-0">
                Khám phá hàng trăm tin tuyển dụng đã kiểm duyệt, tạo CV trực tiếp theo mẫu có sẵn và theo dõi tiến độ
                ứng tuyển minh bạch.
            </p>
        </div>

        <form method="GET" action="{{ $searchAction }}" class="search-pill-box mx-auto" style="max-width: 980px;">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-muted"><i
                                class="bx bx-search fs-5"></i></span>
                        <input type="text" name="q" class="form-control border-0 shadow-none"
                            placeholder="Vị trí tuyển dụng, kỹ năng, tên công ty...">
                    </div>
                </div>
                <div class="col-12 col-md-5 col-lg-3">
                    <select name="industry_id" class="form-select border-0 bg-surface rounded-3 shadow-none">
                        <option value="">Tất cả ngành nghề</option>
                        @foreach ($industries as $industry)
                        <option value="{{ $industry->id }}">{{ $industry->ten_nganh }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-5 col-lg-2">
                    <select name="province_id" class="form-select border-0 bg-surface rounded-3 shadow-none">
                        <option value="">Toàn quốc</option>
                        @foreach ($provinces as $province)
                        <option value="{{ $province->id }}">{{ $province->ten_tinh }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-2 col-lg-2 d-grid">
                    <button type="submit" class="btn btn-brand rounded-3 py-2">
                        Tìm việc
                    </button>
                </div>
            </div>
        </form>

        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3 small">
            <span class="text-muted py-1">Gợi ý nhanh:</span>
            @foreach (['Laravel', 'Marketing', 'Kế toán', 'Kinh doanh', 'Thiết kế'] as $chip)
            <a href="{{ $searchAction }}?q={{ urlencode($chip) }}"
                class="badge rounded-pill bg-white text-dark border text-decoration-none px-3 py-2 fw-normal">
                {{ $chip }}
            </a>
            @endforeach
        </div>
    </div>

    {{-- Thanh thống kê --}}
    <div class="hero-stat-bar py-3">
        <div class="container">
            <div class="row g-3 text-center">
                <div class="col-6 col-md-3">
                    <div class="fw-bold fs-4">{{ number_format($stats['active_jobs']) }}+</div>
                    <div class="small text-white-50">Việc làm đang tuyển</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fw-bold fs-4">{{ number_format($stats['companies']) }}+</div>
                    <div class="small text-white-50">Doanh nghiệp đã duyệt</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fw-bold fs-4">{{ number_format($stats['industries']) }}+</div>
                    <div class="small text-white-50">Ngành nghề đa dạng</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fw-bold fs-4">{{ number_format($stats['candidates']) }}+</div>
                    <div class="small text-white-50">Ứng viên đồng hành</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== 2. VIỆC LÀM NỔI BẬT ==================== --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Việc làm <span class="text-brand">nổi bật</span></h2>
                <p class="text-muted mb-0">Cơ hội mới nhất từ các doanh nghiệp đã xác thực trên JobNest.</p>
            </div>
            <a href="{{ $safeRoute('candidate.jobs.index') }}" class="btn btn-pill-outline btn-sm px-3">
                Xem tất cả việc làm <i class="bx bx-right-arrow-alt ms-1"></i>
            </a>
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
                    {{-- Huy hiệu ngọn lửa ngôi sao ở góc trên trái nếu có quyền đặc biệt --}}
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
                                @if ($isHot)
                                <span class="badge-hot-pill">HOT</span>
                                @endif
                                @if ($isUrgent)
                                <span class="badge-urgent-pill">GẤP</span>
                                @endif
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
                <div class="text-center py-5 text-muted bg-surface rounded-4">
                    Hiện chưa có tin tuyển dụng phù hợp. Hãy quay lại sau!
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ==================== 3. CÔNG TY HÀNG ĐẦU ==================== --}}
<section class="py-5 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Công ty <span class="text-brand">hàng đầu</span></h2>
                <p class="text-muted mb-0">Xem hồ sơ doanh nghiệp, môi trường làm việc và đánh giá thực tế.</p>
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
            @endphp
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ $safeRoute('candidate.companies.show', ['slug' => $company->slug]) }}"
                    class="company-card p-3 h-100 d-flex flex-column align-items-center text-center text-decoration-none text-dark">
                    <div class="company-logo-box mb-3" style="width: 68px; height: 68px;">
                        @if ($cLogo)
                        <img src="{{ $cLogo }}" alt="{{ $company->ten_cong_ty }}">
                        @else
                        <span
                            class="fw-bold text-brand fs-4">{{ mb_strtoupper(mb_substr($company->ten_cong_ty, 0, 1)) }}</span>
                        @endif
                    </div>
                    <h6 class="fw-bold mb-1 text-truncate w-100">{{ $company->ten_cong_ty }}</h6>
                    <div class="small text-muted mb-2 text-truncate w-100">
                        {{ $company->industry?->ten_nganh ?? 'Đa ngành' }}
                    </div>
                    <div class="mt-auto d-flex gap-2 small">
                        <span class="badge bg-brand-soft text-brand">{{ $company->active_jobs_count }} việc</span>
                        <span class="badge bg-surface text-muted">{{ number_format($company->so_nguoi_theo_doi) }} theo
                            dõi</span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ==================== 4. CTA TẠO CV & HỖ TRỢ ==================== --}}
<section class="py-5">
    <div class="container">
        <div class="cta-banner p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h2 class="fw-bold mb-2">Tạo CV chuyên nghiệp chỉ trong vài phút</h2>
                    <p class="text-white-50 mb-4">
                        Chọn mẫu CV chuẩn nhà tuyển dụng để soạn trực tiếp trên web, hoặc tải lên file CV sẵn có từ máy
                        tính của bạn.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ $safeRoute('candidate.cv-builder.templates') }}"
                            class="btn btn-light text-brand fw-semibold px-4 rounded-pill">
                            <i class="bx bx-edit me-1"></i>Tạo CV theo mẫu
                        </a>
                        <a href="{{ $safeRoute('candidate.cvs.index') }}"
                            class="btn btn-outline-light fw-semibold px-4 rounded-pill">
                            <i class="bx bx-upload me-1"></i>Tải CV từ máy tính
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bg-white bg-opacity-10 rounded-4 p-4">
                        <div class="fw-bold mb-2"><i class="bx bx-bell-plus me-1"></i>Cảnh báo việc làm & Hỗ trợ</div>
                        <p class="small text-white-50 mb-3">
                            Đăng ký Job Alerts để nhận gợi ý việc làm hằng ngày hoặc hằng tuần theo đúng ngành và khu
                            vực mong muốn.
                        </p>
                        <div class="small">
                            Hotline: <strong>{{ config('jobnest.support.hotline') }}</strong>
                            · Email: <strong>{{ config('jobnest.support.email') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection