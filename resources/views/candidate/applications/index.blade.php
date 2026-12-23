@extends('layouts.candidate')

@section('title', 'Việc làm đã ứng tuyển')

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Việc làm đã ứng tuyển</h1>
                <p class="small text-muted mb-0">Theo dõi trạng thái xử lý hồ sơ từ các nhà tuyển dụng.</p>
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
        @endphp

        <div class="bg-white border rounded-4 p-3 p-md-4 mb-3">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill {{ $badge['class'] }}">{{ $badge['label'] }}</span>
                        <span class="small text-muted">
                            <i class="bx bx-time-five me-1"></i>Nộp lúc {{ $app->ngay_ung_tuyen?->format('d/m/Y H:i') }}
                        </span>
                    </div>

                    @if ($job)
                    <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                        class="fw-bold fs-6 text-dark text-decoration-none d-block">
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

                    @if ($app->thu_gioi_thieu)
                    <div class="small text-muted bg-surface rounded-3 p-2 mt-2" style="white-space: pre-line;">
                        {{ $app->thu_gioi_thieu }}</div>
                    @endif
                </div>

                @if ($job)
                <div class="flex-shrink-0">
                    <a href="{{ route('candidate.jobs.show', $job->slug) }}" class="btn btn-sm btn-pill-outline px-3">
                        Xem tin tuyển dụng
                    </a>
                </div>
                @endif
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