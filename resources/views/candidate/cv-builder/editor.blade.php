@extends('layouts.candidate')

@section('title', $mode === 'edit' ? 'Chỉnh sửa CV: ' . $tenCv : 'Tạo CV Online mới')

@push('styles')
@include('candidate.cv-builder.partials.cv-styles')
<style>
.builder-toolbar {
    background: #ffffff;
    border-bottom: 1px solid #eceef1;
    position: sticky;
    top: 0;
    z-index: 1020;
}

.builder-swatch {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 1.5px #cbd5e1;
    padding: 0;
    cursor: pointer;
    transition: transform 0.15s ease;
}

.builder-swatch:hover {
    transform: scale(1.12);
}

.builder-swatch.is-active {
    box-shadow: 0 0 0 2px #0f172a;
    transform: scale(1.12);
}

.builder-editor-col {
    max-height: calc(100vh - 150px);
    overflow-y: auto;
    padding-right: 4px;
}

.builder-section-card {
    border: 1px solid #e5e7eb;
    border-radius: 0.9rem;
    background: #ffffff;
    margin-bottom: 1rem;
    overflow: hidden;
}

.builder-section-card.is-disabled {
    opacity: 0.65;
    background: #f9fafb;
}

.builder-section-head {
    background: #f8fafc;
    padding: 0.75rem 1rem;
    border-bottom: 1px solid #eef0f4;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
}

.builder-item-box {
    border: 1px solid #eef0f4;
    border-radius: 0.75rem;
    background: #fcfcfd;
    padding: 0.85rem;
    margin-bottom: 0.75rem;
}

.builder-preview-shell {
    background: #e5e7eb;
    border-radius: 1rem;
    border: 1px solid #d1d5db;
    height: calc(100vh - 150px);
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.builder-preview-bar {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.55rem 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    flex-shrink: 0;
}

.builder-preview-scroll {
    flex: 1;
    overflow: auto;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.builder-preview-frame {
    transform-origin: top center;
    box-shadow: 0 14px 36px rgba(15, 23, 42, 0.18);
    transition: transform 0.15s ease;
}

.modal-cv-stage {
    background: #e5e7eb;
    padding: 20px;
    display: flex;
    justify-content: center;
    overflow-x: auto;
}

@media (max-width: 991.98px) {

    .builder-editor-col,
    .builder-preview-shell {
        max-height: none;
        height: auto;
    }

    .builder-preview-scroll {
        min-height: 520px;
    }
}
</style>
@endpush

@section('content')
<form method="POST" id="cvBuilderForm" enctype="multipart/form-data"
    action="{{ $mode === 'edit' ? route('candidate.cv-builder.update', $cv->id) : route('candidate.cv-builder.store') }}">
    @csrf
    @if ($mode === 'edit')
    @method('PUT')
    @endif

    <input type="hidden" name="payload_json" id="payloadJsonInput" value="">
    <input type="hidden" name="after_save" id="afterSaveInput" value="edit">
    <input type="file" name="generated_pdf" id="generatedPdfInput" class="d-none" accept="application/pdf">

    {{-- ==================== THANH CÔNG CỤ TRÊN CÙNG (KIỂU TOPCV) ==================== --}}
    <div class="builder-toolbar py-2 shadow-sm">
        <div class="container-fluid px-3 px-lg-4">
            {{-- Hàng 1: Tên CV & Hành động chính --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-2 border-bottom">
                <div class="d-flex align-items-center gap-2 flex-grow-1" style="min-width: 240px; max-width: 480px;">
                    <a href="{{ route('candidate.cvs.index') }}" class="btn btn-sm btn-light rounded-3"
                        title="Quay lại Quản lý CV">
                        <i class="bx bx-arrow-back"></i>
                    </a>
                    <input type="text" name="ten_cv" id="tenCvInput" value="{{ $tenCv }}" maxlength="150"
                        class="form-control form-control-sm fw-semibold rounded-3 @error('ten_cv') is-invalid @enderror"
                        placeholder="Đặt tên gợi nhớ cho CV..." required>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="form-check form-switch small mb-0 me-1">
                        <input type="hidden" name="cong_khai" value="0">
                        <input class="form-check-input" type="checkbox" name="cong_khai" id="chkCongKhai" value="1"
                            @checked($congKhai)>
                        <label class="form-check-label text-muted" for="chkCongKhai">Công khai</label>
                    </div>

                    <div class="form-check form-switch small mb-0 me-2">
                        <input class="form-check-input" type="checkbox" name="is_default" id="chkIsDefault" value="1"
                            @checked($isDefault)>
                        <label class="form-check-label text-muted" for="chkIsDefault">Mặc định</label>
                    </div>

                    <button type="button" id="btnAutoFillProfile" class="btn btn-sm btn-outline-secondary rounded-3"
                        title="Đổ dữ liệu từ Hồ sơ cá nhân vào CV">
                        <i class="bx bx-sync me-1"></i>Tự điền từ Hồ sơ
                    </button>

                    <button type="button" id="btnOpenFullPreview" class="btn btn-sm btn-outline-primary rounded-3">
                        <i class="bx bx-fullscreen me-1"></i>Xem trước
                    </button>

                    <button type="submit" data-after-save="edit"
                        class="btn btn-sm btn-brand rounded-3 px-3 btn-save-cv">
                        <i class="bx bx-save me-1"></i>Lưu CV
                    </button>

                    <button type="button" id="btnCompleteCv" class="btn btn-sm btn-success rounded-3 px-3 fw-semibold">
                        <i class="bx bx-check-circle me-1"></i>Hoàn thành
                    </button>
                </div>
            </div>

            {{-- Hàng 2: Tùy chỉnh Mẫu, Ngôn ngữ VI/EN, Màu, Font, Cỡ chữ, Giãn dòng, Avatar/Icon --}}
            <div class="d-flex flex-wrap align-items-center gap-3 pt-2 small">
                {{-- Đổi 6 mẫu --}}
                <div class="d-flex align-items-center gap-1">
                    <span class="text-muted fw-semibold">Mẫu:</span>
                    <select id="ctrlTemplate" class="form-select form-select-sm rounded-3" style="width: auto;">
                        @foreach ($templates as $tpl)
                        <option value="{{ $tpl['key'] }}">{{ $tpl['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Ngôn ngữ VI / EN --}}
                <div class="btn-group btn-group-sm" role="group" aria-label="Ngôn ngữ CV">
                    <button type="button" class="btn btn-outline-primary ctrl-lang-btn" data-lang="vi">VI</button>
                    <button type="button" class="btn btn-outline-primary ctrl-lang-btn" data-lang="en">EN</button>
                </div>

                {{-- Bảng màu & chọn màu tự do --}}
                <div class="d-flex align-items-center gap-1">
                    <span class="text-muted fw-semibold me-1">Màu:</span>
                    @foreach ($colors as $hex => $label)
                    <button type="button" class="builder-swatch ctrl-color-swatch" @style(['background-color: ' . $hex])
    data-color="{{ $hex }}"
    title="{{ $label }}">
</button>
                    @endforeach
                    <input type="color" id="ctrlCustomColor"
                        class="form-control form-control-color form-control-sm p-0 border-0 ms-1"
                        style="width: 24px; height: 24px;" title="Chọn màu tùy chỉnh">
                </div>

                {{-- Font chữ --}}
                <div class="d-flex align-items-center gap-1">
                    <span class="text-muted fw-semibold">Font:</span>
                    <select id="ctrlFont" class="form-select form-select-sm rounded-3" style="width: auto;">
                        @foreach ($fonts as $fontKey => $fontInfo)
                        <option value="{{ $fontKey }}">{{ $fontInfo['label'] }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Cỡ chữ --}}
                <div class="d-flex align-items-center gap-1">
                    <span class="text-muted fw-semibold">Cỡ:</span>
                    <select id="ctrlFontSize" class="form-select form-select-sm rounded-3" style="width: auto;">
                        <option value="11">11px</option>
                        <option value="12">12px</option>
                        <option value="13">13px</option>
                        <option value="14">14px</option>
                        <option value="15">15px</option>
                    </select>
                </div>

                {{-- Giãn dòng --}}
                <div class="d-flex align-items-center gap-1">
                    <span class="text-muted fw-semibold">Giãn dòng:</span>
                    <select id="ctrlLineHeight" class="form-select form-select-sm rounded-3" style="width: auto;">
                        <option value="1.35">Gọn (1.35)</option>
                        <option value="1.5">Vừa (1.5)</option>
                        <option value="1.55">Chuẩn (1.55)</option>
                        <option value="1.7">Thoáng (1.7)</option>
                    </select>
                </div>

                {{-- Bật tắt ảnh & icon --}}
                <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" id="ctrlShowAvatar">
                        <label class="form-check-label text-muted" for="ctrlShowAvatar">Ảnh</label>
                    </div>
                    <div class="form-check form-check-inline mb-0">
                        <input class="form-check-input" type="checkbox" id="ctrlShowIcons">
                        <label class="form-check-label text-muted" for="ctrlShowIcons">Icon</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ==================== KHU VỰC BIÊN TẬP CHIA ĐÔI ==================== --}}
    <div class="container-fluid px-3 px-lg-4 py-3 bg-surface">
        @error(' ten_cv') <div class="alert alert-danger border-0 rounded-3 small py-2 mb-3">{{ $message }}
                </div>
                @enderror

                <div class="row g-3">
                    {{-- CỘT TRÁI: FORM NHẬP LIỆU & QUẢN LÝ MỤC ĐỘNG --}}
                    <div class="col-lg-5 builder-editor-col">
                        {{-- 1. Thông tin cá nhân (Cố định trên đầu) --}}
                        <div class="builder-section-card">
                            <div class="builder-section-head">
                                <span class="fw-bold small text-dark">
                                    <i class="bx bx-user-circle text-brand me-1"></i>Thông tin cá nhân
                                </span>
                                <div class="d-flex align-items-center gap-1">
                                    <label for="cvAvatarFile"
                                        class="btn btn-xs btn-outline-primary py-0 px-2 small mb-0"
                                        style="cursor: pointer;">
                                        <i class="bx bx-camera me-1"></i>Đổi ảnh CV
                                    </label>
                                    <button type="button" id="btnRemoveCvAvatar"
                                        class="btn btn-xs btn-outline-danger py-0 px-2 small">
                                        Gỡ ảnh
                                    </button>
                                    <input type="file" id="cvAvatarFile" accept="image/jpeg,image/png,image/webp"
                                        class="d-none">
                                </div>
                            </div>
                            <div class="p-3">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Họ và tên</label>
                                        <input type="text" class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="full_name" placeholder="Nguyễn Văn A">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Vị trí ứng tuyển</label>
                                        <input type="text" class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="job_title" placeholder="VD: Lập trình viên PHP / Laravel">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Số điện thoại</label>
                                        <input type="text" class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="phone" placeholder="09xxxxxxxx">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Email</label>
                                        <input type="email"
                                            class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="email" placeholder="email@example.com">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Ngày sinh</label>
                                        <input type="text" class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="dob" placeholder="15/08/1999">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-semibold mb-1">Website / GitHub /
                                            LinkedIn</label>
                                        <input type="text" class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="website" placeholder="github.com/username">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label small fw-semibold mb-1">Địa chỉ</label>
                                        <input type="text" class="form-control form-control-sm rounded-3 personal-field"
                                            data-field="address" placeholder="Quận 1, TP. Hồ Chí Minh">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Danh sách các mục động (tự render theo settings.section_order, có Bật/Tắt + Lên/Xuống + Thêm/Xóa) --}}
                        <div id="dynamicSectionsMount"></div>
                    </div>

                    {{-- CỘT PHẢI: LIVE PREVIEW KHỔ A4 --}}
                    <div class="col-lg-7">
                        <div class="builder-preview-shell">
                            <div class="builder-preview-bar">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small fw-semibold text-dark">
                                        <i class="bx bx-show text-brand me-1"></i>Xem trước trực tiếp (Khổ A4)
                                    </span>
                                    <span id="pageCountBadge"
                                        class="badge bg-success bg-opacity-10 text-success rounded-pill">1 trang</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <button type="button" class="btn btn-xs btn-light border zoom-btn"
                                        data-zoom="fit">Tự
                                        vừa</button>
                                    <button type="button" class="btn btn-xs btn-light border zoom-btn"
                                        data-zoom="0.75">75%</button>
                                    <button type="button" class="btn btn-xs btn-light border zoom-btn"
                                        data-zoom="0.9">90%</button>
                                    <button type="button" class="btn btn-xs btn-light border zoom-btn"
                                        data-zoom="1">100%</button>
                                </div>
                            </div>
                            <div class="builder-preview-scroll" id="previewScrollBox">
                                <div class="builder-preview-frame" id="livePreviewMount"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</form>

{{-- ==================== MODAL XEM TRƯỚC TOÀN MÀN HÌNH ==================== --}}
<div class="modal fade" id="fullPreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header bg-white">
                <div>
                    <h6 class="modal-title fw-bold mb-0">Xem trước CV (Kích thước chuẩn A4)</h6>
                    <div class="small text-muted">Bản xem trước khớp 100% với bản xuất PDF</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" id="btnModalCompleteCv" class="btn btn-success btn-sm rounded-pill px-3"><i
                            class="bx bx-check-circle me-1"></i>Hoàn thành</button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0 modal-cv-stage">
                <div id="fullPreviewMount" style="box-shadow: 0 12px 32px rgba(15, 23, 42, 0.2);"></div>
            </div>
        </div>
    </div>
</div>

{{-- Truyền dữ liệu JSON sạch (không gây gạch đỏ cú pháp JS trong VS Code) --}}
<script type="application/json" id="cvInitialPayload">
@json($payload)
</script>
<script type="application/json" id="cvProfileSnapshot">
@json($profileSnapshot)
</script>
<script type="application/json" id="cvLabelsMap">
@json($labelsMap)
</script>
<script type="application/json" id="cvFontsMap">
@json($fonts)
</script>
@endsection


@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@include('candidate.cv-builder.partials.cv-renderer-js')
<script>
(function() {
    const state = JSON.parse(document.getElementById('cvInitialPayload').textContent);
    const profileSnapshot = JSON.parse(document.getElementById('cvProfileSnapshot').textContent);
    const labelsMap = JSON.parse(document.getElementById('cvLabelsMap').textContent);
    const fontsMap = JSON.parse(document.getElementById('cvFontsMap').textContent);

    const SECTION_META = {
        summary: {
            title: 'Mục tiêu nghề nghiệp',
            icon: 'bx-target-lock',
            type: 'text'
        },
        experience: {
            title: 'Kinh nghiệm làm việc',
            icon: 'bx-briefcase',
            type: 'array',
            key: 'experiences'
        },
        education: {
            title: 'Học vấn',
            icon: 'bx-book-open',
            type: 'array',
            key: 'educations'
        },
        projects: {
            title: 'Dự án nổi bật',
            icon: 'bx-code-block',
            type: 'array',
            key: 'projects'
        },
        skills: {
            title: 'Kỹ năng chuyên môn',
            icon: 'bx-slider-alt',
            type: 'array',
            key: 'skills'
        },
        certificates: {
            title: 'Chứng chỉ',
            icon: 'bx-certification',
            type: 'array',
            key: 'certificates'
        },
        activities: {
            title: 'Hoạt động & Giải thưởng',
            icon: 'bx-trophy',
            type: 'array',
            key: 'activities'
        },
    };

    const EMPTY_ITEM_FACTORIES = {
        experiences: () => ({
            position: '',
            company: '',
            period: '',
            desc: ''
        }),
        educations: () => ({
            school: '',
            major: '',
            degree: '',
            period: '',
            desc: ''
        }),
        projects: () => ({
            name: '',
            role: '',
            period: '',
            tech: '',
            desc: ''
        }),
        skills: () => ({
            name: '',
            level: 'trung_binh'
        }),
        certificates: () => ({
            name: '',
            org: '',
            year: ''
        }),
        activities: () => ({
            title: '',
            period: '',
            desc: ''
        }),
    };

    const livePreviewMount = document.getElementById('livePreviewMount');
    const previewScrollBox = document.getElementById('previewScrollBox');
    const dynamicSectionsMount = document.getElementById('dynamicSectionsMount');
    let currentZoom = 'fit';

    function escAttr(str) {
        return String(str ?? '')
            .replace(/&/g, '&')
            .replace(/</g, '<')
            .replace(/>/g, '>')
            .replace(/"/g, '"');
    }

    function applyZoom() {
        if (!livePreviewMount || !previewScrollBox) return;
        let scale = 1;
        if (currentZoom === 'fit') {
            const avail = Math.max(300, previewScrollBox.clientWidth - 44);
            scale = Math.min(1, avail / 794);
        } else {
            scale = Number(currentZoom) || 0.85;
        }
        livePreviewMount.style.transform = `scale(${scale})`;
        // Giữ chiều cao khớp để thanh cuộn dọc không dư khoảng trắng dưới đáy
        const rawHeight = livePreviewMount.scrollHeight || 1123;
        livePreviewMount.style.marginBottom = `${Math.round(rawHeight * (scale - 1))}px`;
    }

    const pageCountBadge = document.getElementById('pageCountBadge');
    const A4_HEIGHT_PX = 1123;

    function updatePageIndicators() {
        const sheet = livePreviewMount?.querySelector('.cv-sheet');
        if (!sheet) return;

        // Xóa các vạch cũ trước khi đo lại
        sheet.querySelectorAll('.cv-page-break-guide').forEach(el => el.remove());

        const totalHeight = sheet.scrollHeight;
        const pages = Math.max(1, Math.ceil((totalHeight - 8) / A4_HEIGHT_PX));

        if (pageCountBadge) {
            if (pages > 1) {
                pageCountBadge.className = 'badge bg-warning text-dark rounded-pill';
                pageCountBadge.textContent = `${pages} trang (vượt 1 trang A4)`;
            } else {
                pageCountBadge.className = 'badge bg-success bg-opacity-10 text-success rounded-pill';
                pageCountBadge.textContent = '1 trang';
            }
        }

        // Vẽ vạch nét đứt đỏ đánh dấu điểm kết thúc từng trang A4
        for (let p = 1; p < pages; p++) {
            const guide = document.createElement('div');
            guide.className = 'cv-page-break-guide';
            guide.style.top = (p * A4_HEIGHT_PX) + 'px';
            guide.innerHTML = `<span class="cv-page-break-label">Hết trang ${p} — Bắt đầu trang ${p + 1}</span>`;
            sheet.appendChild(guide);
        }
    }

    function renderPreview() {
        if (!livePreviewMount || !window.JobNestCvRenderer) return;
        livePreviewMount.innerHTML = window.JobNestCvRenderer.renderSheet(state, labelsMap, fontsMap);
        requestAnimationFrame(() => {
            updatePageIndicators();
            applyZoom();
        });
    }

    // ==================== XỬ LÝ NÚT "HOÀN THÀNH" (TẠO FILE PDF -> GỬI LÊN SERVER) ====================
    const generatedPdfInput = document.getElementById('generatedPdfInput');
    const btnCompleteCv = document.getElementById('btnCompleteCv');
    const btnModalCompleteCv = document.getElementById('btnModalCompleteCv');

    async function completeAndUploadPdf(triggerBtn) {
        const originalHtml = triggerBtn ? triggerBtn.innerHTML : '';
        if (triggerBtn) {
            triggerBtn.disabled = true;
            triggerBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-1"></span>Đang xuất PDF...';
        }

        // Dựng bản CV nguyên kích thước 794px ngoài khung nhìn (không dính transform scale và không có vạch đỏ)
        const offscreen = document.createElement('div');
        offscreen.style.cssText =
            'position:fixed; left:-10000px; top:0; width:794px; background:#ffffff; z-index:-1;';
        offscreen.innerHTML = window.JobNestCvRenderer.renderSheet(state, labelsMap, fontsMap);
        document.body.appendChild(offscreen);

        try {
            if (document.fonts && document.fonts.ready) {
                await document.fonts.ready;
            }

            const sheetEl = offscreen.querySelector('.cv-sheet');
            window.JobNestCvRenderer.applySmartPdfPagination(sheetEl);

            const pdfBlob = await window.html2pdf()
                .set({
                    margin: 0,
                    filename: 'cv.pdf',
                    image: {
                        type: 'jpeg',
                        quality: 0.96
                    },
                    html2canvas: {
                        scale: 2,
                        useCORS: true,
                        logging: false,
                        width: 794,
                        x: 0,
                        y: 0,
                        scrollX: 0,
                        scrollY: 0,
                        onclone: (clonedDoc) => {
                            clonedDoc.body.style.margin = '0';
                            clonedDoc.body.style.padding = '0';
                            const container = clonedDoc.querySelector('.html2pdf__container');
                            if (container) {
                                container.style.width = '794px';
                                container.style.margin = '0';
                                container.style.padding = '0';
                            }
                            const clonedSheet = clonedDoc.querySelector(
                                '.html2pdf__container .cv-sheet');
                            if (clonedSheet) {
                                clonedSheet.style.width = '794px';
                                clonedSheet.style.margin = '0';
                            }
                        }
                    },
                    jsPDF: {
                        unit: 'px',
                        format: [794, 1123],
                        orientation: 'portrait',
                        hotfixes: ['px_scaling']
                    }
                })
                .from(sheetEl)
                .outputPdf('blob');

            const pdfFile = new File([pdfBlob], 'cv.pdf', {
                type: 'application/pdf'
            });
            const dt = new DataTransfer();
            dt.items.add(pdfFile);
            generatedPdfInput.files = dt.files;

            afterSaveInput.value = 'complete';
            payloadInput.value = JSON.stringify(state);
            formEl.submit();
        } catch (err) {
            console.error('Lỗi tạo PDF:', err);
            alert('Có lỗi khi tạo tệp PDF. Hệ thống vẫn sẽ lưu dữ liệu CV của bạn.');
            afterSaveInput.value = 'complete';
            payloadInput.value = JSON.stringify(state);
            formEl.submit();
        } finally {
            offscreen.remove();
            if (triggerBtn) {
                triggerBtn.disabled = false;
                triggerBtn.innerHTML = originalHtml;
            }
        }
    }

    btnCompleteCv?.addEventListener('click', function() {
        completeAndUploadPdf(this);
    });
    btnModalCompleteCv?.addEventListener('click', function() {
        completeAndUploadPdf(this);
    });

    // ==================== ĐỒNG BỘ TOOLBAR & FORM CÁ NHÂN ====================
    const ctrlTemplate = document.getElementById('ctrlTemplate');
    const ctrlFont = document.getElementById('ctrlFont');
    const ctrlFontSize = document.getElementById('ctrlFontSize');
    const ctrlLineHeight = document.getElementById('ctrlLineHeight');
    const ctrlCustomColor = document.getElementById('ctrlCustomColor');
    const ctrlShowAvatar = document.getElementById('ctrlShowAvatar');
    const ctrlShowIcons = document.getElementById('ctrlShowIcons');

    function syncToolbarUI() {
        const s = state.settings;
        ctrlTemplate.value = s.template;
        ctrlFont.value = s.font;
        ctrlFontSize.value = String(s.font_size);
        ctrlLineHeight.value = String(s.line_height);
        ctrlCustomColor.value = /^#[0-9a-fA-F]{6}$/.test(s.color) ? s.color : '#696cff';
        ctrlShowAvatar.checked = s.show_avatar !== false;
        ctrlShowIcons.checked = s.show_icons !== false;

        document.querySelectorAll('.ctrl-lang-btn').forEach(btn => {
            const active = btn.dataset.lang === s.lang;
            btn.classList.toggle('btn-brand', active);
            btn.classList.toggle('btn-outline-primary', !active);
        });

        document.querySelectorAll('.ctrl-color-swatch').forEach(dot => {
            dot.classList.toggle('is-active', dot.dataset.color.toLowerCase() === String(s.color)
                .toLowerCase());
        });
    }

    function syncPersonalUI() {
        document.querySelectorAll('.personal-field').forEach(inp => {
            const f = inp.dataset.field;
            inp.value = state.personal[f] ?? '';
        });
    }

    ctrlTemplate.addEventListener('change', function() {
        state.settings.template = this.value;
        renderPreview();
    });
    ctrlFont.addEventListener('change', function() {
        state.settings.font = this.value;
        renderPreview();
    });
    ctrlFontSize.addEventListener('change', function() {
        state.settings.font_size = Number(this.value);
        renderPreview();
    });
    ctrlLineHeight.addEventListener('change', function() {
        state.settings.line_height = Number(this.value);
        renderPreview();
    });
    ctrlCustomColor.addEventListener('input', function() {
        state.settings.color = this.value;
        syncToolbarUI();
        renderPreview();
    });
    ctrlShowAvatar.addEventListener('change', function() {
        state.settings.show_avatar = this.checked;
        renderPreview();
    });
    ctrlShowIcons.addEventListener('change', function() {
        state.settings.show_icons = this.checked;
        renderPreview();
    });

    document.querySelectorAll('.ctrl-lang-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            state.settings.lang = this.dataset.lang;
            syncToolbarUI();
            renderPreview();
        });
    });

    document.querySelectorAll('.ctrl-color-swatch').forEach(dot => {
        dot.addEventListener('click', function() {
            state.settings.color = this.dataset.color;
            syncToolbarUI();
            renderPreview();
        });
    });

    document.querySelectorAll('.personal-field').forEach(inp => {
        inp.addEventListener('input', function() {
            state.personal[this.dataset.field] = this.value;
            renderPreview();
        });
    });

    // Nén ảnh đại diện chọn riêng cho CV về 280x280 JPEG để JSON luôn nhẹ
    const cvAvatarFile = document.getElementById('cvAvatarFile');
    if (cvAvatarFile) {
        cvAvatarFile.addEventListener('change', function() {
            const file = this.files && this.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = new Image();
                img.onload = function() {
                    const size = 280;
                    const canvas = document.createElement('canvas');
                    canvas.width = size;
                    canvas.height = size;
                    const ctx = canvas.getContext('2d');
                    const minSide = Math.min(img.width, img.height);
                    const sx = (img.width - minSide) / 2;
                    const sy = (img.height - minSide) / 2;
                    ctx.drawImage(img, sx, sy, minSide, minSide, 0, 0, size, size);
                    state.personal.avatar = canvas.toDataURL('image/jpeg', 0.85);
                    state.settings.show_avatar = true;
                    syncToolbarUI();
                    renderPreview();
                };
                img.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    document.getElementById('btnRemoveCvAvatar')?.addEventListener('click', function() {
        state.personal.avatar = '';
        renderPreview();
    });

    // ==================== RENDER FORM CÁC MỤC ĐỘNG ====================
    function renderItemFields(arrayKey, item, idx) {
        if (arrayKey === 'experiences') {
            return `
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="experiences" data-idx="${idx}" data-field="position" value="${escAttr(item.position)}" placeholder="Vị trí công việc">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="experiences" data-idx="${idx}" data-field="company" value="${escAttr(item.company)}" placeholder="Tên công ty">
                    </div>
                    <div class="col-12">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="experiences" data-idx="${idx}" data-field="period" value="${escAttr(item.period)}" placeholder="Thời gian (VD: 03/2024 - Hiện tại)">
                    </div>
                    <div class="col-12">
                        <textarea rows="3" class="form-control form-control-sm rounded-3 arr-field" data-array="experiences" data-idx="${idx}" data-field="desc" placeholder="Mô tả công việc & thành tựu nổi bật...">${escAttr(item.desc)}</textarea>
                    </div>
                </div>`;
        }
        if (arrayKey === 'educations') {
            return `
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="educations" data-idx="${idx}" data-field="school" value="${escAttr(item.school)}" placeholder="Tên trường / Cơ sở đào tạo">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="educations" data-idx="${idx}" data-field="period" value="${escAttr(item.period)}" placeholder="VD: 2019 - 2023">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="educations" data-idx="${idx}" data-field="major" value="${escAttr(item.major)}" placeholder="Chuyên ngành">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="educations" data-idx="${idx}" data-field="degree" value="${escAttr(item.degree)}" placeholder="Bằng cấp / GPA">
                    </div>
                    <div class="col-12">
                        <textarea rows="2" class="form-control form-control-sm rounded-3 arr-field" data-array="educations" data-idx="${idx}" data-field="desc" placeholder="Thành tích, học bổng...">${escAttr(item.desc)}</textarea>
                    </div>
                </div>`;
        }
        if (arrayKey === 'projects') {
            return `
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="projects" data-idx="${idx}" data-field="name" value="${escAttr(item.name)}" placeholder="Tên dự án">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="projects" data-idx="${idx}" data-field="period" value="${escAttr(item.period)}" placeholder="VD: 06/2025 - 12/2025">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="projects" data-idx="${idx}" data-field="role" value="${escAttr(item.role)}" placeholder="Vai trò (VD: Backend Dev)">
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="projects" data-idx="${idx}" data-field="tech" value="${escAttr(item.tech)}" placeholder="Công nghệ sử dụng">
                    </div>
                    <div class="col-12">
                        <textarea rows="2" class="form-control form-control-sm rounded-3 arr-field" data-array="projects" data-idx="${idx}" data-field="desc" placeholder="Mô tả dự án & kết quả...">${escAttr(item.desc)}</textarea>
                    </div>
                </div>`;
        }
        if (arrayKey === 'skills') {
            const lvl = item.level || 'trung_binh';
            return `
                <div class="row g-2">
                    <div class="col-7">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="skills" data-idx="${idx}" data-field="name" value="${escAttr(item.name)}" placeholder="Tên kỹ năng (VD: PHP / Laravel)">
                    </div>
                    <div class="col-5">
                        <select class="form-select form-select-sm rounded-3 arr-field" data-array="skills" data-idx="${idx}" data-field="level">
                            <option value="co_ban" ${lvl === 'co_ban' ? 'selected' : ''}>Cơ bản / Basic</option>
                            <option value="trung_binh" ${lvl === 'trung_binh' ? 'selected' : ''}>Trung bình / Intermediate</option>
                            <option value="thanh_thao" ${lvl === 'thanh_thao' ? 'selected' : ''}>Thành thạo / Proficient</option>
                            <option value="chuyen_gia" ${lvl === 'chuyen_gia' ? 'selected' : ''}>Chuyên gia / Expert</option>
                        </select>
                    </div>
                </div>`;
        }
        if (arrayKey === 'certificates') {
            return `
                <div class="row g-2">
                    <div class="col-md-6">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="certificates" data-idx="${idx}" data-field="name" value="${escAttr(item.name)}" placeholder="Tên chứng chỉ">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="certificates" data-idx="${idx}" data-field="org" value="${escAttr(item.org)}" placeholder="Tổ chức cấp">
                    </div>
                    <div class="col-md-2">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="certificates" data-idx="${idx}" data-field="year" value="${escAttr(item.year)}" placeholder="Năm">
                    </div>
                </div>`;
        }
        if (arrayKey === 'activities') {
            return `
                <div class="row g-2">
                    <div class="col-md-8">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="activities" data-idx="${idx}" data-field="title" value="${escAttr(item.title)}" placeholder="Tên hoạt động / Giải thưởng">
                    </div>
                    <div class="col-md-4">
                        <input type="text" class="form-control form-control-sm rounded-3 arr-field" data-array="activities" data-idx="${idx}" data-field="period" value="${escAttr(item.period)}" placeholder="Thời gian">
                    </div>
                    <div class="col-12">
                        <textarea rows="2" class="form-control form-control-sm rounded-3 arr-field" data-array="activities" data-idx="${idx}" data-field="desc" placeholder="Mô tả vai trò / thành tích...">${escAttr(item.desc)}</textarea>
                    </div>
                </div>`;
        }
        return '';
    }

    function renderDynamicSections() {
        const order = state.settings.section_order;
        const enabledMap = state.settings.sections;

        dynamicSectionsMount.innerHTML = order.map((secKey, secIdx) => {
            const meta = SECTION_META[secKey];
            if (!meta) return '';
            const isEnabled = enabledMap[secKey] !== false;

            let bodyHtml = '';
            if (isEnabled) {
                if (meta.type === 'text') {
                    bodyHtml = `
                        <div class="p-3">
                            <textarea rows="4" id="summaryField" class="form-control form-control-sm rounded-3" placeholder="Tóm tắt mục tiêu nghề nghiệp, kinh nghiệm cốt lõi và thế mạnh của bạn...">${escAttr(state.summary)}</textarea>
                        </div>`;
                } else {
                    const list = Array.isArray(state[meta.key]) ? state[meta.key] : [];
                    const itemsHtml = list.length ?
                        list.map((item, idx) => `
                            <div class="builder-item-box">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-light text-muted border">#${idx + 1}</span>
                                    <div class="btn-group btn-group-sm">
                                        <button type="button" class="btn btn-light border py-0 px-1 btn-move-item" data-array="${meta.key}" data-idx="${idx}" data-dir="-1" ${idx === 0 ? 'disabled' : ''} title="Đưa lên"><i class="bx bx-chevron-up"></i></button>
                                        <button type="button" class="btn btn-light border py-0 px-1 btn-move-item" data-array="${meta.key}" data-idx="${idx}" data-dir="1" ${idx === list.length - 1 ? 'disabled' : ''} title="Đưa xuống"><i class="bx bx-chevron-down"></i></button>
                                        <button type="button" class="btn btn-light border text-danger py-0 px-1 btn-remove-item" data-array="${meta.key}" data-idx="${idx}" title="Xóa mục"><i class="bx bx-trash"></i></button>
                                    </div>
                                </div>
                                ${renderItemFields(meta.key, item, idx)}
                            </div>`).join('') :
                        `<div class="text-center py-3 small text-muted bg-light rounded-3 mb-2">Chưa có nội dung nào trong mục này.</div>`;

                    bodyHtml = `
                        <div class="p-3">
                            ${itemsHtml}
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-3 w-100 btn-add-item" data-array="${meta.key}">
                                <i class="bx bx-plus me-1"></i>Thêm ${meta.title.toLowerCase()}
                            </button>
                        </div>`;
                }
            }

            return `
                <div class="builder-section-card ${isEnabled ? '' : 'is-disabled'}">
                    <div class="builder-section-head">
                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                            <input class="form-check-input toggle-section-chk" type="checkbox" id="secToggle_${secKey}" data-section="${secKey}" ${isEnabled ? 'checked' : ''}>
                            <label class="form-check-label fw-bold small text-dark" for="secToggle_${secKey}">
                                <i class="bx ${meta.icon} text-brand me-1"></i>${meta.title}
                            </label>
                        </div>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-light border py-0 px-1 btn-move-section" data-idx="${secIdx}" data-dir="-1" ${secIdx === 0 ? 'disabled' : ''} title="Chuyển mục lên"><i class="bx bx-up-arrow-alt"></i></button>
                            <button type="button" class="btn btn-light border py-0 px-1 btn-move-section" data-idx="${secIdx}" data-dir="1" ${secIdx === order.length - 1 ? 'disabled' : ''} title="Chuyển mục xuống"><i class="bx bx-down-arrow-alt"></i></button>
                        </div>
                    </div>
                    ${bodyHtml}
                </div>`;
        }).join('');
    }

    // Event delegation cho toàn bộ form động (giữ nguyên con trỏ gõ chữ, không re-render khi đang nhập)
    dynamicSectionsMount.addEventListener('input', function(e) {
        const target = e.target;
        if (target.id === 'summaryField') {
            state.summary = target.value;
            renderPreview();
            return;
        }
        if (target.classList.contains('arr-field')) {
            const arrKey = target.dataset.array;
            const idx = Number(target.dataset.idx);
            const field = target.dataset.field;
            if (state[arrKey] && state[arrKey][idx]) {
                state[arrKey][idx][field] = target.value;
                renderPreview();
            }
        }
    });

    dynamicSectionsMount.addEventListener('change', function(e) {
        const target = e.target;
        if (target.classList.contains('toggle-section-chk')) {
            const secKey = target.dataset.section;
            state.settings.sections[secKey] = target.checked;
            renderDynamicSections();
            renderPreview();
            return;
        }
        if (target.classList.contains('arr-field') && target.tagName === 'SELECT') {
            const arrKey = target.dataset.array;
            const idx = Number(target.dataset.idx);
            const field = target.dataset.field;
            if (state[arrKey] && state[arrKey][idx]) {
                state[arrKey][idx][field] = target.value;
                renderPreview();
            }
        }
    });

    dynamicSectionsMount.addEventListener('click', function(e) {
        const addBtn = e.target.closest('.btn-add-item');
        if (addBtn) {
            const arrKey = addBtn.dataset.array;
            if (!Array.isArray(state[arrKey])) state[arrKey] = [];
            state[arrKey].push(EMPTY_ITEM_FACTORIES[arrKey]());
            renderDynamicSections();
            renderPreview();
            return;
        }

        const rmBtn = e.target.closest('.btn-remove-item');
        if (rmBtn) {
            const arrKey = rmBtn.dataset.array;
            const idx = Number(rmBtn.dataset.idx);
            state[arrKey].splice(idx, 1);
            renderDynamicSections();
            renderPreview();
            return;
        }

        const mvItemBtn = e.target.closest('.btn-move-item');
        if (mvItemBtn) {
            const arrKey = mvItemBtn.dataset.array;
            const idx = Number(mvItemBtn.dataset.idx);
            const next = idx + Number(mvItemBtn.dataset.dir);
            if (next >= 0 && next < state[arrKey].length) {
                [state[arrKey][idx], state[arrKey][next]] = [state[arrKey][next], state[arrKey][idx]];
                renderDynamicSections();
                renderPreview();
            }
            return;
        }

        const mvSecBtn = e.target.closest('.btn-move-section');
        if (mvSecBtn) {
            const idx = Number(mvSecBtn.dataset.idx);
            const next = idx + Number(mvSecBtn.dataset.dir);
            const order = state.settings.section_order;
            if (next >= 0 && next < order.length) {
                [order[idx], order[next]] = [order[next], order[idx]];
                renderDynamicSections();
                renderPreview();
            }
        }
    });

    // ==================== TỰ ĐIỀN TỪ HỒ SƠ CÁ NHÂN ====================
    document.getElementById('btnAutoFillProfile')?.addEventListener('click', function() {
        if (!confirm(
                'Đồng bộ thông tin cá nhân, mục tiêu, kinh nghiệm, học vấn và kỹ năng từ Hồ sơ cá nhân của bạn vào CV này?'
            )) {
            return;
        }
        state.personal = Object.assign({}, state.personal, profileSnapshot.personal);
        state.summary = profileSnapshot.summary || state.summary;
        state.experiences = JSON.parse(JSON.stringify(profileSnapshot.experiences || []));
        state.educations = JSON.parse(JSON.stringify(profileSnapshot.educations || []));
        state.skills = JSON.parse(JSON.stringify(profileSnapshot.skills || []));
        syncPersonalUI();
        renderDynamicSections();
        renderPreview();
    });

    // ==================== ZOOM & MODAL XEM TRƯỚC TOÀN MÀN HÌNH ====================
    document.querySelectorAll('.zoom-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentZoom = this.dataset.zoom;
            applyZoom();
        });
    });
    window.addEventListener('resize', () => {
        if (currentZoom === 'fit') applyZoom();
    });

    const fullPreviewModalEl = document.getElementById('fullPreviewModal');
    const fullPreviewModal = fullPreviewModalEl ? new bootstrap.Modal(fullPreviewModalEl) : null;
    const fullPreviewMount = document.getElementById('fullPreviewMount');

    document.getElementById('btnOpenFullPreview')?.addEventListener('click', function() {
        if (!fullPreviewModal || !fullPreviewMount) return;
        fullPreviewMount.innerHTML = window.JobNestCvRenderer.renderSheet(state, labelsMap, fontsMap);
        fullPreviewModal.show();
    });

    // ==================== SUBMIT FORM (LƯU HOẶC LƯU & XUẤT PDF) ====================
    const formEl = document.getElementById('cvBuilderForm');
    const payloadInput = document.getElementById('payloadJsonInput');
    const afterSaveInput = document.getElementById('afterSaveInput');

    document.querySelectorAll('.btn-save-cv').forEach(btn => {
        btn.addEventListener('click', function() {
            afterSaveInput.value = this.dataset.afterSave || 'edit';
        });
    });

    document.getElementById('btnModalSavePdf')?.addEventListener('click', function() {
        afterSaveInput.value = 'preview';
        payloadInput.value = JSON.stringify(state);
        formEl.submit();
    });

    formEl.addEventListener('submit', function() {
        payloadInput.value = JSON.stringify(state);
    });

    // Khởi chạy lần đầu
    syncToolbarUI();
    syncPersonalUI();
    renderDynamicSections();
    renderPreview();
})();
</script>
@endpush