@extends('layouts.candidate')

@section('title', $job->tieu_de)

@push('styles')
<style>
.detail-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #fff;
}

.job-content-prose {
    line-height: 1.75;
    color: #4b5563;
    white-space: pre-line;
}

.info-pill-icon {
    width: 42px;
    height: 42px;
    border-radius: 0.75rem;
    background: var(--brand-soft);
    color: var(--brand);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    flex-shrink: 0;
}

.company-logo-lg {
    width: 72px;
    height: 72px;
    border-radius: 1rem;
    border: 1px solid #eceef1;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.company-logo-lg img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 6px;
}
</style>
@endpush

@section('content')
@php
$safeRoute = fn (string $name, array $params = []) => \Illuminate\Support\Facades\Route::has($name)
? route($name, $params)
: '#';

$isHot = $job->hot_until && \Carbon\Carbon::parse($job->hot_until)->isFuture();
$isUrgent = $job->urgent_until && \Carbon\Carbon::parse($job->urgent_until)->isFuture();
$isHighlight = $job->highlight_until && \Carbon\Carbon::parse($job->highlight_until)->isFuture();

if ($job->luong_thoa_thuan) {
$salaryText = 'Thỏa thuận';
} elseif ($job->luong_toi_thieu && $job->luong_toi_da) {
$salaryText = number_format($job->luong_toi_thieu / 1_000_000, 1) . ' - ' . number_format($job->luong_toi_da /
1_000_000, 1) . ' triệu';
} elseif ($job->luong_toi_thieu) {
$salaryText = 'Từ ' . number_format($job->luong_toi_thieu / 1_000_000, 1) . ' triệu';
} elseif ($job->luong_toi_da) {
$salaryText = 'Đến ' . number_format($job->luong_toi_da / 1_000_000, 1) . ' triệu';
} else {
$salaryText = 'Thỏa thuận';
}
$salaryText = str_replace(['.0 ', '.0 triệu'], [' ', ' triệu'], $salaryText);

$expText = is_null($job->kinh_nghiem_toi_thieu) || (int) $job->kinh_nghiem_toi_thieu === 0
? 'Không yêu cầu'
: $job->kinh_nghiem_toi_thieu . ' năm trở lên';

$primaryLoc = $job->locations->firstWhere('la_dia_diem_chinh', 1) ?? $job->locations->first();
$logoUrl = $job->company?->logo_full_url
?? ($job->company?->logo_url ? asset('storage/' . ltrim($job->company->logo_url, '/')) : null);
$companyUrl = $safeRoute('candidate.companies.show', ['slug' => $job->company->slug]);
@endphp

<section class="py-4 bg-surface">
    <div class="container">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="{{ route('candidate.home') }}" class="text-decoration-none">Trang
                        chủ</a></li>
                <li class="breadcrumb-item"><a href="{{ route('candidate.jobs.index') }}"
                        class="text-decoration-none">Việc làm</a></li>
                <li class="breadcrumb-item active text-truncate" style="max-width: 360px;">{{ $job->tieu_de }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            {{-- Cột trái: Nội dung chính --}}
            <div class="col-lg-8">
                {{-- Header tin tuyển dụng --}}
                <div class="detail-card p-4 mb-4">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        @if ($isHot)
                        <span class="badge-hot-pill">HOT</span>
                        @endif
                        @if ($isUrgent)
                        <span class="badge-urgent-pill">GẤP</span>
                        @endif
                        @if ($isExpired)
                        <span class="badge bg-secondary rounded-pill">HẾT HẠN NỘP HỒ SƠ</span>
                        @endif
                    </div>

                    <h1 class="h3 fw-bold mb-2 {{ $isHighlight ? 'job-title-highlight' : '' }}">
                        {{ $job->tieu_de }}
                    </h1>
                    <div class="small text-muted mb-4">
                        <i class="bx bx-time-five me-1"></i>Hạn nộp hồ sơ:
                        <strong
                            class="text-dark">{{ \Carbon\Carbon::parse($job->han_nop_ho_so)->format('d/m/Y') }}</strong>
                        · <i class="bx bx-show ms-2 me-1"></i>{{ number_format($job->luot_xem) }} lượt xem
                        · <i class="bx bx-user-check ms-2 me-1"></i>{{ number_format($job->luot_ung_tuyen) }} lượt ứng
                        tuyển
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="info-pill-icon"><i class="bx bx-dollar-circle"></i></span>
                                <div>
                                    <div class="small text-muted">Mức lương</div>
                                    <div class="fw-bold text-brand">{{ $salaryText }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="info-pill-icon"><i class="bx bx-map"></i></span>
                                <div>
                                    <div class="small text-muted">Địa điểm</div>
                                    <div class="fw-semibold text-dark">
                                        {{ $primaryLoc?->province?->ten_tinh ?? 'Toàn quốc' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center gap-3">
                                <span class="info-pill-icon"><i class="bx bx-briefcase"></i></span>
                                <div>
                                    <div class="small text-muted">Kinh nghiệm</div>
                                    <div class="fw-semibold text-dark">{{ $expText }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Cụm nút hành động --}}
                    <div class="d-flex flex-wrap gap-2">
                        @if ($application)
                        <button type="button" class="btn btn-success rounded-3 px-4 py-2" disabled>
                            <i class="bx bx-check-circle me-1"></i>Đã ứng tuyển
                            ({{ \Carbon\Carbon::parse($application->ngay_ung_tuyen)->format('d/m/Y') }})
                        </button>
                        @elseif ($isExpired)
                        <button type="button" class="btn btn-secondary rounded-3 px-4 py-2" disabled>
                            <i class="bx bx-time me-1"></i>Tin đã hết hạn nộp hồ sơ
                        </button>
                        @elseif (auth()->check() && auth()->user()->role === 'candidate')
                        @if (\Illuminate\Support\Facades\Route::has('candidate.jobs.apply'))
                        <button type="button" class="btn btn-brand rounded-3 px-4 py-2 flex-grow-1 flex-sm-grow-0"
                            data-bs-toggle="modal" data-bs-target="#applyJobModal">
                            <i class="bx bx-send me-1"></i>Ứng tuyển ngay
                        </button>
                        @else
                        <button type="button" class="btn btn-brand rounded-3 px-4 py-2 flex-grow-1 flex-sm-grow-0"
                            disabled title="Tính năng nộp hồ sơ sẽ kích hoạt ở bước Quản lý CV & Ứng tuyển">
                            <i class="bx bx-send me-1"></i>Ứng tuyển ngay
                        </button>
                        @endif
                        @else
                        <a href="{{ route('candidate.login') }}"
                            class="btn btn-brand rounded-3 px-4 py-2 flex-grow-1 flex-sm-grow-0">
                            <i class="bx bx-log-in me-1"></i>Đăng nhập để ứng tuyển
                        </a>
                        @endif

                        @if (auth()->check() && auth()->user()->role === 'candidate')
                        <form method="POST" action="{{ route('candidate.jobs.save', $job->id) }}">
                            @csrf
                            <button type="submit"
                                class="btn {{ $isSaved ? 'btn-brand' : 'btn-outline-primary' }} rounded-3 px-4 py-2">
                                <i class="bx {{ $isSaved ? 'bxs-bookmark' : 'bx-bookmark' }} me-1"></i>
                                {{ $isSaved ? 'Đã lưu tin' : 'Lưu tin' }}
                            </button>
                        </form>
                        @else
                        <a href="{{ route('candidate.login') }}" class="btn btn-outline-primary rounded-3 px-4 py-2">
                            <i class="bx bx-bookmark me-1"></i>Lưu tin
                        </a>
                        @endif
                    </div>
                </div>

                {{-- Chi tiết công việc --}}
                <div class="detail-card p-4 mb-4">
                    <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Mô tả công việc</h5>
                    <div class="job-content-prose mb-4">{!! nl2br(e($job->mo_ta_cong_viec)) !!}</div>

                    @if (!empty($job->yeu_cau_ung_vien))
                    <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Yêu cầu ứng viên</h5>
                    <div class="job-content-prose mb-4">{!! nl2br(e($job->yeu_cau_ung_vien)) !!}</div>
                    @endif

                    @if (!empty($job->quyen_loi))
                    <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Quyền lợi</h5>
                    <div class="job-content-prose mb-4">{!! nl2br(e($job->quyen_loi)) !!}</div>
                    @endif

                    @if ($job->skills->isNotEmpty())
                    <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Kỹ năng liên quan</h5>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @foreach ($job->skills as $skill)
                        <a href="{{ route('candidate.jobs.index', ['q' => $skill->ten_ky_nang]) }}"
                            class="badge bg-brand-soft text-brand text-decoration-none px-3 py-2 rounded-pill fw-medium">
                            {{ $skill->ten_ky_nang }}
                        </a>
                        @endforeach
                    </div>
                    @endif

                    @if ($job->locations->isNotEmpty())
                    <h5 class="fw-bold mb-3 border-start border-4 border-primary ps-3">Địa điểm làm việc</h5>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                        @foreach ($job->locations as $loc)
                        <li>
                            <i class="bx bx-map-pin text-brand me-1"></i>
                            <strong>{{ $loc->province?->ten_tinh }}</strong>
                            @if ($loc->district) - {{ $loc->district->ten_quan_huyen }} @endif
                            @if ($loc->dia_chi_chi_tiet) : {{ $loc->dia_chi_chi_tiet }} @endif
                            @if ($loc->la_dia_diem_chinh)
                            <span class="badge bg-surface text-muted ms-1">Trụ sở chính</span>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>

                {{-- Việc làm liên quan --}}
                @if ($relatedJobs->isNotEmpty())
                <div class="detail-card p-4">
                    <h5 class="fw-bold mb-3">Việc làm liên quan</h5>
                    <div class="row g-3">
                        @foreach ($relatedJobs as $rel)
                        @php
                        $relLoc = $rel->locations->firstWhere('la_dia_diem_chinh', 1) ?? $rel->locations->first();
                        @endphp
                        <div class="col-md-6">
                            <a href="{{ route('candidate.jobs.show', $rel->slug) }}"
                                class="d-block p-3 rounded-3 border text-decoration-none text-dark h-100">
                                <div class="fw-bold text-truncate" title="{{ $rel->tieu_de }}">{{ $rel->tieu_de }}</div>
                                <div class="small text-muted text-truncate mb-2">{{ $rel->company->ten_cong_ty }}</div>
                                <div class="d-flex gap-2 small">
                                    <span class="badge bg-brand-soft text-brand">
                                        {{ $rel->luong_thoa_thuan ? 'Thỏa thuận' : ($rel->luong_toi_da ? number_format($rel->luong_toi_da / 1_000_000) . ' triệu' : 'Thỏa thuận') }}
                                    </span>
                                    @if ($relLoc?->province)
                                    <span
                                        class="badge bg-surface text-muted fw-normal">{{ $relLoc->province->ten_tinh }}</span>
                                    @endif
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>

            {{-- Cột phải: Thông tin công ty & Thông tin chung --}}
            <div class="col-lg-4">
                {{-- Card Công ty --}}
                <div class="detail-card p-4 mb-4">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <a href="{{ $companyUrl }}" class="company-logo-lg">
                            @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ $job->company->ten_cong_ty }}">
                            @else
                            <span class="fw-bold text-brand fs-3">
                                {{ mb_strtoupper(mb_substr($job->company->ten_cong_ty, 0, 1)) }}
                            </span>
                            @endif
                        </a>
                        <div class="overflow-hidden" style="min-width: 0;">
                            <a href="{{ $companyUrl }}" class="fw-bold text-dark text-decoration-none d-block">
                                {{ $job->company->ten_cong_ty }}
                            </a>
                            <div class="small text-muted mt-1">
                                {{ number_format($job->company->so_nguoi_theo_doi) }} người theo dõi
                            </div>
                        </div>
                    </div>

                    <ul class="list-unstyled small d-flex flex-column gap-2 text-muted mb-3">
                        @if ($job->company->quy_mo)
                        <li><i class="bx bx-group text-brand me-2"></i>Quy mô: <strong
                                class="text-dark">{{ $companySizes[$job->company->quy_mo] ?? $job->company->quy_mo }}</strong>
                        </li>
                        @endif
                        @if ($job->company->industry)
                        <li><i class="bx bx-category text-brand me-2"></i>Lĩnh vực: <strong
                                class="text-dark">{{ $job->company->industry->ten_nganh }}</strong></li>
                        @endif
                        @if ($job->company->dia_chi_chi_tiet || $job->company->province)
                        <li>
                            <i class="bx bx-map text-brand me-2"></i>Địa chỉ:
                            <strong
                                class="text-dark">{{ $job->company->dia_chi_chi_tiet ?: $job->company->province?->ten_tinh }}</strong>
                        </li>
                        @endif
                    </ul>

                    <a href="{{ $companyUrl }}" class="btn btn-pill-outline w-100 btn-sm py-2">
                        Xem trang công ty <i class="bx bx-right-arrow-alt ms-1"></i>
                    </a>
                </div>

                {{-- Card Thông tin chung --}}
                <div class="detail-card p-4">
                    <h6 class="fw-bold mb-3">Thông tin chung</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-3 mb-0">
                        <li class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Cấp bậc</span>
                            <strong class="text-dark">{{ $levels[$job->cap_bac] ?? $job->cap_bac }}</strong>
                        </li>
                        <li class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Hình thức làm việc</span>
                            <strong
                                class="text-dark">{{ $workTypes[$job->loai_hinh_lam_viec] ?? $job->loai_hinh_lam_viec }}</strong>
                        </li>
                        <li class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Số lượng tuyển</span>
                            <strong class="text-dark">{{ $job->so_luong_tuyen }} người</strong>
                        </li>
                        <li class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Kinh nghiệm</span>
                            <strong class="text-dark">{{ $expText }}</strong>
                        </li>
                        @if ($job->industries->isNotEmpty())
                        <li>
                            <div class="text-muted mb-1">Ngành nghề</div>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach ($job->industries as $ind)
                                <a href="{{ route('candidate.jobs.index', ['industry_id' => $ind->id]) }}"
                                    class="badge bg-surface text-dark text-decoration-none fw-normal">
                                    {{ $ind->ten_nganh }}
                                </a>
                                @endforeach
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection