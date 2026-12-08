@extends('layouts.contentNavbarLayout')

@section('title', 'Liên hệ ứng viên')

@section('content')
@php
$statuses = \App\Models\Application::STATUSES;
@endphp

<style>
.contact-app-item {
    border-left: 3px solid transparent;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}

.contact-app-item:hover {
    background-color: #f8f9fc;
}

.contact-app-item.is-active {
    background-color: #f0f1ff;
    border-left-color: #696cff;
}

.contact-list-scroll {
    max-height: 64vh;
    overflow-y: auto;
}

.tox-tinymce {
    border-radius: 0.5rem !important;
    border-color: #d9dee3 !important;
}
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Liên hệ ứng viên</h4>
            <p class="text-muted small mb-0">
                Chọn ứng viên theo tin tuyển dụng hoặc trạng thái để gửi email mời làm test, phỏng vấn, Offer.
            </p>
        </div>
        <a href="{{ route('employer.applications.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-list-ul me-1"></i> Danh sách hồ sơ
        </a>
    </div>
    <div class="row g-4">
        {{-- ==================== CỘT TRÁI: BỘ LỌC & DANH SÁCH ỨNG VIÊN ==================== --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('employer.applications.contact.index') }}" class="row g-2">
                        <div class="col-12">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm"
                                placeholder="Tìm theo tên ứng viên...">
                        </div>

                        <div class="col-12">
                            <select name="job_id" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Tất cả tin tuyển dụng --</option>
                                @foreach ($companyJobs as $job)
                                <option value="{{ $job->id }}" @selected((string) request('job_id')===(string) $job->
                                    id)>
                                    {{ \Illuminate\Support\Str::limit($job->tieu_de, 42) }}
                                    {{ $job->quyen_xem_cv_day_du ? '(Full CV)' : '(Khóa)' }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-8">
                            <select name="trang_thai" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="">-- Tất cả trạng thái --</option>
                                @foreach ($statuses as $code => $meta)
                                <option value="{{ $code }}" @selected(request('trang_thai')===$code)>
                                    {{ $meta['label'] }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-4 d-flex gap-1">
                            <button type="submit" class="btn btn-sm btn-primary flex-grow-1">
                                <i class="bx bx-search"></i>
                            </button>
                            @if (request()->hasAny(['q', 'job_id', 'trang_thai']))
                            <a href="{{ route('employer.applications.contact.index') }}"
                                class="btn btn-sm btn-outline-secondary" title="Xóa lọc">
                                <i class="bx bx-reset"></i>
                            </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div
                    class="card-header bg-transparent border-bottom py-2 px-3 d-flex justify-content-between align-items-center">
                    <span class="small fw-bold text-heading">Ứng viên ({{ $applications->total() }})</span>
                    <small class="text-muted">Bấm để liên hệ</small>
                </div>

                <div class="list-group list-group-flush contact-list-scroll">
                    @forelse ($applications as $app)
                    @php
                    $isSelected = $selectedApp && $selectedApp->id === $app->id;
                    $st = $statuses[$app->trang_thai] ?? ['label' => $app->trang_thai, 'badge' => 'bg-label-secondary'];
                    $initials = mb_strtoupper(mb_substr($app->candidate?->ho_ten ?? 'U', 0, 1));
                    $selectUrl = route('employer.applications.contact.index', array_merge(
                    request()->only(['q', 'job_id', 'trang_thai', 'page']),
                    ['application_id' => $app->id]
                    ));
                    @endphp
                    <a href="{{ $selectUrl }}"
                        class="list-group-item list-group-item-action contact-app-item py-3 px-3 {{ $isSelected ? 'is-active' : '' }}">
                        <div class="d-flex align-items-start gap-2">
                            @if ($app->candidate?->user?->avatar_url)
                            <img src="{{ $app->candidate->user->avatar_url }}" alt=""
                                class="rounded-circle object-fit-cover flex-shrink-0" width="38" height="38">
                            @else
                            <div class="avatar avatar-sm flex-shrink-0">
                                <span class="avatar-initial rounded-circle bg-label-primary fw-semibold">
                                    {{ $initials }}
                                </span>
                            </div>
                            @endif

                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-center gap-1">
                                    <span class="fw-semibold text-heading text-truncate">
                                        {{ $app->candidate?->ho_ten ?? 'Ứng viên' }}
                                    </span>
                                    @if ($app->canViewFullContact())
                                    <i class="bx bx-lock-open-alt text-success" title="Hỗ trợ Full CV"></i>
                                    @else
                                    <i class="bx bx-lock-alt text-warning" title="Khóa liên hệ"></i>
                                    @endif
                                </div>

                                <div class="small text-muted text-truncate mb-1">
                                    {{ $app->job?->tieu_de }}
                                </div>

                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge {{ $st['badge'] }}" style="font-size: 0.7rem;">
                                        {{ $st['label'] }}
                                    </span>
                                    <small class="text-muted" style="font-size: 0.72rem;">
                                        {{ $app->ngay_ung_tuyen?->format('d/m/Y') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                    @empty
                    <div class="text-center py-5 px-3 text-muted small">
                        <i class="bx bx-user-x fs-2 d-block mb-1 opacity-50"></i>
                        Không tìm thấy ứng viên phù hợp với bộ lọc.
                    </div>
                    @endforelse
                </div>

                @if ($applications->hasPages())
                <div class="card-footer py-2 px-3">
                    {{ $applications->links() }}
                </div>
                @endif
            </div>
        </div>

        {{-- ==================== CỘT PHẢI: KHUNG LIÊN HỆ (EMAIL / CHAT) ==================== --}}
        <div class="col-lg-8">
            @if (!$selectedApp)
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5">
                    <span class="badge bg-label-primary p-3 rounded-circle mb-3">
                        <i class="bx bx-mail-send fs-2"></i>
                    </span>
                    <h6 class="fw-bold mb-1">Chưa chọn ứng viên</h6>
                    <p class="text-muted small mb-0" style="max-width: 320px;">
                        Hãy chọn một ứng viên ở danh sách bên trái để soạn email hoặc nhắn tin liên hệ.
                    </p>
                </div>
            </div>
            @else
            @php
            $selCandidate = $selectedApp->candidate;
            $selStatus = $statuses[$selectedApp->trang_thai] ?? ['label' => $selectedApp->trang_thai, 'badge' =>
            'bg-label-secondary'];
            @endphp

            {{-- Card thông tin ứng viên & 2 nút chế độ liên hệ --}}
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <h5 class="fw-bold mb-0">{{ $selCandidate?->ho_ten ?? 'Ứng viên' }}</h5>
                                <span class="badge {{ $selStatus['badge'] }}">{{ $selStatus['label'] }}</span>
                                @if ($canViewFull)
                                <span class="badge bg-label-success"><i class="bx bx-check-shield me-1"></i>Full
                                    CV</span>
                                @else
                                <span class="badge bg-label-warning"><i class="bx bx-lock-alt me-1"></i>Khóa liên
                                    hệ</span>
                                @endif
                            </div>
                            <div class="small text-muted">
                                Vị trí: <strong class="text-primary">{{ $selectedApp->job?->tieu_de }}</strong>
                                • Email: <span class="fw-medium">{{ $selectedApp->display_email }}</span>
                                • SĐT: <span class="fw-medium">{{ $selectedApp->display_phone }}</span>
                            </div>
                        </div>

                        {{-- 2 nút chuyển kênh liên hệ: Gửi Email & Chat (Sẽ làm sau) --}}
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" id="btnTabEmail" class="btn btn-primary btn-sm">
                                <i class="bx bx-mail-send me-1"></i> Gửi Email
                            </button>
                            <button type="button" id="btnTabChat" class="btn btn-outline-secondary btn-sm">
                                <i class="bx bx-chat me-1"></i> Chat
                                <span class="badge bg-label-secondary ms-1">Sẽ làm sau</span>
                            </button>
                            <a href="{{ route('employer.applications.show', $selectedApp) }}"
                                class="btn btn-icon btn-sm btn-label-secondary" title="Xem chi tiết hồ sơ">
                                <i class="bx bx-link-external"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL 1: FORM GỬI EMAIL (TINYMCE + ĐÍNH KÈM FILE) --}}
            <div id="emailComposerPanel">
                @if (!$canViewFull)
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <span class="badge bg-label-warning p-3 rounded-circle mb-3">
                            <i class="bx bx-lock-alt fs-2"></i>
                        </span>
                        <h5 class="fw-bold mb-2">Tin tuyển dụng đang bị khóa liên hệ</h5>
                        <p class="text-muted small mx-auto mb-3" style="max-width: 440px;">
                            Gói dịch vụ hiện tại của tin tuyển dụng này không hỗ trợ xem thông tin liên hệ hoặc gửi
                            email trực tiếp cho ứng viên.
                        </p>
                        <a href="#" class="btn btn-warning fw-semibold">
                            <i class="bx bx-crown me-1"></i> Nâng cấp gói dịch vụ
                        </a>
                    </div>
                </div>
                @else
                <div class="card border-0 shadow-sm">
                    <div
                        class="card-header bg-transparent border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0">
                            <i class="bx bx-edit text-primary me-1"></i>Soạn email gửi ứng viên
                        </h6>
                        <small class="text-danger fw-medium">
                            * Lưu ý sửa hết các mục màu đỏ [Nhập ...] trước khi gửi
                        </small>
                    </div>

                    <form method="POST" action="{{ route('employer.applications.contact-email', $selectedApp) }}"
                        enctype="multipart/form-data" class="card-body">
                        @csrf

                        {{-- Giữ lại tham số lọc hiện tại khi redirect sau khi gửi --}}
                        @foreach (['q', 'job_id', 'trang_thai', 'page'] as $keepParam)
                        @if (request()->filled($keepParam))
                        <input type="hidden" name="{{ $keepParam }}" value="{{ request($keepParam) }}">
                        @endif
                        @endforeach

                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label for="emailTemplateSelect" class="form-label small fw-semibold">Mẫu email quy
                                    trình tuyển dụng</label>
                                <select id="emailTemplateSelect" name="template_key"
                                    class="form-select @error('template_key') is-invalid @enderror"
                                    data-templates='@json($emailTemplates)'>
                                    @foreach ($emailTemplates as $key => $tpl)
                                    <option value="{{ $key }}" @selected(old('template_key')===$key)>
                                        {{ $tpl['label'] }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('template_key') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-5">
                                <label for="emailTargetStatus" class="form-label small fw-semibold">Cập nhật trạng thái
                                    sau khi gửi</label>
                                <select id="emailTargetStatus" name="target_status"
                                    class="form-select @error('target_status') is-invalid @enderror">
                                    <option value="">-- Giữ nguyên trạng thái --</option>
                                    @foreach ($statuses as $code => $meta)
                                    <option value="{{ $code }}" @selected(old('target_status')===$code)>
                                        {{ $meta['label'] }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('target_status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="emailSubjectInput" class="form-label small fw-semibold">Tiêu đề email</label>
                            <input type="text" id="emailSubjectInput" name="subject"
                                class="form-control @error('subject') is-invalid @enderror" value="{{ old('subject') }}"
                                required>
                            @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="emailBodyEditor" class="form-label small fw-semibold">Nội dung email</label>
                            <textarea id="emailBodyEditor" name="body" rows="11"
                                class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
                            @error('body')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Khu vực đính kèm tệp --}}
                        <div class="mb-4">
                            <label for="emailAttachmentsInput" class="form-label small fw-semibold">
                                <i class="bx bx-paperclip me-1"></i>Đính kèm tệp (Đề test, Thư mời Offer, JD... — tối đa
                                5 tệp, mỗi tệp ≤ 5MB)
                            </label>
                            <input type="file" id="emailAttachmentsInput" name="attachments[]"
                                class="form-control @error('attachments') is-invalid @enderror @error('attachments.*') is-invalid @enderror"
                                multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.zip,.rar,.png,.jpg,.jpeg">
                            <div id="selectedFilesList" class="small text-muted mt-2"></div>
                            @error('attachments') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                            @error('attachments.*') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bx bx-send me-1"></i> Gửi Email cho ứng viên
                            </button>
                        </div>
                    </form>
                </div>
                @endif
            </div>

            {{-- PANEL 2: CHAT TRỰC TIẾP (SẼ LÀM SAU) --}}
            <div id="chatPlaceholderPanel" class="d-none">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <span class="badge bg-label-info p-3 rounded-circle mb-3">
                            <i class="bx bx-message-rounded-dots fs-2"></i>
                        </span>
                        <h5 class="fw-bold mb-2">Tính năng Chat trực tiếp (Sẽ làm sau)</h5>
                        <p class="text-muted small mx-auto mb-3" style="max-width: 420px;">
                            Khung nhắn tin trao đổi nhanh theo thời gian thực giữa Nhà tuyển dụng và Ứng viên sẽ được bổ
                            sung ở giai đoạn tiếp theo. Hiện tại bạn có thể sử dụng kênh <strong>Gửi Email</strong>.
                        </p>
                        <button type="button" id="btnBackToEmailTab" class="btn btn-primary btn-sm">
                            <i class="bx bx-mail-send me-1"></i> Quay lại soạn Email
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

{{-- TinyMCE 6 Community (không hiện cảnh báo API key) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js" referrerpolicy="origin"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // 1. Chuyển đổi giữa nút Gửi Email & Chat (Sẽ làm sau)
    const btnTabEmail = document.getElementById('btnTabEmail');
    const btnTabChat = document.getElementById('btnTabChat');
    const btnBackToEmailTab = document.getElementById('btnBackToEmailTab');
    const emailPanel = document.getElementById('emailComposerPanel');
    const chatPanel = document.getElementById('chatPlaceholderPanel');

    const switchChannel = (channel) => {
        if (!emailPanel || !chatPanel) return;
        const isEmail = channel === 'email';
        emailPanel.classList.toggle('d-none', !isEmail);
        chatPanel.classList.toggle('d-none', isEmail);

        btnTabEmail?.classList.toggle('btn-primary', isEmail);
        btnTabEmail?.classList.toggle('btn-outline-primary', !isEmail);
        btnTabChat?.classList.toggle('btn-primary', !isEmail);
        btnTabChat?.classList.toggle('btn-outline-secondary', isEmail);
    };

    btnTabEmail?.addEventListener('click', () => switchChannel('email'));
    btnTabChat?.addEventListener('click', () => switchChannel('chat'));
    btnBackToEmailTab?.addEventListener('click', () => switchChannel('email'));

    // 2. Hiển thị danh sách tên tệp đính kèm đã chọn
    const fileInput = document.getElementById('emailAttachmentsInput');
    const fileListEl = document.getElementById('selectedFilesList');
    fileInput?.addEventListener('change', () => {
        const files = Array.from(fileInput.files || []);
        if (!files.length) {
            fileListEl.innerHTML = '';
            return;
        }
        fileListEl.innerHTML = files.map(f => {
            const kb = Math.max(1, Math.round(f.size / 1024));
            return `<span class="badge bg-label-secondary me-1 mb-1"><i class="bx bx-file me-1"></i>${f.name} (${kb} KB)</span>`;
        }).join('');
    });

    // 3. Khởi tạo TinyMCE & đổ mẫu Email
    const selectEl = document.getElementById('emailTemplateSelect');
    const subjectEl = document.getElementById('emailSubjectInput');
    const statusEl = document.getElementById('emailTargetStatus');
    const bodyTextarea = document.getElementById('emailBodyEditor');

    if (!selectEl || !bodyTextarea) return;

    const templates = JSON.parse(selectEl.dataset.templates || '{}');

    const applyTemplate = (key) => {
        const tpl = templates[key];
        if (!tpl) return;
        subjectEl.value = tpl.subject || '';
        statusEl.value = tpl.suggest_status || '';

        const editor = window.tinymce?.get('emailBodyEditor');
        if (editor) {
            editor.setContent(tpl.body || '');
        } else {
            bodyTextarea.value = tpl.body || '';
        }
    };

    if (window.tinymce) {
        window.tinymce.init({
            selector: '#emailBodyEditor',
            height: 320,
            menubar: false,
            branding: false,
            statusbar: false,
            plugins: 'lists link',
            toolbar: 'undo redo | blocks | bold italic underline | forecolor backcolor | alignleft aligncenter alignright | bullist numlist | link removeformat',
            content_style: 'body { font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.6; color: #374151; }',
            setup: (editor) => {
                editor.on('init', () => {
                    if (!subjectEl.value && !bodyTextarea.value.trim()) {
                        applyTemplate(selectEl.value);
                    }
                });
                editor.on('change keyup', () => {
                    editor
                        .save(); // Luôn đồng bộ nội dung HTML về textarea gốc trước khi submit
                });
            }
        });
    } else if (!subjectEl.value && !bodyTextarea.value.trim()) {
        applyTemplate(selectEl.value);
    }

    selectEl.addEventListener('change', () => applyTemplate(selectEl.value));
});
</script>
@endsection