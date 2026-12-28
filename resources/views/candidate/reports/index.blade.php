@extends('layouts.candidate')

@section('title', 'Báo cáo của tôi')

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Báo cáo của tôi</h1>
                <p class="small text-muted mb-0">Theo dõi các báo cáo vi phạm bạn đã gửi và phản hồi xử lý từ quản trị
                    viên.</p>
            </div>
        </div>

        {{-- Bộ lọc nhanh theo trạng thái --}}
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('candidate.reports.index') }}"
                class="btn btn-sm rounded-pill px-3 {{ $currentStatus === '' ? 'btn-brand' : 'btn-white border text-muted' }}">
                Tất cả
            </a>
            @foreach ($statusLabels as $key => $label)
            <a href="{{ route('candidate.reports.index', ['trang_thai' => $key]) }}"
                class="btn btn-sm rounded-pill px-3 {{ $currentStatus === $key ? 'btn-brand' : 'btn-white border text-muted' }}">
                {{ $label }}
            </a>
            @endforeach
        </div>

        @forelse ($reports as $report)
        @php
        $target = $report->reportable;
        $isJob = $target instanceof \App\Models\Job;
        $isCompany = $target instanceof \App\Models\Company;
        $typeLabel = $isJob ? 'Tin tuyển dụng' : ($isCompany ? 'Công ty' : 'Nội dung');
        $targetTitle = $isJob
        ? $target->tieu_de
        : ($isCompany ? $target->ten_cong_ty : 'Nội dung đã bị gỡ bỏ');
        $targetUrl = $isJob && $target->slug
        ? route('candidate.jobs.show', $target->slug)
        : ($isCompany && $target->slug ? route('candidate.companies.show', $target->slug) : null);

        $statusLabel = $statusLabels[$report->trang_thai] ?? $report->trang_thai;
        $statusBadge = $statusBadges[$report->trang_thai] ?? 'bg-secondary bg-opacity-10 text-secondary';
        @endphp

        <div class="bg-white border rounded-4 p-3 p-md-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <span class="badge rounded-pill {{ $statusBadge }}">{{ $statusLabel }}</span>
                        <span class="badge rounded-pill bg-light text-dark border">{{ $typeLabel }}</span>
                        <span class="small text-muted">
                            <i class="bx bx-time-five me-1"></i>Gửi lúc {{ $report->created_at?->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    @if ($targetUrl)
                    <a href="{{ $targetUrl }}"
                        class="fw-bold text-dark text-decoration-none d-block text-truncate mb-1">
                        {{ $targetTitle }}
                    </a>
                    @else
                    <div class="fw-bold text-muted mb-1">{{ $targetTitle }}</div>
                    @endif

                    <div class="small mt-2">
                        <span class="text-muted">Lý do:</span>
                        <span class="fw-semibold text-danger">{{ $report->ly_do }}</span>
                    </div>

                    @if (filled($report->mo_ta))
                    <div class="small text-secondary bg-surface rounded-3 p-2 px-3 mt-2" style="white-space: pre-line;">
                        {{ $report->mo_ta }}</div>
                    @endif

                    {{-- Phản hồi xử lý từ Admin --}}
                    @if (filled($report->ghi_chu_xu_ly) || $report->ngay_xu_ly)
                    <div
                        class="small bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 p-2 px-3 mt-3">
                        <div class="fw-semibold text-success mb-1">
                            <i class="bx bx-shield-quarter me-1"></i>Phản hồi từ quản trị viên
                            @if ($report->ngay_xu_ly)
                            <span
                                class="fw-normal text-muted ms-1">({{ $report->ngay_xu_ly->format('d/m/Y H:i') }})</span>
                            @endif
                        </div>
                        <div class="text-dark" style="white-space: pre-line;">
                            {{ $report->ghi_chu_xu_ly ?: 'Báo cáo của bạn đã được tiếp nhận và xử lý.' }}
                        </div>
                    </div>
                    @endif
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                    @if ($targetUrl)
                    <a href="{{ $targetUrl }}" class="btn btn-sm btn-pill-outline px-3">
                        Xem nội dung
                    </a>
                    @endif

                    @if ($report->trang_thai === 'cho_xu_ly')
                    <form method="POST" action="{{ route('candidate.reports.destroy', $report->id) }}"
                        onsubmit="return confirm('Bạn có chắc muốn thu hồi báo cáo này không?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bx bx-undo me-1"></i>Thu hồi
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white border rounded-4 p-5 text-center">
            <i class="bx bx-flag fs-1 text-muted d-block mb-2"></i>
            <h6 class="fw-bold mb-1">Bạn chưa gửi báo cáo nào</h6>
            <p class="small text-muted mb-0">Nếu phát hiện tin tuyển dụng hoặc công ty có dấu hiệu vi phạm, hãy dùng nút
                Báo cáo để thông báo cho chúng tôi.</p>
        </div>
        @endforelse

        @if ($reports->hasPages())
        <div class="mt-4">{{ $reports->links() }}</div>
        @endif
    </div>
</section>
@endsection