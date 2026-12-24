@extends('layouts.contentNavbarLayout')

@section('title', 'Tải danh sách & CV ứng viên')

@section('content')
@php
$statuses = \App\Models\Application::STATUSES;
$statusDots = [
'da_nop' => 'bg-secondary',
'dang_xem_xet' => 'bg-info',
'phu_hop' => 'bg-primary',
'moi_phong_van' => 'bg-warning',
'da_tuyen' => 'bg-success',
'tu_choi' => 'bg-danger',
];
$fullCvCount = $companyJobs->where('quyen_xem_cv_day_du', true)->count();
@endphp

<style>
.export-toolbar-card {
    border: 1px solid #e7e9ed;
    border-radius: 0.75rem;
    background: #fff;
}

/* Chip lọc trạng thái không cần ô vuông checkbox */
.status-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    padding: 0.35rem 0.85rem;
    font-size: 0.82rem;
    font-weight: 500;
    color: #566a7f;
    background: #f8f9fb;
    border: 1px solid #e1e4e8;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
}

.status-chip:hover {
    background: #f0f2f6;
    border-color: #cbd2d9;
}

.btn-check:checked+.status-chip {
    background: #eef0ff;
    border-color: #696cff;
    color: #696cff;
    font-weight: 600;
    box-shadow: 0 2px 6px rgba(105, 108, 255, 0.14);
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

/* Khu vực 2 cột Master - Detail */
.export-panel {
    border: 1px solid #e7e9ed;
    border-radius: 0.75rem;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    height: 66vh;
    min-height: 520px;
    background: #fff;
}

.export-scroll-pane {
    flex: 1 1 auto;
    overflow-y: auto;
}

.export-job-item {
    cursor: pointer;
    border: 0;
    border-bottom: 1px solid #f0f2f5;
    border-left: 3px solid transparent;
    padding: 0.9rem 1rem;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}

.export-job-item:hover {
    background-color: #f8f9fc;
}

.export-job-item.is-active {
    background-color: #f2f3ff;
    border-left-color: #696cff;
}

.export-job-item.is-active .job-arrow {
    color: #696cff !important;
    transform: translateX(2px);
}

.job-arrow {
    transition: transform 0.15s ease, color 0.15s ease;
}

.export-app-row {
    cursor: pointer;
    transition: background-color 0.12s ease;
}

.export-app-row:hover {
    background-color: #f8f9ff !important;
}

.export-empty-state {
    height: 100%;
    min-height: 360px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 2rem;
}

.export-empty-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #f2f3ff;
    color: #696cff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.85rem;
    margin-bottom: 1rem;
}

.btn-export-disabled:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    filter: grayscale(25%);
}

/* Thẻ từng ứng viên ở cột phải */
.app-row-card {
    position: relative;
    border: 1px solid #e7e7e8;
    border-left-width: 4px;
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 10px;
    transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
}

.app-row-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(67, 89, 113, 0.08);
}

/* Trạng thái ĐÃ MỞ KHÓA (Tin Full hoặc đã mua mở khóa lẻ) */
.app-row-card.is-unlocked {
    background: #ffffff;
    border-left-color: #71dd37;
}

.app-row-card.is-unlocked:hover {
    border-color: #c7f0b2;
    border-left-color: #56c21f;
}

/* Trạng thái BỊ KHÓA */
.app-row-card.is-locked {
    background: repeating-linear-gradient(-45deg,
            #fafbfc,
            #fafbfc 10px,
            #f4f5f7 10px,
            #f4f5f7 20px);
    border-style: dashed;
    border-left-style: solid;
    border-left-color: #ffab00;
}

.app-row-card.is-locked .app-avatar-img {
    filter: grayscale(40%);
    opacity: 0.85;
}

.export-app-row {
    cursor: pointer;
    transition: background-color 0.15s ease;
}

/* Thanh màu bên mép trái từng dòng */
.export-app-row.is-unlocked td:first-child {
    box-shadow: inset 4px 0 0 #71dd37;
}

.export-app-row.is-locked {
    background-color: #fafbfc;
}

.export-app-row.is-locked td:first-child {
    box-shadow: inset 4px 0 0 #ffab00;
}

.export-app-row.is-locked .app-avatar-img {
    filter: grayscale(45%);
    opacity: 0.82;
}

/* Huy hiệu khóa nhỏ gắn ở góc dưới phải Avatar */
.app-avatar-wrap {
    position: relative;
    width: 38px;
    height: 38px;
    flex-shrink: 0;
}

.app-avatar-img {
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #ffffff;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.08);
}

.app-lock-dot {
    position: absolute;
    right: -2px;
    bottom: -2px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    color: #ffffff;
    border: 2px solid #ffffff;
}

.app-lock-dot.unlocked {
    background: #71dd37;
}

.app-lock-dot.locked {
    background: #ffab00;
}
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tải danh sách &amp; CV ứng viên</h4>
            <p class="text-muted small mb-0">
                Chọn 1 hoặc nhiều tin tuyển dụng ở cột trái để xuất hàng loạt, hoặc chọn lẻ ứng viên ở cột phải.
            </p>
        </div>
        <a href="{{ route('employer.applications.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-arrow-back me-1"></i> Về danh sách ứng viên
        </a>
    </div>

    {{-- Thông báo Flash & Lỗi validate --}}
    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert" style="white-space: pre-line;">
        <strong>Không thể thực hiện:</strong><br>{{ implode("\n", $errors->all()) }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- THANH CÔNG CỤ: LỌC TRẠNG THÁI + NÚT XUẤT HÀNG LOẠT --}}
    <div class="export-toolbar-card shadow-sm mb-4">
        {{-- Hàng 1: Chip lọc trạng thái --}}
        <div class="p-3 border-bottom d-flex flex-wrap align-items-center gap-2">
            <span class="small fw-semibold text-muted me-1 d-inline-flex align-items-center">
                <i class="bx bx-filter-alt me-1 fs-6"></i>Trạng thái hồ sơ:
            </span>

            @foreach ($statuses as $code => $meta)
            <input type="checkbox" class="btn-check status-filter-cb" id="status_chip_{{ $code }}" value="{{ $code }}"
                autocomplete="off">
            <label class="status-chip" for="status_chip_{{ $code }}">
                <span class="status-dot {{ $statusDots[$code] ?? 'bg-secondary' }}"></span>
                <span>{{ $meta['label'] }}</span>
            </label>
            @endforeach

            <button type="button" id="btnClearStatuses"
                class="btn btn-sm btn-link text-danger text-decoration-none px-2 d-none">
                <i class="bx bx-x"></i> Bỏ lọc
            </button>
        </div>

        {{-- Hàng 2: Điều khiển xuất file theo tin đã chọn --}}
        <div class="px-3 py-2 bg-lighter d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="badge bg-label-primary px-3 py-2 rounded-pill" id="selectedJobsCounter">
                    <i class="bx bx-check-square me-1"></i>Đã chọn 0 tin
                </span>
                @if ($fullCvCount > 0)
                <button type="button" id="btnSelectFullCvJobs" class="btn btn-xs btn-outline-success">
                    <i class="bx bx-check-double me-1"></i>Chọn nhanh {{ $fullCvCount }} tin Full CV
                </button>
                @endif
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="button" id="btnExportJobsExcel" class="btn btn-sm btn-success btn-export-disabled"
                    disabled>
                    <i class="bx bxs-spreadsheet me-1"></i> Xuất Excel theo tin
                </button>
                <button type="button" id="btnExportJobsCv" class="btn btn-sm btn-primary btn-export-disabled" disabled>
                    <i class="bx bxs-file-archive me-1"></i> Tải ZIP CV theo tin
                </button>
            </div>
        </div>
    </div>

    {{-- BỐ CỤC 2 CỘT (MASTER - DETAIL) --}}
    <div class="row g-4">
        {{-- CỘT TRÁI: DANH SÁCH TIN TUYỂN DỤNG --}}
        <div class="col-lg-5">
            <div class="export-panel shadow-sm">
                <div class="p-3 border-bottom bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="checkAllJobs">
                            <label class="form-check-label fw-bold text-heading" for="checkAllJobs">
                                Tin tuyển dụng ({{ $companyJobs->count() }})
                            </label>
                        </div>
                        <span class="badge bg-label-secondary fw-normal">Ưu tiên Full CV</span>
                    </div>

                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-lighter border-end-0 text-muted">
                            <i class="bx bx-search"></i>
                        </span>
                        <input type="text" id="jobSearchInput" class="form-control bg-lighter border-start-0"
                            placeholder="Tìm nhanh tiêu đề tin tuyển dụng...">
                    </div>
                </div>

                <div class="list-group list-group-flush export-scroll-pane" id="jobListContainer">
                    @forelse ($companyJobs as $job)
                    <div class="list-group-item export-job-item" data-job-id="{{ $job->id }}"
                        data-title="{{ mb_strtolower($job->tieu_de) }}"
                        data-fetch-url="{{ route('employer.applications.by-job', $job) }}">
                        <div class="d-flex align-items-start gap-2">
                            <input class="form-check-input mt-1 job-select-cb" type="checkbox" value="{{ $job->id }}"
                                data-full="{{ $job->quyen_xem_cv_day_du ? '1' : '0' }}"
                                onclick="event.stopPropagation()">

                            <div class="flex-grow-1 overflow-hidden">
                                <div class="fw-semibold text-heading text-truncate mb-1" title="{{ $job->tieu_de }}">
                                    {{ $job->tieu_de }}
                                </div>
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                    @if ($job->quyen_xem_cv_day_du)
                                    <span class="badge bg-label-success">
                                        <i class="bx bx-lock-open-alt me-1"></i>Xem Full CV
                                    </span>
                                    @else
                                    <span class="badge bg-label-warning">
                                        <i class="bx bx-lock-alt me-1"></i>Đã khóa liên hệ
                                    </span>
                                    @endif
                                    <small class="text-muted fw-medium">
                                        <i class="bx bx-group me-1"></i>{{ $job->applications_count }} ứng viên
                                    </small>
                                </div>
                            </div>

                            <i class="bx bx-chevron-right text-muted mt-1 job-arrow"></i>
                        </div>
                    </div>
                    @empty
                    <div class="export-empty-state">
                        <div class="export-empty-icon"><i class="bx bx-briefcase"></i></div>
                        <div class="fw-semibold mb-1">Chưa có tin tuyển dụng</div>
                        <div class="small text-muted">Công ty của bạn chưa có tin tuyển dụng nào để xuất dữ liệu.</div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: DANH SÁCH ỨNG VIÊN CỦA TIN ĐANG CHỌN --}}
        <div class="col-lg-7">
            <div class="export-panel shadow-sm">
                <div class="p-3 border-bottom bg-white">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="overflow-hidden">
                            <h6 class="fw-bold text-heading mb-1 text-truncate" id="activeJobTitle">
                                Danh sách ứng viên
                            </h6>
                            <div class="small text-muted" id="activeJobSub">
                                Chọn một tin ở cột trái để xem và tải lẻ hồ sơ ứng viên.
                            </div>
                        </div>

                        {{-- Thanh xuất lẻ khi tick ứng viên ở cột phải --}}
                        <div class="d-none align-items-center gap-2 bg-lighter px-2 py-1 rounded border"
                            id="individualExportBar">
                            <span class="badge bg-primary" id="selectedAppsCounter">0</span>
                            <button type="button" id="btnExportAppsExcel" class="btn btn-xs btn-success">
                                <i class="bx bxs-spreadsheet me-1"></i>Excel lẻ
                            </button>
                            <button type="button" id="btnExportAppsCv" class="btn btn-xs btn-primary">
                                <i class="bx bxs-file-archive me-1"></i>ZIP CV lẻ
                            </button>
                        </div>
                    </div>
                </div>

                <div class="export-scroll-pane" id="applicationsPane">
                    <div class="export-empty-state">
                        <div class="export-empty-icon">
                            <i class="bx bx-pointer"></i>
                        </div>
                        <div class="fw-semibold text-heading mb-1">Chọn một tin tuyển dụng</div>
                        <div class="small text-muted" style="max-width: 300px;">
                            Bấm vào một tin tuyển dụng ở cột bên trái để xem danh sách ứng viên và mở popup chi tiết.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Form ẩn truyền cấu hình route & CSRF qua data-* (Cách 1 - không lỗi lint VS Code) --}}
<form id="hiddenDownloadForm" method="POST" class="d-none"
    data-precheck="{{ route('employer.applications.export.precheck') }}"
    data-export-list="{{ route('employer.applications.export.list') }}"
    data-export-cvs="{{ route('employer.applications.export.cvs') }}" data-csrf="{{ csrf_token() }}">
    @csrf
    <div id="hiddenDownloadInputs"></div>
</form>

{{-- MODAL 1: XÁC NHẬN TRƯỚC KHI TẢI (PRE-CHECK FULL VS KHÓA) --}}
<div class="modal fade" id="precheckModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold" id="precheckModalTitle">Xác nhận tải xuống</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="precheckModalBody"></div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-primary d-none" id="btnConfirmDownload">
                    <i class="bx bx-download me-1"></i> Xác nhận tải xuống
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL 2: POPUP CHI TIẾT ỨNG VIÊN --}}
<div class="modal fade" id="candidatePopupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Chi tiết hồ sơ ứng viên</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="candidatePopupBody">
                <div class="text-center py-4 text-muted">Đang tải thông tin...</div>
            </div>
            <div class="modal-footer border-top justify-content-between">
                <a href="#" id="popupCvBtn" target="_blank" class="btn btn-outline-primary d-none">
                    <i class="bx bxs-file-pdf me-1"></i> Xem tệp CV
                </a>
                <div class="ms-auto d-flex gap-2">
                    <a href="#" id="popupFullPageBtn" class="btn btn-primary">
                        <i class="bx bx-link-external me-1"></i> Mở trang xử lý hồ sơ
                    </a>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const exportFormEl = document.getElementById('hiddenDownloadForm');
    const ROUTES = {
        precheck: exportFormEl.dataset.precheck,
        exportList: exportFormEl.dataset.exportList,
        exportCvs: exportFormEl.dataset.exportCvs,
    };
    const CSRF_TOKEN = exportFormEl.dataset.csrf;

    const precheckModal = new bootstrap.Modal(document.getElementById('precheckModal'));
    const popupModal = new bootstrap.Modal(document.getElementById('candidatePopupModal'));

    let activeJobEl = null;
    let pendingPayload = null;
    let pendingTargetUrl = null;

    const escapeHtml = (str) => String(str ?? '')
        .replace(/&/g, '&amp;').replace(/</g, '&lt;')
        .replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');

    const getSelectedStatuses = () =>
        Array.from(document.querySelectorAll('.status-filter-cb:checked')).map(cb => cb.value);

    const getSelectedJobIds = () =>
        Array.from(document.querySelectorAll('.job-select-cb:checked')).map(cb => Number(cb.value));

    const getSelectedAppIds = () =>
        Array.from(document.querySelectorAll('.app-select-cb:checked')).map(cb => Number(cb.value));

    // 1. Đồng bộ nút & bộ đếm
    function syncJobSelectionUI() {
        const ids = getSelectedJobIds();
        const counter = document.getElementById('selectedJobsCounter');
        counter.innerHTML = `<i class="bx bx-check-square me-1"></i>Đã chọn ${ids.length} tin`;
        counter.className = ids.length > 0 ?
            'badge bg-primary px-3 py-2 rounded-pill' :
            'badge bg-label-primary px-3 py-2 rounded-pill';

        document.getElementById('btnExportJobsExcel').disabled = ids.length === 0;
        document.getElementById('btnExportJobsCv').disabled = ids.length === 0;

        const allCbs = document.querySelectorAll('.job-select-cb');
        const checkAllEl = document.getElementById('checkAllJobs');
        if (checkAllEl && allCbs.length > 0) {
            checkAllEl.checked = ids.length === allCbs.length;
            checkAllEl.indeterminate = ids.length > 0 && ids.length < allCbs.length;
        }
    }

    function syncAppSelectionUI() {
        const ids = getSelectedAppIds();
        const bar = document.getElementById('individualExportBar');
        bar.classList.toggle('d-none', ids.length === 0);
        bar.classList.toggle('d-flex', ids.length > 0);
        document.getElementById('selectedAppsCounter').textContent = `${ids.length} ứng viên`;
        const checkedApps = Array.from(document.querySelectorAll('.app-select-cb:checked'));
        const hasLockedApp = checkedApps.some(cb => cb.dataset.unlocked === '0');
        const btnZip = document.getElementById('btnExportAppsCv');

        if (btnZip) {
            btnZip.classList.toggle('btn-primary', !hasLockedApp);
            btnZip.classList.toggle('btn-warning', hasLockedApp);
            btnZip.title = hasLockedApp ?
                'Có hồ sơ chưa mở khóa trong danh sách chọn — bỏ chọn hoặc dùng nút "Chọn đã mở khóa"' :
                'Tải file ZIP CV các ứng viên đã chọn';
        }
    }



    document.getElementById('checkAllJobs')?.addEventListener('change', (e) => {
        document.querySelectorAll('.job-select-cb').forEach(cb => cb.checked = e.target.checked);
        syncJobSelectionUI();
    });

    document.getElementById('btnSelectFullCvJobs')?.addEventListener('click', () => {
        document.querySelectorAll('.job-select-cb').forEach(cb => {
            cb.checked = cb.dataset.full === '1';
        });
        syncJobSelectionUI();
    });

    document.querySelectorAll('.job-select-cb').forEach(cb => {
        cb.addEventListener('change', syncJobSelectionUI);
    });

    // Tìm nhanh tin tuyển dụng ở cột trái
    document.getElementById('jobSearchInput')?.addEventListener('input', (e) => {
        const kw = e.target.value.trim().toLowerCase();
        document.querySelectorAll('.export-job-item').forEach(item => {
            const title = item.dataset.title || '';
            item.classList.toggle('d-none', kw !== '' && !title.includes(kw));
        });
    });

    // 2. Lọc trạng thái
    document.querySelectorAll('.status-filter-cb').forEach(cb => {
        cb.addEventListener('change', () => {
            document.getElementById('btnClearStatuses').classList.toggle('d-none',
                getSelectedStatuses().length === 0);
            if (activeJobEl) loadApplicationsForJob(activeJobEl);
        });
    });

    document.getElementById('btnClearStatuses')?.addEventListener('click', () => {
        document.querySelectorAll('.status-filter-cb').forEach(cb => cb.checked = false);
        document.getElementById('btnClearStatuses').classList.add('d-none');
        if (activeJobEl) loadApplicationsForJob(activeJobEl);
    });

    // 3. Bấm chọn tin bên trái -> nạp ứng viên cột phải
    const jobItems = document.querySelectorAll('.export-job-item');
    jobItems.forEach(item => {
        item.addEventListener('click', () => {
            jobItems.forEach(el => el.classList.remove('is-active'));
            item.classList.add('is-active');
            activeJobEl = item;
            loadApplicationsForJob(item);
        });
    });

    // Tự động nạp sẵn tin đầu tiên khi mở trang cho giao diện sống động
    if (jobItems.length > 0) {
        jobItems[0].click();
    }

    async function loadApplicationsForJob(jobEl) {
        const pane = document.getElementById('applicationsPane');
        pane.innerHTML = `
        <div class="export-empty-state">
            <div class="spinner-border text-primary mb-3" role="status"></div>
            <div class="small text-muted">Đang tải danh sách ứng viên...</div>
        </div>`;

        const params = new URLSearchParams();
        getSelectedStatuses().forEach(st => params.append('statuses[]', st));
        const url = jobEl.dataset.fetchUrl + (params.toString() ? '?' + params.toString() : '');

        try {
            const res = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();

            const apps = data.applications || [];
            const unlockedCount = apps.filter(a => a.can_view_full).length;
            const lockedCount = apps.length - unlockedCount;

            document.getElementById('activeJobTitle').textContent = data.job.tieu_de;

            // Hiển thị rõ trạng thái mở khóa của tin + số hồ sơ mở khóa lẻ + nút chọn nhanh
            if (data.job.can_view_full) {
                document.getElementById('activeJobSub').innerHTML =
                    `<span class="text-success fw-medium"><i class="bx bx-check-shield me-1"></i>Hỗ trợ xem Full CV & tải ZIP CV (${apps.length} hồ sơ)</span>`;
            } else if (unlockedCount > 0) {
                document.getElementById('activeJobSub').innerHTML = `
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge bg-label-success">
                        <i class="bx bx-lock-open-alt me-1"></i>${unlockedCount} đã mở khóa lẻ
                    </span>
                    ${lockedCount > 0 ? `<span class="badge bg-label-warning"><i class="bx bx-lock-alt me-1"></i>${lockedCount} đang khóa</span>` : ''}
                    <button type="button" id="btnSelectUnlockedOnly" class="btn btn-xs btn-outline-success py-0 px-2">
                        <i class="bx bx-check-double me-1"></i>Chọn đã mở khóa
                    </button>
                </div>`;
            } else {
                document.getElementById('activeJobSub').innerHTML =
                    '<span class="text-warning fw-medium"><i class="bx bx-lock-alt me-1"></i>Đã khóa liên hệ — Excel ẩn bằng dấu *, chặn tải ZIP CV</span>';
            }

            if (!apps.length) {
                pane.innerHTML = `
                <div class="export-empty-state">
                    <div class="export-empty-icon"><i class="bx bx-user-x"></i></div>
                    <div class="fw-semibold text-heading mb-1">Không có ứng viên phù hợp</div>
                    <div class="small text-muted">Thử bỏ bớt điều kiện lọc trạng thái hoặc chọn tin khác.</div>
                </div>`;
                syncAppSelectionUI();
                return;
            }

            const rowsHtml = apps.map(app => {
                const isUnlocked = Boolean(app.can_view_full);
                const rowClass = isUnlocked ? 'is-unlocked' : 'is-locked';
                const badgeClass = app.trang_thai_meta?.badge || 'bg-label-secondary';
                const badgeLabel = app.trang_thai_meta?.label || app.trang_thai;

                // Badge nhỏ ngay cạnh tên ứng viên
                let accessBadge = '';
                if (!isUnlocked) {
                    accessBadge =
                        `<span class="badge bg-label-warning ms-1" style="font-size: 10px;"><i class="bx bx-lock-alt me-1"></i>Đang khóa</span>`;
                } else if (!data.job.can_view_full) {
                    accessBadge =
                        `<span class="badge bg-label-success ms-1" style="font-size: 10px;"><i class="bx bx-lock-open-alt me-1"></i>Đã mở lẻ</span>`;
                } else {
                    accessBadge =
                        `<span class="badge bg-label-success ms-1" style="font-size: 10px;"><i class="bx bx-lock-open-alt me-1"></i>Đã mở</span>`;
                }

                return `
                <tr class="export-app-row ${rowClass}" data-popup-url="${escapeHtml(app.popup_url)}" data-unlocked="${isUnlocked ? 1 : 0}">
                    <td style="width: 40px;" class="ps-3" onclick="event.stopPropagation()">
                        <input type="checkbox"
                               class="form-check-input app-select-cb"
                               value="${app.id}"
                               data-unlocked="${isUnlocked ? 1 : 0}">
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="app-avatar-wrap">
                                <img src="${escapeHtml(app.avatar_url)}" class="app-avatar-img rounded-circle object-fit-cover border" width="38" height="38" alt="">
                                <span class="app-lock-dot ${isUnlocked ? 'unlocked' : 'locked'}"
                                      title="${isUnlocked ? 'Đã mở khóa thông tin & CV' : 'Chưa mở khóa thông tin & CV'}">
                                    <i class="bx ${isUnlocked ? 'bx-lock-open-alt' : 'bx-lock-alt'}"></i>
                                </span>
                            </div>
                            <div>
                                <div class="fw-semibold text-heading d-flex flex-wrap align-items-center">
                                    <span>${escapeHtml(app.ho_ten)}</span>
                                    ${accessBadge}
                                </div>
                                <small class="text-muted">${escapeHtml(app.tinh)} • ${escapeHtml(app.kinh_nghiem)}</small>
                            </div>
                        </div>
                    </td>
                    <td class="small fw-medium">${escapeHtml(app.luong)}</td>
                    <td><span class="badge ${escapeHtml(badgeClass)}">${escapeHtml(badgeLabel)}</span></td>
                    <td class="small text-muted text-nowrap">${escapeHtml(app.ngay_ung_tuyen)}</td>
                    <td class="text-end pe-3">
                        <span class="btn btn-xs btn-icon ${isUnlocked ? 'btn-label-primary' : 'btn-label-warning'}"
                              title="${isUnlocked ? 'Xem nhanh hồ sơ đầy đủ' : 'Xem trước hồ sơ (đang khóa liên hệ)'}">
                            <i class="bx ${isUnlocked ? 'bx-show' : 'bx-lock-alt'}"></i>
                        </span>
                    </td>
                </tr>`;
            }).join('');

            pane.innerHTML = `
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th class="ps-3"><input type="checkbox" class="form-check-input" id="checkAllApps"></th>
                            <th>Ứng viên</th>
                            <th>Mức lương</th>
                            <th>Trạng thái</th>
                            <th>Ngày nộp</th>
                            <th class="text-end pe-3"></th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
            </div>`;

            // Chọn tất cả
            document.getElementById('checkAllApps')?.addEventListener('change', (e) => {
                pane.querySelectorAll('.app-select-cb').forEach(cb => cb.checked = e.target
                    .checked);
                syncAppSelectionUI();
            });

            // Chọn nhanh chỉ các ứng viên đã mở khóa (để tải ZIP CV lẻ không bị vướng hồ sơ khóa)
            document.getElementById('btnSelectUnlockedOnly')?.addEventListener('click', () => {
                pane.querySelectorAll('.app-select-cb').forEach(cb => {
                    cb.checked = cb.dataset.unlocked === '1';
                });
                syncAppSelectionUI();
            });

            pane.querySelectorAll('.app-select-cb').forEach(cb => cb.addEventListener('change',
                syncAppSelectionUI));
            pane.querySelectorAll('.export-app-row').forEach(row => {
                row.addEventListener('click', () => openCandidatePopup(row.dataset.popupUrl));
            });

            syncAppSelectionUI();
        } catch (err) {
            pane.innerHTML = `
            <div class="export-empty-state">
                <div class="export-empty-icon text-danger bg-label-danger"><i class="bx bx-error-circle"></i></div>
                <div class="fw-semibold text-danger mb-1">Không thể tải dữ liệu</div>
                <div class="small text-muted">Vui lòng tải lại trang và thử lại.</div>
            </div>`;
        }
    }

    // 4. Mở Popup chi tiết ứng viên
    async function openCandidatePopup(popupUrl) {
        const body = document.getElementById('candidatePopupBody');
        const cvBtn = document.getElementById('popupCvBtn');
        body.innerHTML =
            '<div class="text-center py-5 text-muted"><div class="spinner-border spinner-border-sm text-primary me-2"></div>Đang tải hồ sơ...</div>';
        cvBtn.classList.add('d-none');
        popupModal.show();

        try {
            const res = await fetch(popupUrl, {
                headers: {
                    'Accept': 'application/json'
                }
            });
            const d = await res.json();

            document.getElementById('popupFullPageBtn').href = d.show_url;
            if (d.can_view_full && d.cv_url) {
                cvBtn.href = d.cv_url;
                cvBtn.classList.remove('d-none');
            }

            const lockAlert = !d.can_view_full ?
                `<div class="alert alert-warning small py-2 mb-3"><i class="bx bx-lock-alt me-1"></i>Hồ sơ thuộc tin bị khóa liên hệ. Email, SĐT, địa chỉ chi tiết và CV gốc đã được ẩn.</div>` :
                '';

            const skillsHtml = (d.skills || []).map(s =>
                    `<span class="badge bg-label-primary me-1 mb-1">${escapeHtml(s)}</span>`).join('') ||
                '<span class="text-muted small">Chưa cập nhật</span>';
            const expHtml = (d.experiences || []).map(e => `
                <div class="mb-2 pb-2 border-bottom">
                    <div class="fw-semibold small text-heading">${escapeHtml(e.vi_tri_cong_viec)} — <span class="text-primary">${escapeHtml(e.ten_cong_ty)}</span></div>
                    <div class="text-muted small">${escapeHtml(e.mo_ta_cong_viec || '')}</div>
                </div>`).join('') || '<p class="text-muted small mb-0">Chưa cập nhật kinh nghiệm.</p>';

            body.innerHTML = `
                ${lockAlert}
                <div class="d-flex align-items-center gap-3 mb-3">
                    <img src="${escapeHtml(d.avatar_url)}" class="rounded-circle object-fit-cover border" width="58" height="58" alt="">
                    <div>
                        <h5 class="fw-bold mb-1">${escapeHtml(d.ho_ten)}</h5>
                        <span class="badge ${escapeHtml(d.trang_thai?.badge || 'bg-label-secondary')}">${escapeHtml(d.trang_thai?.label || '')}</span>
                    </div>
                </div>
                <div class="row g-2 mb-3 small bg-lighter border p-3 rounded">
                    <div class="col-md-6"><i class="bx bx-envelope text-primary me-1"></i><strong>Email:</strong> ${escapeHtml(d.email)}</div>
                    <div class="col-md-6"><i class="bx bx-phone text-success me-1"></i><strong>SĐT:</strong> ${escapeHtml(d.phone)}</div>
                    <div class="col-12"><i class="bx bx-map text-info me-1"></i><strong>Địa chỉ:</strong> ${escapeHtml(d.address)}</div>
                </div>
                <h6 class="fw-bold small mb-2">Kỹ năng</h6>
                <div class="mb-3">${skillsHtml}</div>
                <h6 class="fw-bold small mb-2">Thư giới thiệu</h6>
                <p class="small text-muted mb-3 p-2 bg-lighter rounded" style="white-space: pre-line;">${escapeHtml(d.thu_gioi_thieu || 'Không có')}</p>
                <h6 class="fw-bold small mb-2">Kinh nghiệm làm việc</h6>
                <div>${expHtml}</div>
            `;
        } catch (err) {
            body.innerHTML =
                '<div class="text-danger text-center py-4">Không thể tải chi tiết ứng viên.</div>';
        }
    }

    // 5. Pre-check & Tải file
    async function triggerExport(mode, type) {
        const payload = {
            job_ids: mode === 'jobs' ? getSelectedJobIds() : [],
            application_ids: mode === 'apps' ? getSelectedAppIds() : [],
            statuses: getSelectedStatuses(),
            format: 'xlsx',
        };

        const res = await fetch(ROUTES.precheck, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': CSRF_TOKEN,
            },
            body: JSON.stringify(payload),
        });
        const info = await res.json();

        const titleEl = document.getElementById('precheckModalTitle');
        const bodyEl = document.getElementById('precheckModalBody');
        const confirmBtn = document.getElementById('btnConfirmDownload');

        const fullList = (info.full_jobs || []).map(j =>
            `<li class="text-success">${escapeHtml(j.tieu_de)}</li>`).join('');
        const lockedList = (info.locked_jobs || []).map(j =>
            `<li class="text-danger">${escapeHtml(j.tieu_de)}</li>`).join('');

        if (type === 'cv') {
            if (info.locked_jobs && info.locked_jobs.length > 0) {
                titleEl.innerHTML = '<i class="bx bx-block text-danger me-1"></i> Không thể tải CV';
                bodyEl.innerHTML = `
                    <p class="mb-2">Các tin tuyển dụng sau <strong>không được phép tải CV</strong> theo gói hiện tại. Vui lòng bỏ chọn các tin này rồi thử lại:</p>
                    <ul class="mb-0">${lockedList}</ul>`;
                confirmBtn.classList.add('d-none');
                precheckModal.show();
                return;
            }
            submitHiddenDownload(ROUTES.exportCvs, payload);
            return;
        }

        titleEl.innerHTML = '<i class="bx bxs-spreadsheet text-success me-1"></i> Xác nhận xuất Excel';
        bodyEl.innerHTML = `
            ${fullList ? `<div class="mb-3"><div class="fw-semibold text-success mb-1">Tin được xuất đầy đủ thông tin:</div><ul class="small mb-0">${fullList}</ul></div>` : ''}
            ${lockedList ? `<div class="alert alert-warning mb-0"><div class="fw-semibold text-danger mb-1">Tin bị khóa (Email, SĐT, địa chỉ chi tiết &amp; thư giới thiệu sẽ ẩn bằng dấu *):</div><ul class="small mb-0">${lockedList}</ul></div>` : ''}
        `;

        pendingPayload = payload;
        pendingTargetUrl = ROUTES.exportList;
        confirmBtn.classList.remove('d-none');
        precheckModal.show();
    }

    function submitHiddenDownload(actionUrl, payload) {
        const container = document.getElementById('hiddenDownloadInputs');
        exportFormEl.action = actionUrl;
        container.innerHTML = '';

        const appendInput = (name, val) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = name;
            input.value = val;
            container.appendChild(input);
        };

        payload.job_ids.forEach(id => appendInput('job_ids[]', id));
        payload.application_ids.forEach(id => appendInput('application_ids[]', id));
        payload.statuses.forEach(st => appendInput('statuses[]', st));
        appendInput('format', payload.format);

        exportFormEl.submit();
    }

    document.getElementById('btnConfirmDownload')?.addEventListener('click', () => {
        if (pendingTargetUrl && pendingPayload) {
            precheckModal.hide();
            submitHiddenDownload(pendingTargetUrl, pendingPayload);
        }
    });

    document.getElementById('btnExportJobsExcel')?.addEventListener('click', () => triggerExport('jobs',
        'excel'));
    document.getElementById('btnExportJobsCv')?.addEventListener('click', () => triggerExport('jobs', 'cv'));
    document.getElementById('btnExportAppsExcel')?.addEventListener('click', () => triggerExport('apps',
        'excel'));
    document.getElementById('btnExportAppsCv')?.addEventListener('click', () => triggerExport('apps', 'cv'));
});
</script>
@endsection