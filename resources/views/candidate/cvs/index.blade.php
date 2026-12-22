@extends('layouts.candidate')

@section('title', 'Quản lý CV của tôi')

@push('styles')
<style>
.cv-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #fff;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.cv-card:hover {
    border-color: var(--brand-border);
    box-shadow: 0 10px 24px rgba(56, 69, 81, 0.06);
}

.cv-card.is-default {
    border: 1.5px solid var(--brand);
    background: linear-gradient(180deg, #fafaff 0%, #ffffff 100%);
}

.upload-dropzone {
    border: 2px dashed var(--brand-border);
    border-radius: 1rem;
    background: #fafaff;
    padding: 1.5rem 1rem;
    text-align: center;
    cursor: pointer;
    transition: all 0.15s ease;
}

.upload-dropzone:hover,
.upload-dropzone.is-dragover {
    border-color: var(--brand);
    background: var(--brand-soft);
}

.cv-type-icon {
    width: 48px;
    height: 48px;
    border-radius: 0.85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}
</style>
@endpush

@section('content')
@php
$hasBuilder = \Illuminate\Support\Facades\Route::has('candidate.cv-builder.templates');
@endphp

<section class="py-4 bg-surface">
    <div class="container">
        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Quản lý CV của tôi</h1>
                <p class="small text-muted mb-0">
                    Tải lên CV có sẵn từ máy tính (PDF/DOCX) hoặc tạo mới trực tiếp theo mẫu chuẩn HR
                    ({{ $cvs->count() }}/{{ $maxCvs }} CV).
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('candidate.profile.edit') }}" class="btn btn-pill-outline btn-sm px-3">
                    <i class="bx bx-user me-1"></i>Hồ sơ cá nhân
                </a>
                @if ($hasBuilder)
                <a href="{{ route('candidate.cv-builder.templates') }}" class="btn btn-brand btn-sm rounded-pill px-3">
                    <i class="bx bx-edit me-1"></i>Tạo CV Online theo mẫu
                </a>
                @else
                <button type="button" class="btn btn-brand btn-sm rounded-pill px-3" disabled
                    title="Sẽ mở ở Giai đoạn 4">
                    <i class="bx bx-edit me-1"></i>Tạo CV Online (Sắp ra mắt)
                </button>
                @endif
            </div>
        </div>

        {{-- Thanh trạng thái mở khóa ứng tuyển --}}
        @if ($completion['can_apply'])
        <div
            class="alert alert-success border-0 rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="small">
                <i class="bx bx-check-shield fs-5 align-middle me-1"></i>
                <strong>Hồ sơ đã đủ điều kiện ứng tuyển!</strong> Bạn có thể nộp đơn vào các tin tuyển dụng ngay bây
                giờ.
            </div>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-success btn-sm rounded-pill px-3">
                Tìm việc ngay <i class="bx bx-right-arrow-alt ms-1"></i>
            </a>
        </div>
        @else
        <div
            class="alert alert-warning border-0 rounded-4 shadow-sm d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div class="small">
                <i class="bx bx-info-circle fs-5 align-middle me-1"></i>
                Hồ sơ còn thiếu <strong>{{ count($completion['missing_required']) }} mục bắt buộc</strong> để mở khóa
                ứng tuyển:
                {{ implode(', ', $completion['missing_required']) }}.
            </div>
            <a href="{{ route('candidate.profile.edit') }}" class="btn btn-dark btn-sm rounded-pill px-3">
                Bổ sung hồ sơ
            </a>
        </div>
        @endif

        <div class="row g-4">
            {{-- ==================== CỘT TRÁI: FORM TẢI CV TỪ MÁY TÍNH ==================== --}}
            <div class="col-lg-4">
                <div class="cv-card p-4 sticky-lg-top" style="top: 96px;">
                    <h6 class="fw-bold mb-1">
                        <i class="bx bx-cloud-upload text-brand me-1"></i>Tải CV từ máy tính
                    </h6>
                    <p class="small text-muted mb-3">
                        Hỗ trợ định dạng <strong>PDF, DOC, DOCX</strong> (tối đa 5MB). Khuyên dùng file
                        <strong>PDF</strong> để giữ nguyên bố cục khi HR xem.
                    </p>

                    <form method="POST" action="{{ route('candidate.cvs.upload') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="ten_cv" class="form-label small fw-semibold">
                                Tên CV <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="ten_cv" name="ten_cv" value="{{ old('ten_cv') }}"
                                class="form-control rounded-3 @error('ten_cv') is-invalid @enderror"
                                placeholder="VD: CV PHP Laravel - 2026" required>
                            @error('ten_cv')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">
                                Chọn tệp CV <span class="text-danger">*</span>
                            </label>
                            <label for="cvFileInput" class="upload-dropzone d-block mb-0" id="uploadDropzone">
                                <i class="bx bx-file-blank text-brand fs-1 d-block mb-1"></i>
                                <div class="small fw-semibold text-dark" id="cvFileLabel">
                                    Nhấn để chọn hoặc kéo thả tệp vào đây
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.76rem;">PDF, DOC, DOCX · Tối đa 5MB
                                </div>
                            </label>
                            <input type="file" id="cvFileInput" name="cv_file" accept=".pdf,.doc,.docx"
                                class="d-none @error('cv_file') is-invalid @enderror" required>
                            @error('cv_file')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-2">
                            <input type="hidden" name="cong_khai" value="0">
                            <input class="form-check-input" type="checkbox" name="cong_khai" id="uploadCongKhai"
                                value="1" checked>
                            <label class="form-check-label small" for="uploadCongKhai">
                                Cho phép nhà tuyển dụng tìm kiếm CV này
                            </label>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="is_default" id="uploadDefault"
                                value="1" {{ $cvs->isEmpty() ? 'checked' : '' }}>
                            <label class="form-check-label small" for="uploadDefault">
                                Đặt làm CV mặc định khi ứng tuyển
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-brand rounded-3 py-2"
                                {{ $cvs->count() >= $maxCvs ? 'disabled' : '' }}>
                                <i class="bx bx-upload me-1"></i>Tải CV lên
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- ==================== CỘT PHẢI: DANH SÁCH CV HIỆN CÓ ==================== --}}
            <div class="col-lg-8">
                @forelse ($cvs as $cv)
                @php
                $isUpload = $cv->loai === 'tai_len';
                $isLocked = ($cv->applications_count > 0) || ($cv->cv_views_count > 0);
                $ext = $isUpload && $cv->file_url ? strtoupper(pathinfo($cv->file_url, PATHINFO_EXTENSION)) : 'ONLINE';
                @endphp

                <div class="cv-card p-3 p-md-4 mb-3 {{ $cv->is_default ? 'is-default' : '' }}">
                    <div class="d-flex flex-wrap gap-3 align-items-start justify-content-between">
                        <div class="d-flex gap-3 align-items-start flex-grow-1" style="min-width: 0;">
                            <div
                                class="cv-type-icon {{ $isUpload ? 'bg-danger bg-opacity-10 text-danger' : 'bg-brand-soft text-brand' }}">
                                <i class="bx {{ $isUpload ? 'bxs-file-pdf' : 'bx-layout' }}"></i>
                            </div>

                            <div class="overflow-hidden flex-grow-1" style="min-width: 0;">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h6 class="fw-bold mb-0 text-truncate" title="{{ $cv->ten_cv }}">
                                        {{ $cv->ten_cv }}
                                    </h6>

                                    @if ($cv->is_default)
                                    <span class="badge bg-brand-soft text-brand rounded-pill">
                                        <i class="bx bxs-star me-1"></i>Mặc định
                                    </span>
                                    @endif

                                    <span
                                        class="badge {{ $cv->cong_khai ? 'bg-success bg-opacity-10 text-success' : 'bg-secondary bg-opacity-10 text-secondary' }} rounded-pill">
                                        <i class="bx {{ $cv->cong_khai ? 'bx-globe' : 'bx-lock-alt' }} me-1"></i>
                                        {{ $cv->cong_khai ? 'Công khai' : 'Riêng tư' }}
                                    </span>

                                    <span class="badge bg-surface text-muted rounded-pill fw-normal">
                                        {{ $isUpload ? "Tải lên ({$ext})" : 'Tạo online theo mẫu' }}
                                    </span>
                                </div>

                                <div class="small text-muted d-flex flex-wrap gap-3 mt-1">
                                    <span>
                                        <i class="bx bx-time-five me-1"></i>Cập nhật:
                                        {{ $cv->updated_at?->format('d/m/Y H:i') }}
                                    </span>
                                    <span>
                                        <i class="bx bx-send me-1"></i>Đã nộp: <strong
                                            class="text-dark">{{ $cv->applications_count }}</strong> tin
                                    </span>
                                    <span>
                                        <i class="bx bx-show me-1"></i>HR đã mở xem: <strong
                                            class="text-dark">{{ $cv->cv_views_count }}</strong> lần
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Hàng nút thao tác --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('candidate.cvs.preview', $cv->id) }}"
                                target="{{ $isUpload && $ext === 'PDF' ? '_blank' : '_self' }}"
                                class="btn btn-sm btn-outline-primary rounded-3">
                                <i class="bx bx-show me-1"></i>Xem CV
                            </a>

                            <a href="{{ route('candidate.cvs.download', $cv->id) }}"
                                class="btn btn-sm btn-light rounded-3">
                                <i class="bx bx-download me-1"></i>Tải về
                            </a>

                            @if (! $isUpload && \Illuminate\Support\Facades\Route::has('candidate.cv-builder.edit'))
                            <a href="{{ route('candidate.cv-builder.edit', $cv->id) }}"
                                class="btn btn-sm btn-light text-brand rounded-3">
                                <i class="bx bx-edit-alt me-1"></i>Chỉnh sửa mẫu
                            </a>
                            @endif

                            <button type="button" class="btn btn-sm btn-light rounded-3 btn-rename-cv"
                                data-bs-toggle="modal" data-bs-target="#renameCvModal"
                                data-action="{{ route('candidate.cvs.rename', $cv->id) }}"
                                data-name="{{ $cv->ten_cv }}">
                                <i class="bx bx-rename me-1"></i>Đổi tên
                            </button>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @if (! $cv->is_default)
                            <form method="POST" action="{{ route('candidate.cvs.default', $cv->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-light text-primary rounded-3"
                                    title="Đặt làm CV mặc định">
                                    <i class="bx bx-star me-1"></i>Đặt mặc định
                                </button>
                            </form>
                            @endif

                            <form method="POST" action="{{ route('candidate.cvs.toggle-public', $cv->id) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-light rounded-3">
                                    <i class="bx {{ $cv->cong_khai ? 'bx-hide' : 'bx-show-alt' }} me-1"></i>
                                    {{ $cv->cong_khai ? 'Ẩn CV' : 'Công khai' }}
                                </button>
                            </form>

                            @if ($isLocked)
                            <button type="button" class="btn btn-sm btn-light text-muted rounded-3" disabled
                                title="CV đã dùng ứng tuyển hoặc đã được HR mở xem nên không thể xóa">
                                <i class="bx bx-lock-alt me-1"></i>Không thể xóa
                            </button>
                            @else
                            <form method="POST" action="{{ route('candidate.cvs.destroy', $cv->id) }}"
                                onsubmit="return confirm('Bạn chắc chắn muốn xóa CV này?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light text-danger rounded-3">
                                    <i class="bx bx-trash me-1"></i>Xóa
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="cv-card p-5 text-center">
                    <span
                        class="d-inline-flex align-items-center justify-content-center rounded-4 bg-brand-soft text-brand mb-3"
                        style="width: 64px; height: 64px;">
                        <i class="bx bx-file-blank fs-1"></i>
                    </span>
                    <h5 class="fw-bold mb-1">Bạn chưa có CV nào</h5>
                    <p class="small text-muted mb-0">
                        Hãy tải lên tệp CV từ máy tính ở khung bên trái để hoàn thiện hồ sơ và mở khóa tính năng ứng
                        tuyển.
                    </p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

{{-- Modal Đổi tên CV --}}
<div class="modal fade" id="renameCvModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" id="renameCvForm" action="">
                @csrf
                @method('PATCH')
                <div class="modal-header border-bottom-0 pb-0">
                    <h6 class="modal-title fw-bold">Đổi tên CV</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label for="renameCvInput" class="form-label small fw-semibold">Tên mới</label>
                    <input type="text" id="renameCvInput" name="ten_cv" class="form-control rounded-3" maxlength="150"
                        required>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light rounded-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-brand rounded-3 px-3">Lưu tên mới</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// 1. Tự điền tên CV gợi ý & hiển thị tên tệp khi chọn / kéo-thả file
const cvFileInput = document.getElementById('cvFileInput');
const cvFileLabel = document.getElementById('cvFileLabel');
const tenCvInput = document.getElementById('ten_cv');
const dropzone = document.getElementById('uploadDropzone');

function handleSelectedFile(file) {
    if (!file) return;
    const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
    cvFileLabel.textContent = file.name + ' (' + sizeMb + ' MB)';
    if (tenCvInput && !tenCvInput.value.trim()) {
        tenCvInput.value = file.name.replace(/\.[^/.]+$/, '');
    }
}

if (cvFileInput) {
    cvFileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) handleSelectedFile(this.files[0]);
    });
}

if (dropzone && cvFileInput) {
    ['dragenter', 'dragover'].forEach(evt => {
        dropzone.addEventListener(evt, e => {
            e.preventDefault();
            dropzone.classList.add('is-dragover');
        });
    });
    ['dragleave', 'drop'].forEach(evt => {
        dropzone.addEventListener(evt, e => {
            e.preventDefault();
            dropzone.classList.remove('is-dragover');
        });
    });
    dropzone.addEventListener('drop', e => {
        const files = e.dataTransfer.files;
        if (files && files.length > 0) {
            cvFileInput.files = files;
            handleSelectedFile(files[0]);
        }
    });
}

// 2. Modal đổi tên CV
const renameForm = document.getElementById('renameCvForm');
const renameInput = document.getElementById('renameCvInput');
document.querySelectorAll('.btn-rename-cv').forEach(btn => {
    btn.addEventListener('click', function() {
        if (renameForm) renameForm.action = this.dataset.action || '';
        if (renameInput) renameInput.value = this.dataset.name || '';
    });
});
</script>
@endpush