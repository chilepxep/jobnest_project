@extends('layouts.candidate')

@section('title', 'Việc làm đã lưu')

@push('styles')
<style>
.saved-company-logo {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.saved-company-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 4px;
}

.saved-company-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    color: #64748b;
    background: #f1f5f9;
}

.saved-job-card {
    transition: opacity 0.25s ease, transform 0.25s ease, box-shadow 0.2s ease;
}

.saved-job-card:hover {
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
}

.saved-job-card.is-removing {
    opacity: 0;
    transform: translateX(16px);
}
</style>
@endpush

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">
                    Việc làm đã lưu
                    <span class="badge bg-brand-soft text-brand rounded-pill fs-6 ms-1"
                        id="savedJobsTotalBadge">{{ $totalSaved }}</span>
                </h1>
                <p class="small text-muted mb-0">Xem lại các công việc bạn quan tâm và ứng tuyển trước khi hết hạn.</p>
            </div>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-3">
                <i class="bx bx-search me-1"></i>Khám phá thêm việc làm
            </a>
        </div>

        {{-- Thanh lọc & sắp xếp --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('candidate.saved-jobs.index', ['filter' => 'all', 'sort' => $sort]) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $filter === 'all' ? 'btn-brand' : 'btn-white border text-muted' }}">
                    Tất cả
                </a>
                <a href="{{ route('candidate.saved-jobs.index', ['filter' => 'active', 'sort' => $sort]) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $filter === 'active' ? 'btn-brand' : 'btn-white border text-muted' }}">
                    Còn hạn nộp
                </a>
                <a href="{{ route('candidate.saved-jobs.index', ['filter' => 'expired', 'sort' => $sort]) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $filter === 'expired' ? 'btn-brand' : 'btn-white border text-muted' }}">
                    Đã hết hạn
                </a>
            </div>

            <form method="GET" action="{{ route('candidate.saved-jobs.index') }}"
                class="d-flex align-items-center gap-2">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <label for="sortSaved" class="small text-muted mb-0 text-nowrap">Sắp xếp:</label>
                <select id="sortSaved" name="sort" class="form-select form-select-sm rounded-pill"
                    onchange="this.form.submit()">
                    <option value="newest" @selected($sort==='newest' )>Mới lưu nhất</option>
                    <option value="deadline" @selected($sort==='deadline' )>Sắp hết hạn</option>
                </select>
            </form>
        </div>

        <div id="savedJobsList">
            @forelse ($savedJobs as $job)
            @php
            $company = $job->company;
            $isExpired = ($job->han_nop_ho_so && \Carbon\Carbon::parse($job->han_nop_ho_so)->endOfDay()->isPast())
            || (isset($job->trang_thai) && $job->trang_thai !== 'dang_tuyen');
            $isApplied = in_array($job->id, $appliedJobIds, true);

            $rawLogo = $company?->logo_url ?? $company?->logo ?? null;
            $logoSrc = $rawLogo
            ? (\Illuminate\Support\Str::startsWith($rawLogo, ['http://', 'https://', '/']) ? $rawLogo : asset('storage/'
            . ltrim($rawLogo, '/')))
            : null;
            $companyInitials = $company?->ten_cong_ty
            ? mb_strtoupper(mb_substr(trim($company->ten_cong_ty), 0, 2))
            : 'CT';

            $provinces = $job->locations
            ->map(fn ($loc) => $loc->province?->ten_tinh)
            ->filter()
            ->unique()
            ->values();

            // Format mức lương cơ bản
            if ($job->luong_min && $job->luong_max) {
            $salaryText = number_format($job->luong_min / 1000000, 0) . ' - ' . number_format($job->luong_max / 1000000,
            0) . ' triệu';
            } elseif ($job->luong_min) {
            $salaryText = 'Từ ' . number_format($job->luong_min / 1000000, 0) . ' triệu';
            } elseif ($job->luong_max) {
            $salaryText = 'Tới ' . number_format($job->luong_max / 1000000, 0) . ' triệu';
            } else {
            $salaryText = 'Thỏa thuận';
            }

            $savedAt = $job->pivot?->created_at ? \Carbon\Carbon::parse($job->pivot->created_at) : null;
            @endphp

            <div class="bg-white border rounded-4 p-3 p-md-4 mb-3 saved-job-card" data-saved-job-card="{{ $job->id }}">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div class="d-flex align-items-start gap-3 flex-grow-1" style="min-width: 0;">
                        <div class="saved-company-logo">
                            @if ($logoSrc)
                            <img src="{{ $logoSrc }}" alt="{{ $company?->ten_cong_ty }}"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                            <div class="saved-company-fallback" style="display: none;">{{ $companyInitials }}</div>
                            @else
                            <div class="saved-company-fallback">{{ $companyInitials }}</div>
                            @endif
                        </div>

                        <div class="flex-grow-1" style="min-width: 0;">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                @if ($isApplied)
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success">
                                    <i class="bx bx-check-circle me-1"></i>Đã ứng tuyển
                                </span>
                                @endif
                                @if ($isExpired)
                                <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary">Hết hạn nhận
                                    hồ sơ</span>
                                @elseif ($job->han_nop_ho_so)
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info">
                                    Hạn nộp: {{ \Carbon\Carbon::parse($job->han_nop_ho_so)->format('d/m/Y') }}
                                </span>
                                @endif
                                @if ($savedAt)
                                <span class="small text-muted">
                                    <i class="bx bx-bookmark me-1"></i>Lưu ngày {{ $savedAt->format('d/m/Y') }}
                                </span>
                                @endif
                            </div>

                            <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                                class="fw-bold fs-6 text-dark text-decoration-none d-block text-truncate">
                                {{ $job->tieu_de }}
                            </a>

                            @if ($company)
                            <div class="small text-muted text-uppercase mt-1">{{ $company->ten_cong_ty }}</div>
                            @endif

                            <div class="d-flex flex-wrap gap-3 small text-muted mt-2">
                                <span class="text-brand fw-semibold">
                                    <i class="bx bx-money me-1"></i>{{ $salaryText }}
                                </span>
                                @if ($provinces->isNotEmpty())
                                <span>
                                    <i
                                        class="bx bx-map me-1"></i>{{ $provinces->take(2)->implode(', ') }}{{ $provinces->count() > 2 ? ' +' . ($provinces->count() - 2) : '' }}
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                            class="btn btn-sm {{ $isExpired || $isApplied ? 'btn-pill-outline' : 'btn-brand rounded-pill' }} px-3">
                            {{ $isApplied ? 'Xem chi tiết' : ($isExpired ? 'Xem tin' : 'Ứng tuyển ngay') }}
                        </a>

                        <form method="POST" action="{{ route('candidate.jobs.save', $job->id) }}"
                            data-remove-card="true">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                title="Bỏ lưu việc làm">
                                <i class="bx bx-trash me-1"></i>Bỏ lưu
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="bg-white border rounded-4 p-5 text-center" id="savedJobsEmptyState">
                <i class="bx bx-heart fs-1 text-brand d-block mb-2"></i>
                <h6 class="fw-bold mb-1">Chưa có việc làm đã lưu</h6>
                <p class="small text-muted mb-3">Bấm vào biểu tượng trái tim hoặc nút Lưu tin để lưu lại những vị trí
                    bạn quan tâm.</p>
                <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-4">
                    Tìm việc làm ngay
                </a>
            </div>
            @endforelse
        </div>

        @if ($savedJobs->hasPages())
        <div class="mt-4">{{ $savedJobs->links() }}</div>
        @endif
    </div>
</section>
@endsection