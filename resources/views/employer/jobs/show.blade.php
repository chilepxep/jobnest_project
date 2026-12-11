@extends('layouts.contentNavbarLayout')

@section('title', 'Chi tiết tin: ' . $job->tieu_de)

@section('content')
@php
$statusMap = [
'dang_tuyen' => ['label' => 'Đang tuyển', 'badge' => 'bg-label-success', 'back' => route('employer.jobs.active',
['subtab' => 'active'])],
'cho_duyet' => ['label' => 'Chờ duyệt', 'badge' => 'bg-label-warning', 'back' => route('employer.jobs.active', ['subtab'
=> 'pending'])],
'nhap' => ['label' => 'Bản nháp', 'badge' => 'bg-label-secondary', 'back' => route('employer.jobs.active', ['subtab' =>
'draft'])],
'da_dong' => ['label' => 'Tạm dừng', 'badge' => 'bg-label-dark', 'back' => route('employer.jobs.paused')],
'tu_choi' => ['label' => 'Bị từ chối', 'badge' => 'bg-label-danger', 'back' => route('employer.jobs.paused')],
'het_han' => ['label' => 'Hết hạn', 'badge' => 'bg-label-danger', 'back' => route('employer.jobs.expired')],
];

$workTypeMap = [
'toan_thoi_gian' => 'Toàn thời gian',
'ban_thoi_gian' => 'Bán thời gian',
'thuc_tap' => 'Thực tập',
'tu_do' => 'Freelance / Tự do',
'tu_xa' => 'Làm việc từ xa (Remote)',
];

$levelMap = [
'thuc_tap_sinh' => 'Thực tập sinh',
'nhan_vien' => 'Nhân viên',
'truong_nhom' => 'Trưởng nhóm',
'quan_ly' => 'Quản lý',
'truong_phong' => 'Trưởng phòng',
'giam_doc' => 'Giám đốc',
];

$st = $statusMap[$job->trang_thai] ?? [
'label' => $job->trang_thai,
'badge' => 'bg-label-secondary',
'back' => route('employer.jobs.active'),
];

$isHot = $job->isHot();
$isUrgent = $job->isUrgent();
$isHighlighted = $job->isHighlighted();
$canBoostStatus = in_array($job->trang_thai, ['dang_tuyen', 'cho_duyet'], true);

// Format mức lương hiển thị
if ($job->luong_thoa_thuan) {
$salaryText = 'Thỏa thuận';
} elseif ($job->luong_toi_thieu && $job->luong_toi_da) {
$salaryText = number_format($job->luong_toi_thieu) . ' - ' . number_format($job->luong_toi_da) . ' VNĐ';
} elseif ($job->luong_toi_thieu) {
$salaryText = 'Từ ' . number_format($job->luong_toi_thieu) . ' VNĐ';
} elseif ($job->luong_toi_da) {
$salaryText = 'Đến ' . number_format($job->luong_toi_da) . ' VNĐ';
} else {
$salaryText = 'Thỏa thuận';
}
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Header & Nút thao tác nhanh --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <a href="{{ $st['back'] }}" class="text-muted small d-inline-block mb-1">
                <i class="bx bx-arrow-back me-1"></i>Quay lại danh sách tin tuyển dụng
            </a>
            <h4 class="fw-bold mb-2">{{ $job->tieu_de }}</h4>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge {{ $st['badge'] }}">{{ $st['label'] }}</span>

                @if ($job->quyen_xem_cv_day_du)
                <span class="badge bg-label-success"><i class="bx bx-lock-open-alt me-1"></i>Full CV</span>
                @endif
                @if ($isUrgent)
                <span class="badge bg-label-warning"><i class="bx bx-up-arrow-circle me-1"></i>Ưu tiên đến
                    {{ $job->urgent_until->format('d/m') }}</span>
                @endif
                @if ($isHot)
                <span class="badge bg-label-danger"><i class="bx bxs-hot me-1"></i>Hot đến
                    {{ $job->hot_until->format('d/m') }}</span>
                @endif
                @if ($isHighlighted)
                <span class="badge bg-label-info"><i class="bx bx-star me-1"></i>Nổi bật đến
                    {{ $job->highlight_until->format('d/m') }}</span>
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-primary btn-sm">
                <i class="bx bx-edit-alt me-1"></i> Chỉnh sửa
            </a>

            {{-- Chuyển trạng thái nhanh theo TRANSITIONS --}}
            @if (in_array('cho_duyet', $allowedTransitions, true))
            <form method="POST" action="{{ route('employer.jobs.status', $job) }}"
                onsubmit="return confirm('Gửi tin tuyển dụng này chờ Admin phê duyệt?');">
                @csrf
                @method('PATCH')
                <input type="hidden" name="trang_thai" value="cho_duyet">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bx bx-send me-1"></i> Gửi duyệt
                </button>
            </form>
            @endif

            @if (in_array('dang_tuyen', $allowedTransitions, true) && $job->ngay_dang !== null)
            <form method="POST" action="{{ route('employer.jobs.status', $job) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="trang_thai" value="dang_tuyen">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bx bx-play-circle me-1"></i> Mở tuyển lại
                </button>
            </form>
            @endif

            @if (in_array('da_dong', $allowedTransitions, true))
            <form method="POST" action="{{ route('employer.jobs.status', $job) }}"
                onsubmit="return confirm('Tạm dừng hiển thị tin tuyển dụng này?');">
                @csrf
                @method('PATCH')
                <input type="hidden" name="trang_thai" value="da_dong">
                <button type="submit" class="btn btn-outline-secondary btn-sm">
                    <i class="bx bx-pause-circle me-1"></i> Tạm dừng
                </button>
            </form>
            @endif

            <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}"
                onsubmit="return confirm('Bạn có chắc chắn muốn xóa tin tuyển dụng này không?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bx bx-trash me-1"></i> Xóa
                </button>
            </form>
        </div>
    </div>

    {{-- Cảnh báo lý do bị từ chối --}}
    @if ($job->trang_thai === 'tu_choi' && $job->ly_do_tu_choi)
    <div class="alert alert-danger d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <div class="fw-bold"><i class="bx bx-error-circle me-1"></i>Tin tuyển dụng đã bị từ chối</div>
            <div class="small mt-1"><strong>Lý do:</strong> {{ $job->ly_do_tu_choi }}</div>
        </div>
        <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-sm btn-danger">
            Sửa &amp; gửi duyệt lại
        </a>
    </div>
    @endif

    <div class="row g-4">
        {{-- CỘT TRÁI: THÔNG TIN & NỘI DUNG CHI TIẾT --}}
        <div class="col-lg-8">
            {{-- Tổng quan yêu cầu công việc --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-info-circle text-primary me-1"></i>Thông tin chung</h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 small">
                        <div class="col-sm-6 col-md-4">
                            <div class="text-muted">Mức lương</div>
                            <div class="fw-semibold text-primary">{{ $salaryText }}</div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="text-muted">Hình thức làm việc</div>
                            <div class="fw-semibold">
                                {{ $workTypeMap[$job->loai_hinh_lam_viec] ?? $job->loai_hinh_lam_viec }}</div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="text-muted">Cấp bậc</div>
                            <div class="fw-semibold">{{ $levelMap[$job->cap_bac] ?? $job->cap_bac }}</div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="text-muted">Kinh nghiệm tối thiểu</div>
                            <div class="fw-semibold">
                                {{ $job->kinh_nghiem_toi_thieu !== null ? $job->kinh_nghiem_toi_thieu . ' năm' : 'Không yêu cầu' }}
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="text-muted">Số lượng tuyển</div>
                            <div class="fw-semibold">{{ number_format($job->so_luong_tuyen ?? 1) }} người</div>
                        </div>
                        <div class="col-sm-6 col-md-4">
                            <div class="text-muted">Hạn nộp hồ sơ</div>
                            <div class="fw-semibold {{ $job->han_nop_ho_so?->isPast() ? 'text-danger' : '' }}">
                                {{ $job->han_nop_ho_so?->format('d/m/Y') ?? '—' }}
                            </div>
                        </div>
                    </div>

                    <hr class="my-3">

                    {{-- Địa điểm làm việc --}}
                    <div class="mb-3">
                        <div class="text-muted small mb-2"><i class="bx bx-map me-1"></i>Địa điểm làm việc</div>
                        @forelse ($job->locations as $loc)
                        <div class="d-flex align-items-start gap-2 small mb-1">
                            <i class="bx bx-map-pin text-primary mt-1"></i>
                            <div>
                                @php
                                $parts = array_filter([
                                $loc->dia_chi_chi_tiet,
                                $loc->district?->ten_quan_huyen,
                                $loc->province?->ten_tinh,
                                ]);
                                @endphp
                                <span>{{ implode(', ', $parts) ?: 'Chưa cập nhật địa chỉ' }}</span>
                                @if ($loc->la_dia_diem_chinh)
                                <span class="badge bg-label-primary ms-1">Chính</span>
                                @endif
                            </div>
                        </div>
                        @empty
                        <span class="text-muted small">Chưa thiết lập địa điểm.</span>
                        @endforelse
                    </div>

                    {{-- Ngành nghề & Kỹ năng --}}
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="text-muted small mb-2">Ngành nghề</div>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse ($job->industries as $industry)
                                <span
                                    class="badge bg-label-info">{{ $industry->ten_nganh ?? $industry->name ?? ('#' . $industry->id) }}</span>
                                @empty
                                <span class="text-muted small">—</span>
                                @endforelse
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="text-muted small mb-2">Kỹ năng yêu cầu</div>
                            <div class="d-flex flex-wrap gap-1">
                                @forelse ($job->skills as $skill)
                                <span
                                    class="badge bg-label-secondary">{{ $skill->ten_ky_nang ?? $skill->name ?? ('#' . $skill->id) }}</span>
                                @empty
                                <span class="text-muted small">—</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mô tả, Yêu cầu, Quyền lợi --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-file-blank text-primary me-1"></i>Nội dung tuyển dụng</h6>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-2">Mô tả công việc</h6>
                        <div class="job-rich-content">
                            {!! $job->mo_ta_cong_viec ?: '<p class="text-muted small">Chưa có nội dung.</p>' !!}
                        </div>
                    </div>

                    @if ($job->yeu_cau_ung_vien)
                    <hr class="my-3">
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-2">Yêu cầu ứng viên</h6>
                        <div class="job-rich-content">{!! $job->yeu_cau_ung_vien !!}</div>
                    </div>
                    @endif

                    @if ($job->quyen_loi)
                    <hr class="my-3">
                    <div>
                        <h6 class="fw-bold text-primary mb-2">Quyền lợi</h6>
                        <div class="job-rich-content">{!! $job->quyen_loi !!}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: HIỆU QUẢ, QUYỀN LỢI GÓI & THÔNG TIN QUẢN TRỊ --}}
        <div class="col-lg-4">
            {{-- Hiệu quả tin tuyển dụng --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-bar-chart-alt-2 text-primary me-1"></i>Hiệu quả tuyển dụng
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center mb-3">
                        <div class="col-6">
                            <div class="p-3 rounded bg-light">
                                <div class="fs-4 fw-bold text-primary">{{ number_format($job->luot_xem ?? 0) }}</div>
                                <div class="small text-muted">Lượt xem</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 rounded bg-light">
                                <div class="fs-4 fw-bold text-success">
                                    {{ number_format($job->applications_count ?? $job->luot_ung_tuyen ?? 0) }}</div>
                                <div class="small text-muted">Hồ sơ ứng tuyển</div>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('employer.applications.index', ['job_id' => $job->id]) }}"
                        class="btn btn-outline-primary btn-sm w-100">
                        <i class="bx bx-group me-1"></i> Xem danh sách ứng viên của tin này
                    </a>
                </div>
            </div>

            {{-- Gói dịch vụ & Kích hoạt quyền lợi --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bx bx-rocket text-warning me-1"></i>Quyền lợi &amp; Đẩy tin</h6>
                    <a href="{{ route('employer.jobs.promotions') }}" class="small">Quản lý tất cả</a>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush small mb-3">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Đơn gói áp dụng</span>
                            <strong>{{ $job->companyOrder?->ma_giao_dich ?? 'Chưa gắn gói' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Quyền xem Full CV</span>
                            @if ($job->quyen_xem_cv_day_du)
                            <span class="badge bg-label-success">Đã mở khóa</span>
                            @else
                            <span class="badge bg-label-secondary">Đang ẩn</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tin Ưu tiên</span>
                            <span>{{ $isUrgent ? 'Đến ' . $job->urgent_until->format('d/m/Y') : 'Chưa bật' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tin Hot</span>
                            <span>{{ $isHot ? 'Đến ' . $job->hot_until->format('d/m/Y') : 'Chưa bật' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Đẩy tin gần nhất</span>
                            <span>{{ $job->pushed_at?->format('d/m/Y H:i') ?? 'Chưa đẩy' }}</span>
                        </li>
                    </ul>

                    @if (!in_array($job->trang_thai, ['nhap', 'tu_choi'], true))
                    <div class="d-grid gap-2">
                        @if (!$job->quyen_xem_cv_day_du)
                        <form method="POST" action="{{ route('employer.jobs.unlock-full-cv', $job) }}"
                            onsubmit="return confirm('Trừ 1 lượt Full CV (theo tin) để mở khóa toàn bộ SĐT, Email và CV của tin này?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-success w-100"
                                @disabled(($quotaSummary['full_cv_remaining'] ?? 0) <=0)>
                                <i class="bx bx-lock-open me-1"></i>
                                Mở khóa Full CV (Còn {{ $quotaSummary['full_cv_remaining'] ?? 0 }})
                            </button>
                        </form>
                        @endif

                        @if ($canBoostStatus)
                        <form method="POST" action="{{ route('employer.jobs.boost', $job) }}"
                            onsubmit="return confirm('Trừ 1 lượt Tin Ưu tiên để gắn nhãn Tuyển gấp &amp; đẩy tin lên đầu?');">
                            @csrf
                            <input type="hidden" name="boost_type" value="priority">
                            <button type="submit" class="btn btn-sm btn-outline-warning w-100" @disabled($isUrgent ||
                                ($quotaSummary['priority_remaining'] ?? 0) <=0)>
                                <i class="bx bx-up-arrow-circle me-1"></i>
                                {{ $isUrgent ? 'Đang bật Tin Ưu tiên' : 'Gắn Tin Ưu tiên (Còn ' . ($quotaSummary['priority_remaining'] ?? 0) . ')' }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('employer.jobs.boost', $job) }}"
                            onsubmit="return confirm('Trừ 1 lượt Tin Hot để gắn huy hiệu Hot &amp; đẩy tin lên đầu?');">
                            @csrf
                            <input type="hidden" name="boost_type" value="hot">
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100" @disabled($isHot ||
                                ($quotaSummary['hot_remaining'] ?? 0) <=0)>
                                <i class="bx bxs-hot me-1"></i>
                                {{ $isHot ? 'Đang bật Tin Hot' : 'Gắn Tin Hot (Còn ' . ($quotaSummary['hot_remaining'] ?? 0) . ')' }}
                            </button>
                        </form>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Thông tin hệ thống --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-history text-secondary me-1"></i>Thông tin quản trị</h6>
                </div>
                <div class="card-body small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Người đăng</span>
                        <strong>{{ $job->employer?->ho_ten ?? '—' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Ngày duyệt đăng</span>
                        <span>{{ $job->ngay_dang?->format('d/m/Y H:i') ?? 'Chưa duyệt' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Ngày tạo</span>
                        <span>{{ $job->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Cập nhật lần cuối</span>
                        <span>{{ $job->updated_at?->format('d/m/Y H:i') ?? '—' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection