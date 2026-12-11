@extends('layouts.contentNavbarLayout')

@section('title', 'Hồ sơ ứng viên: ' . ($candidate->ho_ten ?? '#' . $candidate->id))

@section('content')
@php
$statusLabel = \App\Models\Candidate::JOB_SEARCH_STATUSES[$candidate->trang_thai_tim_viec] ?? 'Chưa cập nhật trạng
thái';
$statusBadge = match ($candidate->trang_thai_tim_viec) {
'san_sang_phong_van' => 'bg-label-success',
'dang_tim_viec' => 'bg-label-primary',
default => 'bg-label-secondary',
};

$eduLabel = \App\Models\Candidate::EDUCATION_LABELS[$candidate->trinh_do_hoc_van] ?? 'Chưa cập nhật';

$genderMap = [
'nam' => 'Nam',
'nu' => 'Nữ',
'khac' => 'Khác',
];
$genderLabel = $genderMap[$candidate->gioi_tinh] ?? ($candidate->gioi_tinh ?: 'Chưa cập nhật');

$salaryText = $candidate->muc_luong_mong_muon
? number_format($candidate->muc_luong_mong_muon) . ' VNĐ'
: 'Thỏa thuận';

$locationShort = collect([
$candidate->district?->ten_quan_huyen,
$candidate->province?->ten_tinh,
])->filter()->implode(', ') ?: 'Chưa cập nhật';

$singleCvRemain = (int) ($quotaSummary['single_cv_remaining'] ?? 0);
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Nút quay lại --}}
    <div class="mb-3">
        <a href="{{ route('employer.candidates.index') }}" class="text-muted small">
            <i class="bx bx-arrow-back me-1"></i>Quay lại danh sách tìm kiếm ứng viên
        </a>
    </div>

    {{-- Header hồ sơ ứng viên --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    @if ($candidate->user?->avatar_url)
                    <img src="{{ $candidate->user->avatar_url }}" alt="{{ $candidate->ho_ten }}"
                        class="rounded-circle object-fit-cover border" style="width: 72px; height: 72px;">
                    @else
                    <div class="avatar avatar-xl flex-shrink-0">
                        <span class="avatar-initial rounded-circle bg-label-primary fs-3 fw-bold">
                            {{ mb_strtoupper(mb_substr($candidate->ho_ten ?? 'U', 0, 1)) }}
                        </span>
                    </div>
                    @endif

                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h4 class="fw-bold mb-0">{{ $candidate->ho_ten ?? 'Ứng viên #' . $candidate->id }}</h4>
                            <span class="badge {{ $statusBadge }}">{{ $statusLabel }}</span>
                            @if ($isUnlocked)
                            <span class="badge bg-label-success">
                                <i class="bx bx-lock-open-alt me-1"></i>Đã mở khóa
                            </span>
                            @endif
                        </div>

                        <div class="d-flex flex-wrap gap-3 small text-muted mt-2">
                            <span><i class="bx bx-map text-danger me-1"></i>{{ $locationShort }}</span>
                            <span>
                                <i class="bx bx-briefcase-alt-2 text-primary me-1"></i>
                                {{ $candidate->so_nam_kinh_nghiem ? $candidate->so_nam_kinh_nghiem . ' năm kinh nghiệm' : 'Chưa có kinh nghiệm' }}
                            </span>
                            <span><i class="bx bx-book-open text-info me-1"></i>{{ $eduLabel }}</span>
                            <span><i class="bx bx-money text-success me-1"></i>{{ $salaryText }}</span>
                        </div>
                    </div>
                </div>

                @if (!$isUnlocked)
                <div class="flex-shrink-0">
                    @if ($singleCvRemain > 0)
                    <form method="POST" action="{{ route('employer.candidates.unlock', $candidate) }}"
                        onsubmit="return confirm('Trừ 1 lượt Xem CV lẻ để mở khóa SĐT, Email và CV của ứng viên này?');">
                        @csrf
                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bx bx-lock-open me-1"></i>Mở khóa liên hệ (Còn {{ $singleCvRemain }} lượt)
                        </button>
                    </form>
                    @else
                    <a href="{{ route('employer.packages.index', ['loai' => 'xem_cv']) }}"
                        class="btn btn-warning fw-semibold">
                        <i class="bx bx-cart-add me-1"></i>Mua thêm lượt Xem CV lẻ
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- CỘT TRÁI: NỘI DUNG HỒ SƠ CHI TIẾT --}}
        <div class="col-lg-8">
            {{-- 1. Mục tiêu nghề nghiệp --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-target-lock text-primary me-1"></i>Mục tiêu nghề nghiệp
                    </h6>
                </div>
                <div class="card-body mt-2">
                    @if ($candidate->muc_tieu_nghe_nghiep)
                    <p class="mb-0 text-body" style="white-space: pre-line;">{{ $candidate->muc_tieu_nghe_nghiep }}</p>
                    @else
                    <span class="text-muted small">Ứng viên chưa cập nhật mục tiêu nghề nghiệp.</span>
                    @endif
                </div>
            </div>

            {{-- 2. Kinh nghiệm làm việc --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-briefcase text-primary me-1"></i>Kinh nghiệm làm việc</h6>
                </div>
                <div class="card-body mt-2">
                    @forelse ($candidate->experiences as $exp)
                    @php
                    $expTitle = $exp->vi_tri ?? $exp->chuc_vu ?? $exp->chuc_danh ?? 'Vị trí làm việc';
                    $expCompany = $exp->ten_cong_ty ?? $exp->cong_ty ?? '';
                    $expStart = $exp->tu_thang ?? $exp->tu_nam ?? null;
                    $expEnd = $exp->dang_lam_viec ? 'Hiện tại' : ($exp->den_thang ?? $exp->den_nam ?? null);
                    $expDesc = $exp->mo_ta ?? $exp->mo_ta_cong_viec ?? null;
                    @endphp
                    <div class="pb-3 mb-3 {{ !$loop->last ? 'border-bottom' : 'pb-0 mb-0' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $expTitle }}</h6>
                                @if ($expCompany)
                                <div class="text-primary small fw-medium">{{ $expCompany }}</div>
                                @endif
                            </div>
                            @if ($expStart || $expEnd)
                            <span class="badge bg-label-secondary">
                                {{ $expStart ?? '?' }} — {{ $expEnd ?? '?' }}
                            </span>
                            @endif
                        </div>
                        @if ($expDesc)
                        <p class="small text-muted mt-2 mb-0" style="white-space: pre-line;">{{ $expDesc }}</p>
                        @endif
                    </div>
                    @empty
                    <span class="text-muted small">Ứng viên chưa cập nhật kinh nghiệm làm việc.</span>
                    @endforelse
                </div>
            </div>

            {{-- 3. Học vấn --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-book-open text-primary me-1"></i>Học vấn</h6>
                </div>
                <div class="card-body mt-2">
                    @forelse ($candidate->educations as $edu)
                    @php
                    $school = $edu->ten_truong ?? $edu->truong ?? 'Cơ sở đào tạo';
                    $major = $edu->chuyen_nganh ?? $edu->nganh_hoc ?? null;
                    $degree = $edu->bang_cap ?? $edu->trinh_do ?? null;
                    $startY = $edu->tu_nam ?? null;
                    $endY = $edu->dang_hoc ? 'Hiện tại' : ($edu->den_nam ?? null);
                    $eduDesc = $edu->mo_ta ?? null;
                    @endphp
                    <div class="pb-3 mb-3 {{ !$loop->last ? 'border-bottom' : 'pb-0 mb-0' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                            <div>
                                <h6 class="fw-bold mb-1">{{ $school }}</h6>
                                @if ($major || $degree)
                                <div class="small text-muted">
                                    {{ collect([$degree, $major])->filter()->implode(' · ') }}
                                </div>
                                @endif
                            </div>
                            @if ($startY || $endY)
                            <span class="badge bg-label-info">{{ $startY ?? '?' }} — {{ $endY ?? '?' }}</span>
                            @endif
                        </div>
                        @if ($eduDesc)
                        <p class="small text-muted mt-2 mb-0" style="white-space: pre-line;">{{ $eduDesc }}</p>
                        @endif
                    </div>
                    @empty
                    <span class="text-muted small">Ứng viên chưa cập nhật thông tin học vấn.</span>
                    @endforelse
                </div>
            </div>

            {{-- 4. Kỹ năng & Ngành nghề quan tâm --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-code-alt text-primary me-1"></i>Kỹ năng & Ngành nghề</h6>
                </div>
                <div class="card-body mt-2">
                    <div class="mb-4">
                        <div class="small fw-semibold text-muted mb-2">Kỹ năng chuyên môn</div>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse ($candidate->skills as $skill)
                            <span class="badge bg-label-primary py-2 px-3">
                                {{ $skill->ten_ky_nang ?? $skill->name }}
                                @if (!empty($skill->pivot?->muc_do))
                                <span class="opacity-75 ms-1">({{ $skill->pivot->muc_do }})</span>
                                @endif
                            </span>
                            @empty
                            <span class="text-muted small">Chưa cập nhật kỹ năng.</span>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        <div class="small fw-semibold text-muted mb-2">Ngành nghề / Lĩnh vực</div>
                        <div class="d-flex flex-wrap gap-2">
                            @forelse ($candidate->industries as $ind)
                            <span class="badge bg-label-info py-2 px-3">
                                {{ $ind->ten_nganh ?? $ind->name }}
                            </span>
                            @empty
                            <span class="text-muted small">Chưa cập nhật ngành nghề.</span>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: THÔNG TIN LIÊN HỆ, THÔNG TIN CÁ NHÂN & CV --}}
        <div class="col-lg-4">
            {{-- 1. Khối thông tin liên hệ --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0">
                        <i
                            class="bx {{ $isUnlocked ? 'bx-lock-open-alt text-success' : 'bx-lock-alt text-warning' }} me-1"></i>
                        Thông tin liên hệ
                    </h6>
                </div>
                <div class="card-body mt-2">
                    @if ($isUnlocked)
                    <div class="alert alert-success py-2 px-3 small mb-3">
                        <i class="bx bx-check-circle me-1"></i>Công ty đã mở khóa thông tin liên hệ ứng viên này.
                    </div>

                    <ul class="list-unstyled small mb-0 d-grid gap-2">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bx bx-phone text-success fs-5"></i>
                            @if ($candidate->user?->phone)
                            <a href="tel:{{ $candidate->user->phone }}" class="fw-semibold text-body">
                                {{ $candidate->user->phone }}
                            </a>
                            @else
                            <span class="text-muted">Chưa cập nhật SĐT</span>
                            @endif
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bx bx-envelope text-primary fs-5"></i>
                            @if ($candidate->user?->email)
                            <a href="mailto:{{ $candidate->user->email }}" class="fw-semibold text-body text-break">
                                {{ $candidate->user->email }}
                            </a>
                            @else
                            <span class="text-muted">Chưa cập nhật Email</span>
                            @endif
                        </li>
                        <li class="d-flex align-items-start gap-2">
                            <i class="bx bx-home text-danger fs-5"></i>
                            <span>
                                {{ collect([$candidate->dia_chi_chi_tiet, $candidate->district?->ten_quan_huyen, $candidate->province?->ten_tinh])->filter()->implode(', ') ?: 'Chưa cập nhật địa chỉ' }}
                            </span>
                        </li>
                    </ul>
                    @else
                    <div class="rounded bg-light border p-3 text-center mb-3">
                        <i class="bx bx-lock-alt fs-2 text-warning d-block mb-1"></i>
                        <div class="fw-semibold small mb-1">Thông tin liên hệ đang được bảo vệ</div>
                        <div class="small text-muted">SĐT: 09** *** ***</div>
                        <div class="small text-muted">Email: ***@***.***</div>
                    </div>

                    @if ($singleCvRemain > 0)
                    <form method="POST" action="{{ route('employer.candidates.unlock', $candidate) }}"
                        onsubmit="return confirm('Trừ 1 lượt Xem CV lẻ để mở khóa liên hệ và CV của ứng viên này?');">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm w-100 fw-semibold">
                            <i class="bx bx-lock-open me-1"></i>Mở khóa ngay (Còn {{ $singleCvRemain }} lượt)
                        </button>
                    </form>
                    @else
                    <a href="{{ route('employer.packages.index', ['loai' => 'xem_cv']) }}"
                        class="btn btn-warning btn-sm w-100 fw-semibold">
                        <i class="bx bx-cart-add me-1"></i>Hết lượt — Mua gói Xem CV lẻ
                    </a>
                    @endif
                    @endif
                </div>
            </div>

            {{-- 2. Thông tin cơ bản --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-user text-primary me-1"></i>Thông tin chung</h6>
                </div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Ngày sinh</span>
                        <span class="fw-medium">{{ $candidate->ngay_sinh?->format('d/m/Y') ?? 'Chưa cập nhật' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Giới tính</span>
                        <span class="fw-medium">{{ $genderLabel }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Trình độ học vấn</span>
                        <span class="fw-medium">{{ $eduLabel }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Kinh nghiệm</span>
                        <span
                            class="fw-medium">{{ $candidate->so_nam_kinh_nghiem ? $candidate->so_nam_kinh_nghiem . ' năm' : 'Chưa có' }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Lương mong muốn</span>
                        <span class="fw-semibold text-primary">{{ $salaryText }}</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <span class="text-muted">Khu vực</span>
                        <span class="fw-medium text-end">{{ $locationShort }}</span>
                    </div>
                </div>
            </div>

            {{-- 3. Hồ sơ CV đính kèm --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bx bx-file text-primary me-1"></i>CV đính kèm</h6>
                    <span
                        class="badge bg-label-secondary">{{ $candidate->cvs_count ?? $candidate->cvs->count() }}</span>
                </div>
                <div class="card-body mt-2">
                    @if ($isUnlocked)
                    @forelse ($candidate->cvs as $cv)
                    @php
                    $cvName = $cv->ten_cv ?? $cv->tieu_de ?? ('CV #' . $cv->id);
                    $rawPath = $cv->duong_dan_file ?? $cv->file_path ?? $cv->file_url ?? null;
                    $cvUrl = $rawPath
                    ? (str_starts_with($rawPath, 'http') ? $rawPath :
                    \Illuminate\Support\Facades\Storage::url($rawPath))
                    : null;
                    @endphp
                    <div
                        class="d-flex align-items-center justify-content-between gap-2 p-2 rounded bg-light {{ !$loop->last ? 'mb-2' : '' }}">
                        <div class="d-flex align-items-center gap-2 min-w-0">
                            <i class="bx bxs-file-pdf text-danger fs-4 flex-shrink-0"></i>
                            <span class="small fw-medium text-truncate">{{ $cvName }}</span>
                        </div>
                        @if ($cvUrl)
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener"
                            class="btn btn-outline-primary btn-sm flex-shrink-0">
                            Xem
                        </a>
                        @endif
                    </div>
                    @empty
                    <span class="text-muted small">Ứng viên chưa tải lên file CV nào.</span>
                    @endforelse
                    @else
                    <div class="small text-muted text-center py-2">
                        <i class="bx bx-lock-alt me-1 text-warning"></i>
                        Mở khóa liên hệ để xem {{ $candidate->cvs_count ?? 0 }} file CV của ứng viên này.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection