@extends('layouts.candidate')

@section('title', $company->ten_cong_ty)

@push('styles')
<style>
.company-hero-cover {
    height: 210px;
    background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
    position: relative;
    overflow: hidden;
}

.company-hero-logo {
    width: 108px;
    height: 108px;
    border-radius: 16px;
    border: 3px solid #ffffff;
    background: #ffffff;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    overflow: hidden;
    padding: 8px;
    flex-shrink: 0;
}

.company-hero-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.star-rating-input {
    display: inline-flex;
    flex-direction: row-reverse;
    gap: 4px;
}

.star-rating-input input {
    display: none;
}

.star-rating-input label {
    font-size: 1.75rem;
    color: #cbd5e1;
    cursor: pointer;
    transition: color 0.15s ease;
}

.star-rating-input input:checked~label,
.star-rating-input label:hover,
.star-rating-input label:hover~label {
    color: #f59e0b;
}

.company-description p:last-child {
    margin-bottom: 0;
}

.company-description ul,
.company-description ol {
    padding-left: 1.25rem;
    margin-bottom: 0.75rem;
}

.btn-report-subtle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    background: #ffffff;
    color: #64748b;
    border: 1px solid #e2e8f0;
    font-size: 0.875rem;
    font-weight: 500;
    transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.15s ease;
}

.btn-report-subtle:hover,
.btn-report-subtle:focus-visible {
    background: #fef2f2;
    color: #dc2626;
    border-color: #fecaca;
}

.btn-report-subtle:active {
    transform: scale(0.98);
}
</style>
@endpush

@section('content')
@php
$avgRating = $company->approved_reviews_avg_diem_danh_gia
? number_format((float) $company->approved_reviews_avg_diem_danh_gia, 1)
: null;
$scaleLabel = \App\Models\Company::SCALES[$company->quy_mo] ?? null;
$fullAddress = collect([
$company->dia_chi_chi_tiet,
$company->district?->ten_quan_huyen,
$company->province?->ten_tinh,
])->filter()->implode(', ');
@endphp

<section class="py-4 bg-surface">
    <div class="container">
        {{-- HEADER CÔNG TY (ẢNH BÌA + LOGO + NÚT THEO DÕI) --}}
        <div class="bg-white border rounded-4 overflow-hidden mb-4">
            <div class="company-hero-cover">
                @if ($company->cover_full_url)
                <img src="{{ $company->cover_full_url }}" alt="{{ $company->ten_cong_ty }}"
                    class="w-100 h-100 object-fit-cover">
                @endif
            </div>

            <div class="p-3 p-md-4 pt-0">
                <div class="d-flex flex-wrap justify-content-between align-items-end gap-3"
                    style="margin-top: -46px; position: relative; z-index: 2;">
                    <div class="d-flex flex-wrap align-items-end gap-3">
                        <div class="company-hero-logo">
                            <img src="{{ $company->logo_full_url }}" alt="{{ $company->ten_cong_ty }}">
                        </div>
                        <div class="pb-1">
                            <h1 class="h4 fw-bold text-dark mb-1">{{ $company->ten_cong_ty }}</h1>
                            <div class="d-flex flex-wrap gap-3 small text-muted">
                                @if ($company->industry)
                                <span><i class="bx bx-category me-1"></i>{{ $company->industry->ten_nganh }}</span>
                                @endif
                                @if ($scaleLabel)
                                <span><i class="bx bx-group me-1"></i>{{ $scaleLabel }}</span>
                                @endif
                                <span>
                                    <i class="bx bx-user-check me-1"></i>
                                    <strong
                                        data-company-followers="{{ $company->id }}">{{ number_format($company->so_nguoi_theo_doi) }}</strong>
                                    người theo dõi
                                </span>
                                @if ($avgRating)
                                <span class="text-warning fw-semibold">
                                    <i class="bx bxs-star me-1"></i>{{ $avgRating }}/5
                                    ({{ $company->approved_reviews_count }} đánh giá)
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 pb-1 flex-wrap">
                        {{-- Nút theo dõi công ty --}}
                        @if (auth()->check() && auth()->user()->role === 'candidate')
                        <form method="POST" action="{{ route('candidate.companies.follow', $company->id) }}">
                            @csrf
                            <button type="submit"
                                class="btn rounded-pill px-4 py-2 fw-semibold btn-follow-company {{ $isFollowing ? 'btn-brand is-following' : 'btn-outline-primary' }}">
                                <i class="bx {{ $isFollowing ? 'bx-check' : 'bx-plus' }} me-1"></i>
                                <span class="follow-text">
                                    {{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi công ty' }}
                                </span>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('candidate.login') }}"
                            class="btn btn-outline-primary rounded-pill px-4 py-2 fw-semibold">
                            <i class="bx bx-plus me-1"></i>Theo dõi công ty
                        </a>
                        @endif

                        {{-- Nút báo cáo công ty --}}
                        @auth
                        <button type="button" class="btn btn-report-subtle rounded-pill px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#reportModal-company-{{ $company->id }}"
                            title="Báo cáo công ty vi phạm">
                            <i class="bx bx-flag fs-6"></i>
                            <span>Báo cáo</span>
                        </button>
                        @endauth
                    </div>

                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- CỘT TRÁI: GIỚI THIỆU + VIỆC LÀM ĐANG TUYỂN + ĐÁNH GIÁ --}}
            <div class="col-lg-8">
                {{-- 1. Giới thiệu công ty --}}
                <div class="bg-white border rounded-4 p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3">Giới thiệu công ty</h2>
                    @if (filled(trim(strip_tags((string) $company->mo_ta))))
                    <div class="text-secondary company-description" style="line-height: 1.7;">
                        {!! strip_tags($company->mo_ta, '<p><br><strong><b><em><i><u>
                                                <ul>
                                                    <ol>
                                                        <li>
                                                            <h2>
                                                                <h3>
                                                                    <h4>
                                                                        <blockquote><a>') !!}
                    </div>
                    @else
                    <p class="small text-muted mb-0">Công ty chưa cập nhật nội dung giới thiệu.</p>
                    @endif
                </div>

                {{-- 2. Việc làm đang tuyển --}}
                <div class="bg-white border rounded-4 p-4 mb-4" id="company-jobs">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0">
                            Tuyển dụng <span
                                class="badge bg-brand-soft text-brand rounded-pill ms-1">{{ $activeJobs->total() }}</span>
                        </h2>
                    </div>

                    @forelse ($activeJobs as $job)
                    @php
                    $isSaved = in_array($job->id, $savedJobIds, true);
                    $provinces = $job->locations->map(fn ($l) => $l->province?->ten_tinh)->filter()->unique();
                    if ($job->luong_min && $job->luong_max) {
                    $salary = number_format($job->luong_min / 1000000, 0) . ' - ' . number_format($job->luong_max /
                    1000000, 0) . ' triệu';
                    } elseif ($job->luong_min) {
                    $salary = 'Từ ' . number_format($job->luong_min / 1000000, 0) . ' triệu';
                    } elseif ($job->luong_max) {
                    $salary = 'Tới ' . number_format($job->luong_max / 1000000, 0) . ' triệu';
                    } else {
                    $salary = 'Thỏa thuận';
                    }
                    @endphp
                    <div
                        class="border rounded-3 p-3 mb-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="flex-grow-1" style="min-width: 0;">
                            <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                                class="fw-bold text-dark text-decoration-none d-block text-truncate">
                                {{ $job->tieu_de }}
                            </a>
                            <div class="small text-muted d-flex flex-wrap gap-3 mt-1">
                                <span class="text-brand fw-semibold"><i
                                        class="bx bx-money me-1"></i>{{ $salary }}</span>
                                @if ($provinces->isNotEmpty())
                                <span><i class="bx bx-map me-1"></i>{{ $provinces->take(2)->implode(', ') }}</span>
                                @endif
                                @if ($job->han_nop_ho_so)
                                <span><i class="bx bx-time-five me-1"></i>Hạn:
                                    {{ \Carbon\Carbon::parse($job->han_nop_ho_so)->format('d/m/Y') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-shrink-0">
                            <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                                class="btn btn-sm btn-brand rounded-pill px-3">
                                Ứng tuyển
                            </a>
                            @if (auth()->check() && auth()->user()->role === 'candidate')
                            <form method="POST" action="{{ route('candidate.jobs.save', $job->id) }}">
                                @csrf
                                <button type="submit" class="btn-save-circle {{ $isSaved ? 'is-saved' : '' }}"
                                    title="{{ $isSaved ? 'Bỏ lưu' : 'Lưu việc làm' }}">
                                    <i class="bx {{ $isSaved ? 'bxs-heart' : 'bx-heart' }} fs-6"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="small text-muted mb-0">Hiện tại công ty chưa có tin tuyển dụng nào đang mở.</p>
                    @endforelse

                    @if ($activeJobs->hasPages())
                    <div class="mt-3">{{ $activeJobs->links() }}</div>
                    @endif
                </div>

                {{-- 3. Đánh giá công ty --}}
                <div class="bg-white border rounded-4 p-4" id="company-reviews">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h2 class="h5 fw-bold mb-0">
                            Đánh giá về công ty ({{ $company->approved_reviews_count }})
                        </h2>
                        @if ($avgRating)
                        <span class="badge bg-warning bg-opacity-10 text-warning fs-6 rounded-pill px-3 py-2">
                            <i class="bx bxs-star me-1"></i>{{ $avgRating }} / 5.0
                        </span>
                        @endif
                    </div>

                    {{-- Form viết đánh giá / Trạng thái đánh giá của chính ứng viên --}}
                    @if (auth()->check() && auth()->user()->role === 'candidate')
                    @if ($myReview)
                    @php
                    $stMeta = \App\Models\CompanyReview::STATUSES[$myReview->trang_thai] ?? ['label' =>
                    $myReview->trang_thai, 'badge' => 'bg-secondary bg-opacity-10 text-secondary'];
                    @endphp
                    <div class="bg-surface border rounded-3 p-3 mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                            <div class="d-flex align-items-center gap-2">
                                <span class="small fw-bold">Đánh giá của bạn</span>
                                <span class="badge rounded-pill {{ $stMeta['badge'] }}">{{ $stMeta['label'] }}</span>
                            </div>

                            <form method="POST"
                                action="{{ route('candidate.companies.reviews.destroy', [$company->id, $myReview->id]) }}"
                                onsubmit="return confirm('Bạn có chắc muốn thu hồi đánh giá này không? Sau khi thu hồi, bạn có thể gửi lại đánh giá mới.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill py-0 px-2"
                                    style="font-size: 12px;">
                                    <i class="bx bx-undo me-1"></i>Thu hồi đánh giá
                                </button>
                            </form>
                        </div>

                        <div class="text-warning small mb-1">
                            @for ($s = 1; $s <= 5; $s++) <i
                                class="bx {{ $s <= $myReview->diem_danh_gia ? 'bxs-star' : 'bx-star' }}"></i>
                                @endfor
                        </div>
                        @if ($myReview->tieu_de)
                        <div class="fw-semibold small">{{ $myReview->tieu_de }}</div>
                        @endif
                        <div class="small text-muted mt-1" style="white-space: pre-line;">{{ $myReview->noi_dung }}
                        </div>
                    </div>
                    @else
                    <form method="POST" action="{{ route('candidate.companies.reviews.store', $company->id) }}"
                        class="bg-surface border rounded-3 p-3 mb-4">
                        @csrf
                        <div class="fw-semibold small mb-2">Chia sẻ trải nghiệm của bạn về {{ $company->ten_cong_ty }}
                        </div>

                        <div class="mb-2">
                            <div class="star-rating-input">
                                @for ($i = 5; $i >= 1; $i--)
                                <input type="radio" id="star-{{ $i }}" name="diem_danh_gia" value="{{ $i }}"
                                    @checked(old('diem_danh_gia', 5)==$i)>
                                <label for="star-{{ $i }}" title="{{ $i }} sao"><i class="bx bxs-star"></i></label>
                                @endfor
                            </div>
                            @error('diem_danh_gia')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-2">
                            <input type="text" name="tieu_de" value="{{ old('tieu_de') }}" maxlength="255"
                                class="form-control form-control-sm rounded-3"
                                placeholder="Tiêu đề ngắn gọn (không bắt buộc)">
                        </div>

                        <div class="mb-2">
                            <textarea name="noi_dung" rows="3" maxlength="2000" required
                                class="form-control form-control-sm rounded-3 @error('noi_dung') is-invalid @enderror"
                                placeholder="Môi trường làm việc, chế độ phúc lợi, quy trình phỏng vấn...">{{ old('noi_dung') }}</textarea>
                            @error('noi_dung')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-brand btn-sm rounded-pill px-4">
                            <i class="bx bx-send me-1"></i>Gửi đánh giá
                        </button>
                    </form>
                    @endif
                    @else
                    <div class="bg-surface border rounded-3 p-3 mb-4 d-flex justify-content-between align-items-center">
                        <span class="small text-muted">Đăng nhập tài khoản ứng viên để viết đánh giá cho công ty
                            này.</span>
                        <a href="{{ route('candidate.login') }}"
                            class="btn btn-sm btn-outline-primary rounded-pill px-3">Đăng nhập</a>
                    </div>
                    @endif

                    {{-- Danh sách đánh giá đã duyệt --}}
                    @forelse ($reviews as $review)
                    <div class="border-bottom pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div class="fw-semibold small">{{ $review->candidate?->ho_ten ?? 'Ứng viên' }}</div>
                            <span class="small text-muted">{{ $review->created_at?->format('d/m/Y') }}</span>
                        </div>
                        <div class="text-warning small mb-1">
                            @for ($s = 1; $s <= 5; $s++) <i
                                class="bx {{ $s <= $review->diem_danh_gia ? 'bxs-star' : 'bx-star' }}"></i>
                                @endfor
                        </div>
                        @if ($review->tieu_de)
                        <div class="fw-semibold small mb-1">{{ $review->tieu_de }}</div>
                        @endif
                        <div class="small text-secondary" style="white-space: pre-line;">{{ $review->noi_dung }}</div>
                    </div>
                    @empty
                    <p class="small text-muted mb-0">Chưa có đánh giá nào được hiển thị cho công ty này.</p>
                    @endforelse

                    @if ($reviews->hasPages())
                    <div class="mt-3">{{ $reviews->links() }}</div>
                    @endif
                </div>
            </div>

            {{-- CỘT PHẢI: THÔNG TIN LIÊN HỆ --}}
            <div class="col-lg-4">
                <div class="bg-white border rounded-4 p-4">
                    <h3 class="h6 fw-bold mb-3">Thông tin liên hệ</h3>
                    <ul class="list-unstyled small d-flex flex-column gap-3 mb-0">
                        @if ($fullAddress)
                        <li class="d-flex gap-2">
                            <i class="bx bx-map text-brand fs-5 flex-shrink-0"></i>
                            <div>
                                <div class="text-muted">Địa chỉ</div>
                                <div class="text-dark fw-medium">{{ $fullAddress }}</div>
                            </div>
                        </li>
                        @endif
                        @if ($company->website)
                        <li class="d-flex gap-2">
                            <i class="bx bx-globe text-brand fs-5 flex-shrink-0"></i>
                            <div class="overflow-hidden">
                                <div class="text-muted">Website</div>
                                <a href="{{ \Illuminate\Support\Str::startsWith($company->website, ['http://', 'https://']) ? $company->website : 'https://' . $company->website }}"
                                    target="_blank" rel="noopener"
                                    class="text-brand text-decoration-none text-truncate d-block">
                                    {{ $company->website }}
                                </a>
                            </div>
                        </li>
                        @endif
                        @if ($company->email_lien_he)
                        <li class="d-flex gap-2">
                            <i class="bx bx-envelope text-brand fs-5 flex-shrink-0"></i>
                            <div>
                                <div class="text-muted">Email</div>
                                <div class="text-dark fw-medium">{{ $company->email_lien_he }}</div>
                            </div>
                        </li>
                        @endif
                        @if ($company->hotline)
                        <li class="d-flex gap-2">
                            <i class="bx bx-phone text-brand fs-5 flex-shrink-0"></i>
                            <div>
                                <div class="text-muted">Hotline</div>
                                <div class="text-dark fw-medium">{{ $company->hotline }}</div>
                            </div>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

@auth
@include('candidate.reports._modal', [
'targetType' => 'company',
'targetId' => $company->id,
'targetTitle' => $company->ten_cong_ty,
])
@endauth
@endsection