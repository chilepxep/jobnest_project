@extends('layouts.candidate')

@section('title', 'Khám phá công ty')

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="bg-white border rounded-4 p-3 p-md-4 mb-4">
            <h1 class="h4 fw-bold mb-1">Khám phá công ty nổi bật</h1>
            <p class="small text-muted mb-3">Tìm hiểu môi trường làm việc, đánh giá từ ứng viên và theo dõi các doanh
                nghiệp bạn quan tâm.</p>

            <form method="GET" action="{{ route('candidate.companies.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="q" value="{{ $keyword }}" class="form-control rounded-3"
                        placeholder="Tìm theo tên công ty...">
                </div>
                <div class="col-md-3">
                    <select name="industry_id" class="form-select rounded-3">
                        <option value="">Tất cả ngành nghề</option>
                        @foreach ($industries as $ind)
                        <option value="{{ $ind->id }}" @selected($industryId===$ind->id)>{{ $ind->ten_nganh }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="province_id" class="form-select rounded-3">
                        <option value="">Tất cả tỉnh/thành</option>
                        @foreach ($provinces as $prov)
                        <option value="{{ $prov->id }}" @selected($provinceId===$prov->id)>{{ $prov->ten_tinh }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-brand rounded-3 fw-semibold">
                        <i class="bx bx-search me-1"></i>Tìm kiếm
                    </button>
                </div>
            </form>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="small text-muted">
                Tìm thấy <strong>{{ $companies->total() }}</strong> công ty
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('candidate.companies.index', array_merge(request()->query(), ['sort' => 'followers'])) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $sort === 'followers' ? 'btn-brand' : 'btn-white border text-muted' }}">Nhiều
                    người theo dõi</a>
                <a href="{{ route('candidate.companies.index', array_merge(request()->query(), ['sort' => 'jobs'])) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $sort === 'jobs' ? 'btn-brand' : 'btn-white border text-muted' }}">Đang
                    tuyển nhiều</a>
                <a href="{{ route('candidate.companies.index', array_merge(request()->query(), ['sort' => 'newest'])) }}"
                    class="btn btn-sm rounded-pill px-3 {{ $sort === 'newest' ? 'btn-brand' : 'btn-white border text-muted' }}">Mới
                    nhất</a>
            </div>
        </div>

        <div class="row g-3">
            @forelse ($companies as $company)
            @php
            $isFollowing = in_array($company->id, $followedIds, true);
            $avgRating = $company->approved_reviews_avg_diem_danh_gia
            ? number_format((float) $company->approved_reviews_avg_diem_danh_gia, 1)
            : null;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="bg-white border rounded-4 overflow-hidden h-100 d-flex flex-column">
                    {{-- Ảnh bìa nhỏ --}}
                    <div
                        style="height: 92px; background: linear-gradient(135deg, #0f172a, #1d4ed8); position: relative;">
                        @if ($company->cover_full_url)
                        <img src="{{ $company->cover_full_url }}" alt="" class="w-100 h-100 object-fit-cover">
                        @endif
                    </div>

                    <div class="p-3 pt-0 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-end mb-2"
                            style="margin-top: -28px; position: relative; z-index: 2;">
                            <a href="{{ route('candidate.companies.show', $company->slug) }}"
                                class="bg-white border rounded-3 p-1 shadow-sm d-flex align-items-center justify-content-center"
                                style="width: 60px; height: 60px;">
                                <img src="{{ $company->logo_full_url }}" alt="{{ $company->ten_cong_ty }}"
                                    class="w-100 h-100 object-fit-contain">
                            </a>

                            @if (auth()->check() && auth()->user()->role === 'candidate')
                            <form method="POST" action="{{ route('candidate.companies.follow', $company->id) }}">
                                @csrf
                                <button type="submit"
                                    class="btn btn-sm rounded-pill px-3 btn-follow-company {{ $isFollowing ? 'btn-brand is-following' : 'btn-outline-primary' }}">
                                    <i class="bx {{ $isFollowing ? 'bx-check' : 'bx-plus' }} me-1"></i>
                                    <span class="follow-text">{{ $isFollowing ? 'Đang theo dõi' : 'Theo dõi' }}</span>
                                </button>
                            </form>
                            @else
                            <a href="{{ route('candidate.login') }}"
                                class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bx bx-plus me-1"></i>Theo dõi
                            </a>
                            @endif
                        </div>

                        <a href="{{ route('candidate.companies.show', $company->slug) }}"
                            class="fw-bold text-dark text-decoration-none d-block text-truncate mb-1">
                            {{ $company->ten_cong_ty }}
                        </a>

                        <div class="small text-muted mb-2 d-flex flex-wrap gap-2">
                            @if ($company->industry)
                            <span><i class="bx bx-category me-1"></i>{{ $company->industry->ten_nganh }}</span>
                            @endif
                            @if ($company->province)
                            <span><i class="bx bx-map me-1"></i>{{ $company->province->ten_tinh }}</span>
                            @endif
                        </div>

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small">
                            <span class="text-brand fw-semibold">
                                <i class="bx bx-briefcase me-1"></i>{{ $company->active_jobs_count }} việc đang tuyển
                            </span>
                            <span class="text-muted">
                                @if ($avgRating)
                                <i class="bx bxs-star text-warning"></i> {{ $avgRating }} ·
                                @endif
                                <span
                                    data-company-followers="{{ $company->id }}">{{ number_format($company->so_nguoi_theo_doi) }}</span>
                                theo dõi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="bg-white border rounded-4 p-5 text-center">
                    <i class="bx bx-buildings fs-1 text-muted d-block mb-2"></i>
                    <h6 class="fw-bold mb-1">Không tìm thấy công ty phù hợp</h6>
                    <p class="small text-muted mb-0">Thử thay đổi từ khóa hoặc bộ lọc ngành nghề / tỉnh thành.</p>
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