@extends('layouts.candidate')

@section('title', 'Việc làm đã ứng tuyển')

@push('styles')
<style>
.company-logo-box {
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

.company-logo-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 4px;
}

.company-logo-fallback {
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

.app-timeline {
    position: relative;
    padding-left: 22px;
}

.app-timeline::before {
    content: '';
    position: absolute;
    left: 6px;
    top: 6px;
    bottom: 6px;
    width: 2px;
    background: #e2e8f0;
}

.app-timeline-item {
    position: relative;
    padding-bottom: 14px;
}

.app-timeline-item:last-child {
    padding-bottom: 0;
}

.app-timeline-dot {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #94a3b8;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 2px #e2e8f0;
}

.app-timeline-item.is-latest .app-timeline-dot {
    background: var(--bs-primary, #0d6efd);
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
}
</style>
@endpush

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Việc làm đã ứng tuyển</h1>
                <p class="small text-muted mb-0">Theo dõi trạng thái xử lý hồ sơ và phản hồi từ các nhà tuyển dụng.</p>
            </div>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-3">
                <i class="bx bx-search me-1"></i>Tìm thêm việc làm
            </a>
        </div>

        {{-- Bộ lọc nhanh theo trạng thái --}}
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('candidate.applications.index') }}"
                class="btn btn-sm rounded-pill px-3 {{ $currentStatus === '' ? 'btn-brand' : 'btn-white border text-muted' }}">
                Tất cả
            </a>
            @foreach ($statusMeta as $key => $meta)
            <a href="{{ route('candidate.applications.index', ['trang_thai' => $key]) }}"
                class="btn btn-sm rounded-pill px-3 {{ $currentStatus === $key ? 'btn-brand' : 'btn-white border text-muted' }}">
                {{ $meta['label'] }}
            </a>
            @endforeach
        </div>

        @forelse ($applications as $app)
        @php
        $job = $app->job;
        $company = $job?->company;
        $badge = $statusMeta[$app->trang_thai] ?? ['label' => $app->trang_thai, 'class' => 'bg-secondary bg-opacity-10
        text-secondary'];

        // Xử lý đường dẫn logo công ty (hỗ trợ cả cột logo_url hoặc logo)
        $rawLogo = $company?->logo_url ?? $company?->logo ?? null;
        $logoSrc = null;
        if ($rawLogo) {
        $logoSrc = \Illuminate\Support\Str::startsWith($rawLogo, ['http://', 'https://', '/'])
        ? $rawLogo
        : asset('storage/' . ltrim($rawLogo, '/'));
        }

        // Chữ viết tắt dự phòng nếu công ty chưa có logo
        $companyInitials = $company?->ten_cong_ty
        ? mb_strtoupper(mb_substr(trim($company->ten_cong_ty), 0, 2))
        : 'CT';

        $histories = $app->statusHistories ?? collect();
        $latestHistoryWithNote = $histories->first(fn ($h) => filled($h->ghi_chu));
        @endphp

        <div class="bg-white border rounded-4 p-3 p-md-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                {{-- Khối trái: Logo công ty + Thông tin tin & hồ sơ --}}
                <div class="d-flex align-items-start gap-3 flex-grow-1" style="min-width: 0;">
                    <div class="company-logo-box">
                        @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="{{ $company?->ten_cong_ty ?? 'Logo công ty' }}"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                        <div class="company-logo-fallback" style="display: none;">{{ $companyInitials }}</div>
                        @else
                        <div class="company-logo-fallback">{{ $companyInitials }}</div>
                        @endif
                    </div>

                    <div class="flex-grow-1" style="min-width: 0;">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge rounded-pill {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                            <span class="small text-muted">
                                <i class="bx bx-time-five me-1"></i>Nộp lúc
                                {{ $app->ngay_ung_tuyen?->format('d/m/Y H:i') }}
                            </span>
                        </div>

                        @if ($job)
                        <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                            class="fw-bold fs-6 text-dark text-decoration-none d-block text-truncate">
                            {{ $job->tieu_de }}
                        </a>
                        @endif

                        @if ($company)
                        <div class="small text-muted text-uppercase mt-1">{{ $company->ten_cong_ty }}</div>
                        @endif

                        @if ($app->cv)
                        <div class="small mt-2">
                            <span class="text-muted">CV đã nộp:</span>
                            <a href="{{ route('candidate.cvs.preview', $app->cv->id) }}" target="_blank"
                                class="fw-semibold text-brand text-decoration-none">
                                <i class="bx bx-file me-1"></i>{{ $app->cv->ten_cv }}
                            </a>
                        </div>
                        @endif

                        {{-- Hiển thị nhanh ghi chú mới nhất từ nhà tuyển dụng (nếu có) --}}
                        @if ($latestHistoryWithNote)
                        <div
                            class="small bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 p-2 px-3 mt-2">
                            <div class="fw-semibold text-primary mb-1">
                                <i class="bx bx-message-square-detail me-1"></i>Phản hồi mới nhất từ nhà tuyển dụng
                                <span
                                    class="fw-normal text-muted ms-1">({{ $latestHistoryWithNote->created_at?->format('d/m/Y H:i') }})</span>
                            </div>
                            <div class="text-dark" style="white-space: pre-line;">{{ $latestHistoryWithNote->ghi_chu }}
                            </div>
                        </div>
                        @endif

                        @if ($app->thu_gioi_thieu)
                        <div class="small text-muted bg-surface rounded-3 p-2 mt-2" style="white-space: pre-line;">
                            {{ $app->thu_gioi_thieu }}</div>
                        @endif
                    </div>
                </div>

                {{-- Khối phải: Nút thao tác --}}
                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3"
                        data-bs-toggle="collapse" data-bs-target="#history-{{ $app->id }}" aria-expanded="false"
                        aria-controls="history-{{ $app->id }}">
                        <i class="bx bx-history me-1"></i>Lịch sử cập nhật
                        @if ($histories->isNotEmpty())
                        <span
                            class="badge bg-secondary bg-opacity-25 text-dark rounded-pill ms-1">{{ $histories->count() }}</span>
                        @endif
                    </button>

                    @if ($job)
                    <a href="{{ route('candidate.jobs.show', $job->slug) }}" class="btn btn-sm btn-pill-outline px-3">
                        Xem tin
                    </a>
                    @endif
                </div>
            </div>

            {{-- Khu vực xổ xuống: Timeline các trạng thái & ghi chú nhà tuyển dụng đã cập nhật --}}
            <div class="collapse mt-3 pt-3 border-top" id="history-{{ $app->id }}">
                <div class="small fw-bold text-dark mb-3">
                    <i class="bx bx-git-commit me-1 text-primary"></i>Tiến trình xử lý hồ sơ
                </div>

                <div class="app-timeline">
                    @foreach ($histories as $history)
                    @php
                    $newMeta = $statusMeta[$history->trang_thai_moi] ?? ['label' => $history->trang_thai_moi, 'class' =>
                    'bg-secondary bg-opacity-10 text-secondary'];
                    $oldMeta = $history->trang_thai_cu ? ($statusMeta[$history->trang_thai_cu] ?? ['label' =>
                    $history->trang_thai_cu, 'class' => 'bg-light text-muted']) : null;
                    @endphp
                    <div class="app-timeline-item {{ $loop->first ? 'is-latest' : '' }}">
                        <span class="app-timeline-dot"></span>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            @if ($oldMeta)
                            <span
                                class="badge rounded-pill bg-light text-muted border fw-normal">{{ $oldMeta['label'] }}</span>
                            <i class="bx bx-right-arrow-alt text-muted"></i>
                            @endif
                            <span class="badge rounded-pill {{ $newMeta['class'] }}">{{ $newMeta['label'] }}</span>
                            <span class="small text-muted">{{ $history->created_at?->format('d/m/Y H:i') }}</span>
                        </div>

                        @if (filled($history->ghi_chu))
                        <div class="small text-dark bg-surface rounded-3 p-2 px-3 mt-1" style="white-space: pre-line;">
                            <i class="bx bx-note text-muted me-1"></i>{{ $history->ghi_chu }}
                        </div>
                        @endif
                    </div>
                    @endforeach

                    {{-- Mốc khởi tạo khi ứng viên nộp hồ sơ --}}
                    <div class="app-timeline-item {{ $histories->isEmpty() ? 'is-latest' : '' }}">
                        <span class="app-timeline-dot"></span>
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary">Đã nộp hồ
                                sơ</span>
                            <span class="small text-muted">{{ $app->ngay_ung_tuyen?->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bx bx-briefcase-alt fs-1 text-brand d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Bạn chưa ứng tuyển công việc nào</h6>
            <p class="small text-muted mb-3">Hãy khám phá các cơ hội việc làm phù hợp và gửi CV ngay hôm nay.</p>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-brand btn-sm rounded-pill px-4">
                Khám phá việc làm
            </a>
        </div>
        @endforelse

        @if ($applications->hasPages())
        <div class="mt-4">{{ $applications->links() }}</div>
        @endif
    </div>
</section>
@endsection