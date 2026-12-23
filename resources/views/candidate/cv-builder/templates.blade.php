@extends('layouts.candidate')

@section('title', 'Chọn mẫu CV Online')

@push('styles')
@include('candidate.cv-builder.partials.cv-styles')
<style>
.tpl-gallery-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #ffffff;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.tpl-gallery-card:hover {
    transform: translateY(-4px);
    border-color: var(--brand);
    box-shadow: 0 18px 34px rgba(56, 69, 81, 0.12);
}

/* Khung sân khấu chứa tờ CV thật thu nhỏ chuẩn tỉ lệ A4 */
.tpl-preview-stage {
    position: relative;
    background: #eef1f6;
    padding: 16px 16px 0;
    overflow: hidden;
}

.tpl-paper-viewport {
    position: relative;
    width: 100%;
    aspect-ratio: 210 / 270;
    background: #ffffff;
    border-radius: 8px 8px 0 0;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.14);
    overflow: hidden;
}

.tpl-paper-scaler {
    position: absolute;
    top: 0;
    left: 0;
    width: 794px;
    transform-origin: top left;
    pointer-events: none;
}

/* Lớp phủ khi rê chuột (giống TopCV) */
.tpl-hover-overlay {
    position: absolute;
    inset: 0;
    background: rgba(15, 23, 42, 0.42);
    backdrop-filter: blur(1.5px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 10px;
    opacity: 0;
    transition: opacity 0.2s ease;
    z-index: 4;
}

.tpl-gallery-card:hover .tpl-hover-overlay {
    opacity: 1;
}

/* Chấm chọn màu kiểu TopCV */
.tpl-swatch-dot {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 1.5px #cbd5e1;
    padding: 0;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.tpl-swatch-dot:hover {
    transform: scale(1.15);
}

.tpl-swatch-dot.is-active {
    box-shadow: 0 0 0 2px #0f172a;
    transform: scale(1.12);
}

.tpl-tag-chip {
    display: inline-block;
    background: #f1f3f5;
    color: #4b5563;
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.22rem 0.65rem;
    border-radius: 999px;
}

/* Khung Modal Xem trước phóng to */
.modal-cv-stage {
    background: #e5e7eb;
    padding: 20px;
    display: flex;
    justify-content: center;
    overflow-x: auto;
}
</style>
@endpush

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Mẫu CV xin việc chuẩn nhà tuyển dụng</h1>
                <p class="small text-muted mb-0">
                    Chọn màu trực tiếp trên từng mẫu, xem trước song ngữ Việt / Anh — hệ thống tự điền sẵn từ Hồ sơ cá
                    nhân.
                </p>
            </div>

            <div class="d-flex align-items-center gap-2">
                <div class="btn-group bg-white p-1 rounded-pill border" role="group">
                    <button type="button" class="btn btn-sm rounded-pill px-3 btn-brand lang-switch-btn" data-lang="vi">
                        Tiếng Việt
                    </button>
                    <button type="button" class="btn btn-sm rounded-pill px-3 btn-light text-muted lang-switch-btn"
                        data-lang="en">
                        English
                    </button>
                </div>
                <a href="{{ route('candidate.cvs.index') }}" class="btn btn-pill-outline btn-sm px-3">
                    <i class="bx bx-folder me-1"></i>CV của tôi ({{ $currentCount }}/{{ $maxCvs }})
                </a>
            </div>
        </div>

        @if ($currentCount >= $maxCvs)
        <div class="alert alert-warning border-0 rounded-4 small mb-4">
            <i class="bx bx-info-circle me-1"></i>
            Bạn đã đạt giới hạn {{ $maxCvs }} CV. Hãy xóa bớt CV cũ tại trang <a
                href="{{ route('candidate.cvs.index') }}" class="fw-semibold">Quản lý CV</a> trước khi tạo thêm.
        </div>
        @endif

        <div class="row g-4">
            @foreach ($templates as $tpl)
            <div class="col-md-6 col-lg-4">
                <div class="tpl-gallery-card h-100 d-flex flex-column" data-template="{{ $tpl['key'] }}"
                    data-color="{{ $tpl['default_color'] }}"
                    data-create-base="{{ route('candidate.cv-builder.create', ['template' => $tpl['key']]) }}">

                    {{-- Khung Preview CV thật thu nhỏ --}}
                    <div class="tpl-preview-stage">
                        <div class="tpl-paper-viewport">
                            <div class="tpl-paper-scaler" data-render-target="{{ $tpl['key'] }}"></div>

                            {{-- Overlay khi rê chuột --}}
                            <div class="tpl-hover-overlay">
                                <button type="button"
                                    class="btn btn-light btn-sm rounded-pill px-4 fw-semibold shadow-sm btn-preview-template"
                                    data-template="{{ $tpl['key'] }}" data-name="{{ $tpl['name'] }}">
                                    <i class="bx bx-search-alt me-1"></i>Xem trước
                                </button>
                                <a href="{{ route('candidate.cv-builder.create', ['template' => $tpl['key'], 'lang' => 'vi', 'color' => $tpl['default_color']]) }}"
                                    class="btn btn-brand btn-sm rounded-pill px-4 fw-semibold shadow-sm use-template-link {{ $currentCount >= $maxCvs ? 'disabled' : '' }}">
                                    <i class="bx bx-edit me-1"></i>Dùng mẫu này
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Chân card: Chấm chọn màu + Tên mẫu + Nhãn phong cách --}}
                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            @foreach ($tpl['swatches'] as $idx => $hex)
                            <button type="button" class="tpl-swatch-dot {{ $idx === 0 ? 'is-active' : '' }}"
                                style="--swatch-color: {{ $hex }}; background-color: var(--swatch-color);"
                                data-swatch-color="{{ $hex }}" title="Chọn màu {{ $hex }}"
                                aria-label="Chọn màu {{ $hex }}">
                            </button>
                            @endforeach
                        </div>

                        <h5 class="fw-bold mb-1 fs-6">{{ $tpl['name'] }}</h5>
                        <p class="small text-muted mb-3">{{ $tpl['tagline'] }}</p>

                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($tpl['tags'] as $tag)
                            <span class="tpl-tag-chip">{{ $tag }}</span>
                            @endforeach
                        </div>

                        <div class="mt-auto d-flex gap-2">
                            <button type="button"
                                class="btn btn-outline-secondary btn-sm rounded-3 flex-grow-1 btn-preview-template"
                                data-template="{{ $tpl['key'] }}" data-name="{{ $tpl['name'] }}">
                                <i class="bx bx-show me-1"></i>Xem trước
                            </button>
                            <a href="{{ route('candidate.cv-builder.create', ['template' => $tpl['key'], 'lang' => 'vi', 'color' => $tpl['default_color']]) }}"
                                class="btn btn-brand btn-sm rounded-3 flex-grow-1 use-template-link {{ $currentCount >= $maxCvs ? 'disabled' : '' }}">
                                <i class="bx bx-edit me-1"></i>Dùng mẫu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Modal Xem trước mẫu CV kích thước thật --}}
<div class="modal fade" id="templatePreviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header bg-white">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="previewModalTitle">Xem trước mẫu CV</h6>
                    <div class="small text-muted">Hiển thị dữ liệu mẫu ở khổ giấy chuẩn A4</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="#" id="previewModalUseBtn"
                        class="btn btn-brand btn-sm rounded-pill px-3 {{ $currentCount >= $maxCvs ? 'disabled' : '' }}">
                        <i class="bx bx-edit me-1"></i>Dùng mẫu này
                    </a>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
            </div>
            <div class="modal-body p-0 modal-cv-stage">
                <div id="previewModalMount" style="box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);"></div>
            </div>
        </div>
    </div>
</div>

{{-- Truyền dữ liệu JSON sạch qua thẻ script type="application/json" (không gây lỗi cú pháp JS trong VS Code) --}}
<script type="application/json" id="cvGallerySamples">
@json($samples)
</script>
<script type="application/json" id="cvGalleryLabels">
@json($labelsMap)
</script>
<script type="application/json" id="cvGalleryFonts">
@json($fonts)
</script>
@endsection

@push('scripts')
@include('candidate.cv-builder.partials.cv-renderer-js')
<script>
(function() {
    const samples = JSON.parse(document.getElementById('cvGallerySamples').textContent);
    const labelsMap = JSON.parse(document.getElementById('cvGalleryLabels').textContent);
    const fontsMap = JSON.parse(document.getElementById('cvGalleryFonts').textContent);

    let currentLang = 'vi';
    const cards = document.querySelectorAll('.tpl-gallery-card');

    function buildSamplePayload(templateKey, color, lang) {
        const base = samples[lang] || samples.vi;
        return Object.assign({}, base, {
            settings: {
                template: templateKey,
                lang: lang,
                color: color,
                font: 'Be Vietnam Pro',
                font_size: 13,
                line_height: 1.5,
                show_avatar: true,
                show_icons: true,
                section_order: ['summary', 'experience', 'education', 'projects', 'skills', 'certificates',
                    'activities'
                ],
                sections: {
                    summary: true,
                    experience: true,
                    education: true,
                    projects: true,
                    skills: true,
                    certificates: true,
                    activities: true
                }
            }
        });
    }

    function updateCard(card) {
        const tplKey = card.dataset.template;
        const color = card.dataset.color;
        const target = card.querySelector('.tpl-paper-scaler');
        const payload = buildSamplePayload(tplKey, color, currentLang);

        if (target && window.JobNestCvRenderer) {
            target.innerHTML = window.JobNestCvRenderer.renderSheet(payload, labelsMap, fontsMap);
        }

        const createUrl = card.dataset.createBase +
            '&lang=' + encodeURIComponent(currentLang) +
            '&color=' + encodeURIComponent(color);

        card.querySelectorAll('.use-template-link').forEach(a => {
            a.href = createUrl;
        });
    }

    function fitAllScalers() {
        document.querySelectorAll('.tpl-paper-viewport').forEach(vp => {
            const scaler = vp.querySelector('.tpl-paper-scaler');
            if (!scaler) return;
            const scale = vp.clientWidth / 794;
            scaler.style.transform = `scale(${scale})`;
        });
    }

    // Render toàn bộ 5 mẫu lần đầu
    cards.forEach(card => {
        updateCard(card);

        // Xử lý bấm chọn chấm màu ngay trên từng card
        card.querySelectorAll('.tpl-swatch-dot').forEach(dot => {
            dot.addEventListener('click', function() {
                card.querySelectorAll('.tpl-swatch-dot').forEach(d => d.classList.remove(
                    'is-active'));
                this.classList.add('is-active');
                card.dataset.color = this.dataset.swatchColor;
                updateCard(card);
            });
        });
    });

    fitAllScalers();
    window.addEventListener('resize', fitAllScalers);

    // Chuyển ngôn ngữ Tiếng Việt / English -> cập nhật trực tiếp cả 5 mẫu CV
    const langBtns = document.querySelectorAll('.lang-switch-btn');
    langBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            currentLang = this.dataset.lang;
            langBtns.forEach(b => {
                const active = b.dataset.lang === currentLang;
                b.classList.toggle('btn-brand', active);
                b.classList.toggle('btn-light', !active);
                b.classList.toggle('text-muted', !active);
            });
            cards.forEach(updateCard);
        });
    });

    // Modal Xem trước phóng to kích thước thật
    const previewModalEl = document.getElementById('templatePreviewModal');
    const previewModal = previewModalEl ? new bootstrap.Modal(previewModalEl) : null;
    const previewTitle = document.getElementById('previewModalTitle');
    const previewMount = document.getElementById('previewModalMount');
    const previewUseBtn = document.getElementById('previewModalUseBtn');

    document.querySelectorAll('.btn-preview-template').forEach(btn => {
        btn.addEventListener('click', function() {
            const card = this.closest('.tpl-gallery-card');
            if (!card || !previewModal) return;

            const tplKey = card.dataset.template;
            const color = card.dataset.color;
            const payload = buildSamplePayload(tplKey, color, currentLang);

            previewTitle.textContent = 'Xem trước: ' + (this.dataset.name || tplKey);
            previewMount.innerHTML = window.JobNestCvRenderer.renderSheet(payload, labelsMap,
                fontsMap);
            previewUseBtn.href = card.dataset.createBase +
                '&lang=' + encodeURIComponent(currentLang) +
                '&color=' + encodeURIComponent(color);

            previewModal.show();
        });
    });
})();
</script>
@endpush