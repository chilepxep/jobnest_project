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
    font-weight: 700;
    font-size: 1.1rem;
    color: #64748b;
    background: #f1f5f9;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endpush

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Việc làm đã lưu</h1>
                <p class="small text-muted mb-0">
                    Bạn đang lưu <strong>{{ $savedJobs->total() }}</strong> tin tuyển dụng.
                </p>
            </div>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-3">
                <i class="bx bx-search me-1"></i>Khám phá thêm việc làm
            </a>
        </div>

        @forelse ($savedJobs as $job)
        @php
        $company = $job->company;
        $rawLogo = $company?->logo_url ?? $company?->logo ?? null;
        $logoSrc = null;
        if ($rawLogo) {
        $logoSrc = \Illuminate\Support\Str::startsWith($rawLogo, ['http://', 'https://', '/'])
        ? $rawLogo
        : asset('storage/' . ltrim($rawLogo, '/'));
        }
        $companyInitials = $company?->ten_cong_ty
        ? mb_strtoupper(mb_substr(trim($company->ten_cong_ty), 0, 2))
        : 'CT';

        $isExpired = ($job->han_nop_ho_so && \Carbon\Carbon::parse($job->han_nop_ho_so)->endOfDay()->isPast())
        || (isset($job->trang_thai) && $job->trang_thai !== 'dang_tuyen');

        $isApplied = in_array($job->id, $appliedJobIds, true);

        $provinces = ($job->locations ?? collect())
        ->map(fn ($loc) => $loc->province?->ten_tinh)
        ->filter()
        ->unique()
        ->implode(', ');
        @endphp

        <div class="bg-white border rounded-4 p-3 p-md-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div class="d-flex align-items-start gap-3 flex-grow-1" style="min-width: 0;">
                    <div class="saved-company-logo">
                        @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="{{ $company?->ten_cong_ty ?? 'Logo công ty' }}"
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
                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary">
                                Hết hạn nộp hồ sơ
                            </span>
                            @else
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary">
                                Đang tuyển
                            </span>
                            @endif

                            <span class="small text-muted">
                                <i class="bx bx-bookmark me-1"></i>Đã lưu
                                {{ $job->pivot?->created_at?->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                            class="fw-bold fs-6 text-dark text-decoration-none d-block text-truncate">
                            {{ $job->tieu_de }}
                        </a>

                        @if ($company)
                        <div class="small text-muted text-uppercase mt-1">{{ $company->ten_cong_ty }}</div>
                        @endif

                        <div class="d-flex flex-wrap gap-3 small text-muted mt-2">
                            @if ($provinces)
                            <span><i class="bx bx-map me-1"></i>{{ $provinces }}</span>
                            @endif
                            @if ($job->han_nop_ho_so)
                            <span>
                                <i class="bx bx-calendar me-1"></i>Hạn nộp:
                                {{ \Carbon\Carbon::parse($job->han_nop_ho_so)->format('d/m/Y') }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                    <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                        class="btn btn-sm {{ $isExpired || $isApplied ? 'btn-pill-outline' : 'btn-brand' }} rounded-pill px-3">
                        {{ $isExpired || $isApplied ? 'Xem chi tiết' : 'Ứng tuyển ngay' }}
                    </a>

                    <form method="POST" action="{{ route('candidate.saved-jobs.destroy', $job->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                            title="Bỏ lưu tin này">
                            <i class="bx bx-trash me-1"></i>Bỏ lưu
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bx bx-bookmark-heart fs-1 text-brand d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Chưa có việc làm nào được lưu</h6>
            <p class="small text-muted mb-3">Hãy bấm biểu tượng lưu trên các tin tuyển dụng bạn quan tâm để tiện so sánh
                và ứng tuyển sau.</p>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-4">
                Tìm việc làm ngay
            </a>
        </div>
        @endforelse

        @if ($savedJobs->hasPages())
        <div class="mt-4">{{ $savedJobs->links() }}</div>
        @endif
    </div>
</section>
@endsection