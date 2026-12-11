@extends('layouts.contentNavbarLayout')

@section('title', 'Mở khóa CV & Đẩy tin tuyển dụng')

@section('content')
@php
$statusBadges = [
'dang_tuyen' => ['label' => 'Đang tuyển', 'class' => 'bg-label-success'],
'cho_duyet' => ['label' => 'Chờ duyệt', 'class' => 'bg-label-warning'],
'da_dong' => ['label' => 'Tạm dừng', 'class' => 'bg-label-secondary'],
'het_han' => ['label' => 'Hết hạn', 'class' => 'bg-label-danger'],
];
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="fw-bold mb-1">Quản lý Mở khóa CV &amp; Đẩy tin</h4>
            <p class="text-muted small mb-0">
                Chủ động chọn từng tin tuyển dụng để mở khóa xem Full CV ứng viên hoặc gắn nhãn Ưu tiên / Tin Hot.
            </p>
        </div>
        <a href="{{ route('employer.packages.index') }}" class="btn btn-primary btn-sm">
            <i class="bx bx-cart-add me-1"></i> Mua thêm gói dịch vụ
        </a>
    </div>

    {{-- Thanh Tab điều hướng nhóm Quản lý tin tuyển dụng --}}
    <ul class="nav nav-pills flex-column flex-sm-row gap-2 mb-4">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employer.jobs.active') ? 'active' : '' }}"
                href="{{ route('employer.jobs.active') }}">
                <i class="bx bx-briefcase me-1"></i> Tin đang hoạt động
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employer.jobs.paused') ? 'active' : '' }}"
                href="{{ route('employer.jobs.paused') }}">
                <i class="bx bx-pause-circle me-1"></i> Tạm dừng / Từ chối
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('employer.jobs.expired') ? 'active' : '' }}"
                href="{{ route('employer.jobs.expired') }}">
                <i class="bx bx-time-five me-1"></i> Hết hạn
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('employer.jobs.promotions') }}">
                <i class="bx bx-rocket me-1"></i> Mở khóa &amp; Đẩy tin
            </a>
        </li>
    </ul>

    {{-- Tóm tắt 3 hạn mức dùng trực tiếp trên trang này --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Mở khóa Full CV (theo tin)</div>
                        <div class="fs-4 fw-bold text-success">
                            {{ number_format($quotaSummary['full_cv_remaining'] ?? 0) }} lượt</div>
                    </div>
                    <span class="avatar-initial rounded bg-label-success p-2">
                        <i class="bx bx-lock-open-alt fs-4"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Lượt gắn Tin Ưu tiên</div>
                        <div class="fs-4 fw-bold text-warning">
                            {{ number_format($quotaSummary['priority_remaining'] ?? 0) }} lượt</div>
                    </div>
                    <span class="avatar-initial rounded bg-label-warning p-2">
                        <i class="bx bx-up-arrow-circle fs-4"></i>
                    </span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-muted small">Lượt gắn Tin Hot</div>
                        <div class="fs-4 fw-bold text-danger">{{ number_format($quotaSummary['hot_remaining'] ?? 0) }}
                            lượt</div>
                    </div>
                    <span class="avatar-initial rounded bg-label-danger p-2">
                        <i class="bx bxs-hot fs-4"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc & Bảng danh sách tin --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom">
            <form method="GET" action="{{ route('employer.jobs.promotions') }}" class="row g-2 align-items-center">
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                        <input type="text" name="q" value="{{ $search }}" class="form-control"
                            placeholder="Tìm theo tiêu đề tin tuyển dụng...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="filter" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="active" @selected($filter==='active' )>Tin đang tuyển &amp; chờ duyệt</option>
                        <option value="locked_cv" @selected($filter==='locked_cv' )>Tin chưa mở khóa Full CV</option>
                        <option value="boosted" @selected($filter==='boosted' )>Tin đang gắn Hot / Ưu tiên</option>
                        <option value="all" @selected($filter==='all' )>Tất cả tin (gồm đã đóng &amp; hết hạn)</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Lọc</button>
                    @if ($search !== '' || $filter !== 'active')
                    <a href="{{ route('employer.jobs.promotions') }}" class="btn btn-sm btn-outline-secondary">Đặt
                        lại</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="min-width: 260px;">Tin tuyển dụng</th>
                        <th style="min-width: 220px;">Quyền lợi đang bật</th>
                        <th class="text-end" style="min-width: 310px;">Thao tác kích hoạt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jobs as $job)
                    @php
                    $st = $statusBadges[$job->trang_thai] ?? ['label' => $job->trang_thai, 'class' =>
                    'bg-label-secondary'];
                    $canBoostStatus = in_array($job->trang_thai, ['dang_tuyen', 'cho_duyet'], true);
                    $isHot = $job->isHot();
                    $isUrgent = $job->isUrgent();
                    $isHighlighted = $job->isHighlighted();
                    @endphp
                    <tr>
                        {{-- Thông tin tin --}}
                        <td>
                            <a href="{{ route('employer.jobs.show', $job) }}"
                                class="fw-semibold text-body d-block mb-1">
                                {{ $job->tieu_de }}
                            </a>
                            <div class="d-flex flex-wrap align-items-center gap-2 small text-muted">
                                <span class="badge {{ $st['class'] }}">{{ $st['label'] }}</span>
                                <span><i class="bx bx-calendar me-1"></i>Hạn:
                                    {{ $job->han_nop_ho_so?->format('d/m/Y') ?? '—' }}</span>
                                <span><i class="bx bx-user me-1"></i>{{ number_format($job->luot_ung_tuyen ?? 0) }} ứng
                                    tuyển</span>
                            </div>
                            @if ($job->pushed_at)
                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                <i class="bx bx-trending-up text-primary me-1"></i>Đẩy tin gần nhất:
                                {{ $job->pushed_at->format('d/m/Y H:i') }}
                            </div>
                            @endif
                        </td>

                        {{-- Trạng thái quyền lợi --}}
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if ($job->quyen_xem_cv_day_du)
                                <span class="badge bg-label-success">
                                    <i class="bx bx-lock-open-alt me-1"></i>Đã mở Full CV
                                </span>
                                @else
                                <span class="badge bg-label-secondary">
                                    <i class="bx bx-lock-alt me-1"></i>Đang ẩn liên hệ
                                </span>
                                @endif

                                @if ($isUrgent)
                                <span class="badge bg-label-warning">
                                    <i class="bx bx-up-arrow-circle me-1"></i>Ưu tiên đến
                                    {{ $job->urgent_until->format('d/m') }}
                                </span>
                                @endif

                                @if ($isHot)
                                <span class="badge bg-label-danger">
                                    <i class="bx bxs-hot me-1"></i>Hot đến {{ $job->hot_until->format('d/m') }}
                                </span>
                                @endif

                                @if ($isHighlighted)
                                <span class="badge bg-label-info">
                                    <i class="bx bx-star me-1"></i>Nổi bật đến
                                    {{ $job->highlight_until->format('d/m') }}
                                </span>
                                @endif
                            </div>
                        </td>

                        {{-- Các nút kích hoạt --}}
                        <td class="text-end">
                            <div class="d-inline-flex flex-wrap justify-content-end gap-2">
                                {{-- 1. Mở khóa Full CV --}}
                                @if (!$job->quyen_xem_cv_day_du)
                                <form method="POST" action="{{ route('employer.jobs.unlock-full-cv', $job) }}"
                                    onsubmit="return confirm('Trừ 1 lượt Full CV (theo tin) để mở khóa toàn bộ SĐT, Email và CV ứng viên của tin này?');">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-outline-success"
                                        @disabled(($quotaSummary['full_cv_remaining'] ?? 0) <=0)
                                        title="{{ ($quotaSummary['full_cv_remaining'] ?? 0) <= 0 ? 'Đã hết lượt Full CV theo tin' : 'Mở khóa toàn bộ CV của tin này' }}">
                                        <i class="bx bx-lock-open me-1"></i>Mở Full CV
                                    </button>
                                </form>
                                @endif

                                {{-- 2. Gắn Tin Ưu tiên --}}
                                @if ($canBoostStatus)
                                <form method="POST" action="{{ route('employer.jobs.boost', $job) }}"
                                    onsubmit="return confirm('Trừ 1 lượt Tin Ưu tiên để gắn nhãn Tuyển gấp &amp; đẩy tin lên đầu?');">
                                    @csrf
                                    <input type="hidden" name="boost_type" value="priority">
                                    <button type="submit" class="btn btn-xs btn-outline-warning" @disabled($isUrgent ||
                                        ($quotaSummary['priority_remaining'] ?? 0) <=0)
                                        title="{{ $isUrgent ? 'Tin đang ở trạng thái Ưu tiên' : (($quotaSummary['priority_remaining'] ?? 0) <= 0 ? 'Hết lượt Tin Ưu tiên' : 'Gắn Tin Ưu tiên & đẩy top') }}">
                                        <i
                                            class="bx bx-up-arrow-circle me-1"></i>{{ $isUrgent ? 'Đang Ưu tiên' : 'Tin Ưu tiên' }}
                                    </button>
                                </form>

                                {{-- 3. Gắn Tin Hot --}}
                                <form method="POST" action="{{ route('employer.jobs.boost', $job) }}"
                                    onsubmit="return confirm('Trừ 1 lượt Tin Hot để gắn huy hiệu Hot &amp; đẩy tin lên đầu?');">
                                    @csrf
                                    <input type="hidden" name="boost_type" value="hot">
                                    <button type="submit" class="btn btn-xs btn-outline-danger" @disabled($isHot ||
                                        ($quotaSummary['hot_remaining'] ?? 0) <=0)
                                        title="{{ $isHot ? 'Tin đang ở trạng thái Hot' : (($quotaSummary['hot_remaining'] ?? 0) <= 0 ? 'Hết lượt Tin Hot' : 'Gắn Tin Hot & đẩy top') }}">
                                        <i class="bx bxs-hot me-1"></i>{{ $isHot ? 'Đang Hot' : 'Tin Hot' }}
                                    </button>
                                </form>
                                @else
                                <span class="small text-muted fst-italic">Chỉ đẩy tin khi đang tuyển</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center py-5 text-muted">
                            <i class="bx bx-briefcase-alt-2 fs-1 d-block mb-2"></i>
                            Không có tin tuyển dụng nào phù hợp bộ lọc hiện tại.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jobs->hasPages())
        <div class="card-footer bg-transparent">{{ $jobs->links() }}</div>
        @endif
    </div>
</div>
@endsection