@extends('layouts.candidate')

@section('title', 'Công ty đang theo dõi')

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">
                    Công ty đang theo dõi
                    <span class="badge bg-brand-soft text-brand rounded-pill fs-6 ms-1"
                        id="followedCompaniesTotalBadge">{{ $totalFollowed }}</span>
                </h1>
                <p class="small text-muted mb-0">Cập nhật nhanh các cơ hội việc làm mới nhất từ những doanh nghiệp bạn
                    yêu thích.</p>
            </div>
            <a href="{{ route('candidate.companies.index') }}" class="btn btn-brand btn-sm rounded-pill px-3">
                <i class="bx bx-buildings me-1"></i>Khám phá thêm công ty
            </a>
        </div>

        <div class="row g-3" id="followedCompaniesList">
            @forelse ($companies as $company)
            <div class="col-md-6 col-lg-4" data-followed-company-card="{{ $company->id }}">
                <div class="bg-white border rounded-4 p-3 h-100 d-flex flex-column">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <a href="{{ route('candidate.companies.show', $company->slug) }}"
                            class="border rounded-3 p-1 bg-white flex-shrink-0 d-flex align-items-center justify-content-center"
                            style="width: 58px; height: 58px;">
                            <img src="{{ $company->logo_full_url }}" alt="{{ $company->ten_cong_ty }}"
                                class="w-100 h-100 object-fit-contain">
                        </a>
                        <div class="overflow-hidden flex-grow-1">
                            <a href="{{ route('candidate.companies.show', $company->slug) }}"
                                class="fw-bold text-dark text-decoration-none d-block text-truncate">
                                {{ $company->ten_cong_ty }}
                            </a>
                            <div class="small text-muted text-truncate">
                                {{ $company->industry?->ten_nganh ?? 'Đa ngành nghề' }}
                            </div>
                            <div class="small text-brand fw-semibold mt-1">
                                <i class="bx bx-briefcase me-1"></i>{{ $company->active_jobs_count }} việc đang tuyển
                            </div>
                        </div>
                    </div>

                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                        <a href="{{ route('candidate.companies.show', $company->slug) }}"
                            class="btn btn-sm btn-pill-outline px-3">
                            Xem công ty
                        </a>
                        <form method="POST" action="{{ route('candidate.companies.follow', $company->id) }}"
                            data-remove-company-card="true">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="bx bx-user-minus me-1"></i>Bỏ theo dõi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="bg-white border rounded-4 p-5 text-center">
                    <i class="bx bx-buildings fs-1 text-brand d-block mb-2"></i>
                    <h6 class="fw-bold mb-1">Bạn chưa theo dõi công ty nào</h6>
                    <p class="small text-muted mb-3">Theo dõi các doanh nghiệp bạn quan tâm để không bỏ lỡ vị trí tuyển
                        dụng mới.</p>
                    <a href="{{ route('candidate.companies.index') }}" class="btn btn-brand btn-sm rounded-pill px-4">
                        Khám phá công ty
                    </a>
                </div>
            </div>
            @endforelse
        </div>

        @if ($companies->hasPages())
        <div class="mt-4">{{ $companies->links() }}</div>
        @endif
    </div>
</section>
@endsection