<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Inter:wght@400;500;600;700&family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600;700&family=Roboto:wght@400;500;700&display=swap"
    rel="stylesheet">

<style>
/* ===== KHUNG TỜ GIẤY A4 CHUẨN (794px ~ 210mm @ 96dpi) ===== */
.cv-sheet {
    --cv-color: #696cff;
    --cv-font: 'Be Vietnam Pro', sans-serif;
    --cv-size: 13px;
    --cv-leading: 1.55;

    width: 794px;
    min-height: 1123px;
    background: #ffffff;
    color: #2d3748;
    font-family: var(--cv-font);
    font-size: var(--cv-size);
    line-height: var(--cv-leading);
    box-sizing: border-box;
    overflow-wrap: break-word;
    word-break: break-word;
    -webkit-print-color-adjust: exact;
    print-color-adjust: exact;
    text-align: left;
}

.cv-sheet * {
    box-sizing: border-box;
}

.cv-sheet h1,
.cv-sheet h2,
.cv-sheet h3,
.cv-sheet h4,
.cv-sheet p,
.cv-sheet ul {
    margin: 0;
}

.cv-sheet ul {
    padding-left: 16px;
}

.cv-sheet li {
    margin-bottom: 3px;
}

.cv-item-block {
    break-inside: avoid;
    page-break-inside: avoid;
    padding-top: 4px;
    margin-bottom: 12px;
}

.cv-item-block:last-child {
    margin-bottom: 0;
}

.cv-avatar-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.cv-avatar-fallback {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 28px;
    letter-spacing: 1px;
    background: rgba(255, 255, 255, 0.22);
    color: #ffffff;
}

.cv-avatar-fallback.is-light {
    background: #eef0f6;
    color: var(--cv-color);
}

.cv-desc-text {
    white-space: pre-line;
    color: #475569;
    margin-top: 4px;
}

.cv-contact-line {
    display: flex;
    align-items: flex-start;
    gap: 7px;
    margin-bottom: 6px;
    font-size: 0.92em;
}

.cv-contact-line i {
    margin-top: 3px;
    flex-shrink: 0;
}

/* ==================== 1. MẪU MODERN (2 CỘT SIDEBAR MÀU - KIỂU ẤN TƯỢNG) ==================== */
.cv-tpl-modern {
    display: flex;
    align-items: stretch;
    min-height: 1123px;
}

.cv-tpl-modern .cv-sidebar {
    width: 34%;
    background: var(--cv-color);
    color: #f8fafc;
    padding: 32px 22px;
    flex-shrink: 0;
}

.cv-tpl-modern .cv-main {
    width: 66%;
    padding: 32px 28px;
}

.cv-tpl-modern .cv-avatar-wrap {
    width: 124px;
    height: 124px;
    border-radius: 50%;
    border: 4px solid rgba(255, 255, 255, 0.35);
    overflow: hidden;
    margin: 0 auto 16px;
}

.cv-tpl-modern .cv-name {
    font-size: 1.55em;
    font-weight: 700;
    text-align: center;
    color: #ffffff;
    line-height: 1.25;
}

.cv-tpl-modern .cv-role {
    font-size: 0.96em;
    text-align: center;
    color: rgba(255, 255, 255, 0.86);
    margin-top: 4px;
    margin-bottom: 20px;
}

.cv-tpl-modern .cv-side-section {
    margin-top: 20px;
}

.cv-tpl-modern .cv-side-title {
    display: inline-block;
    background: rgba(255, 255, 255, 0.16);
    color: #ffffff;
    font-size: 0.85em;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 4px 12px;
    border-radius: 999px;
    margin-bottom: 10px;
}

.cv-tpl-modern .cv-main-section {
    margin-bottom: 20px;
}

.cv-tpl-modern .cv-main-title {
    display: inline-block;
    background: var(--cv-color);
    color: #ffffff;
    font-size: 0.88em;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    padding: 5px 15px;
    border-radius: 999px;
    margin-bottom: 11px;
}

.cv-tpl-modern .cv-skill-bar {
    height: 5px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.25);
    overflow: hidden;
    margin-top: 4px;
}

.cv-tpl-modern .cv-skill-fill {
    height: 100%;
    background: #ffffff;
    border-radius: 999px;
}

/* ==================== 2. MẪU CLASSIC (1 CỘT CHUẨN ATS - KIỂU TIÊU CHUẨN) ==================== */
.cv-tpl-classic {
    padding: 34px 38px;
}

.cv-tpl-classic .cv-header {
    display: flex;
    gap: 20px;
    align-items: center;
    padding-bottom: 18px;
    border-bottom: 2px solid var(--cv-color);
    margin-bottom: 18px;
}

.cv-tpl-classic .cv-avatar-wrap {
    width: 96px;
    height: 112px;
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    flex-shrink: 0;
}

.cv-tpl-classic .cv-name {
    font-size: 1.75em;
    font-weight: 700;
    color: var(--cv-color);
    line-height: 1.2;
}

.cv-tpl-classic .cv-role {
    font-size: 1.05em;
    font-weight: 600;
    color: #475569;
    margin-top: 2px;
    margin-bottom: 8px;
}

.cv-tpl-classic .cv-contact-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 3px 16px;
}

.cv-tpl-classic .cv-section {
    margin-bottom: 18px;
}

.cv-tpl-classic .cv-section-title {
    font-size: 0.96em;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--cv-color);
    border-bottom: 1.5px solid #cbd5e1;
    padding-bottom: 4px;
    margin-bottom: 10px;
}

.cv-tpl-classic .cv-row-2col {
    display: flex;
    gap: 16px;
}

.cv-tpl-classic .cv-row-date {
    width: 145px;
    flex-shrink: 0;
    font-weight: 600;
    color: #475569;
    font-size: 0.92em;
}

.cv-tpl-classic .cv-row-body {
    flex: 1;
    min-width: 0;
}

/* ==================== 3. MẪU MINIMAL (TINH GỌN - KIỂU TIÊU CHUẨN ÍT KINH NGHIỆM) ==================== */
.cv-tpl-minimal {
    padding: 34px 38px;
}

.cv-tpl-minimal .cv-header {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    margin-bottom: 20px;
}

.cv-tpl-minimal .cv-avatar-wrap {
    width: 88px;
    height: 88px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid var(--cv-color);
    flex-shrink: 0;
}

.cv-tpl-minimal .cv-name {
    font-size: 1.75em;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.2;
}

.cv-tpl-minimal .cv-role {
    font-size: 1em;
    color: var(--cv-color);
    font-weight: 600;
    margin-top: 2px;
    margin-bottom: 6px;
}

.cv-tpl-minimal .cv-contact-inline {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 14px;
    font-size: 0.88em;
    color: #475569;
}

.cv-tpl-minimal .cv-section {
    margin-bottom: 18px;
}

.cv-tpl-minimal .cv-section-bar {
    background: #f1f5f9;
    border-left: 4px solid var(--cv-color);
    color: var(--cv-color);
    text-align: center;
    font-weight: 700;
    font-size: 0.92em;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    padding: 6px 12px;
    border-radius: 4px;
    margin-bottom: 12px;
}

.cv-tpl-minimal .cv-row-2col {
    display: flex;
    gap: 18px;
}

.cv-tpl-minimal .cv-row-date {
    width: 140px;
    flex-shrink: 0;
    color: #64748b;
    font-size: 0.9em;
}

.cv-tpl-minimal .cv-row-body {
    flex: 1;
    min-width: 0;
}

/* ==================== 4. MẪU CREATIVE (BANNER ĐẦU TRANG + 2 CỘT) ==================== */
.cv-tpl-creative {
    display: flex;
    flex-direction: column;
    min-height: 1123px;
}

.cv-tpl-creative .cv-banner {
    background: var(--cv-color);
    color: #ffffff;
    padding: 28px 34px;
    display: flex;
    align-items: center;
    gap: 22px;
}

.cv-tpl-creative .cv-avatar-wrap {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    border: 3px solid rgba(255, 255, 255, 0.55);
    overflow: hidden;
    flex-shrink: 0;
}

.cv-tpl-creative .cv-name {
    font-size: 1.85em;
    font-weight: 700;
    line-height: 1.2;
}

.cv-tpl-creative .cv-role {
    font-size: 1.02em;
    opacity: 0.9;
    margin-top: 3px;
    margin-bottom: 10px;
}

.cv-tpl-creative .cv-banner-contacts {
    display: flex;
    flex-wrap: wrap;
    gap: 4px 16px;
    font-size: 0.88em;
    opacity: 0.95;
}

.cv-tpl-creative .cv-body {
    display: flex;
    flex: 1;
    align-items: stretch;
}

.cv-tpl-creative .cv-col-left {
    width: 36%;
    background: #f8fafc;
    border-right: 1px solid #e2e8f0;
    padding: 26px 22px;
}

.cv-tpl-creative .cv-col-right {
    width: 64%;
    padding: 26px 28px;
}

.cv-tpl-creative .cv-sec-title {
    font-size: 0.92em;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: var(--cv-color);
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.cv-tpl-creative .cv-sec-title::after {
    content: '';
    flex: 1;
    height: 1.5px;
    background: #e2e8f0;
}

/* ==================== 5. MẪU TIMELINE (QUẢN LÝ - TRỤC THỜI GIAN) ==================== */
.cv-tpl-timeline {
    padding: 34px 38px;
}

.cv-tpl-timeline .cv-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    padding-bottom: 18px;
    border-bottom: 3px solid var(--cv-color);
    margin-bottom: 22px;
}

.cv-tpl-timeline .cv-name {
    font-size: 1.9em;
    font-weight: 700;
    color: var(--cv-color);
    line-height: 1.2;
}

.cv-tpl-timeline .cv-role {
    font-size: 1.05em;
    font-weight: 600;
    color: #334155;
    margin-top: 2px;
    margin-bottom: 8px;
}

.cv-tpl-timeline .cv-avatar-wrap {
    width: 92px;
    height: 92px;
    border-radius: 14px;
    overflow: hidden;
    border: 2px solid var(--cv-color);
    flex-shrink: 0;
}

.cv-tpl-timeline .cv-section {
    margin-bottom: 20px;
}

.cv-tpl-timeline .cv-section-title {
    font-size: 0.96em;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: var(--cv-color);
    margin-bottom: 12px;
}

.cv-tpl-timeline .cv-tl-list {
    border-left: 2px solid var(--cv-color);
    margin-left: 6px;
    padding-left: 18px;
}

.cv-tpl-timeline .cv-tl-item {
    position: relative;
    margin-bottom: 14px;
}

.cv-tpl-timeline .cv-tl-item::before {
    content: '';
    position: absolute;
    left: -24px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: var(--cv-color);
    border: 2px solid #ffffff;
    box-shadow: 0 0 0 1.5px var(--cv-color);
}

/* Tag kỹ năng dùng chung */
.cv-skill-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 3px 10px;
    border-radius: 6px;
    background: #f1f5f9;
    color: #1e293b;
    font-size: 0.88em;
    font-weight: 500;
}

.cv-skill-chip small {
    color: var(--cv-color);
    font-weight: 600;
}

/* ==================== 6. MẪU ORGANIC (SÁNG TẠO NGHỆ THUẬT - SÓNG CONG CHẤM BI) ==================== */
.cv-tpl-organic {
    position: relative;
    min-height: 1123px;
    background: #ffffff;
    overflow: hidden;
}

/* Họa tiết sóng cong chấm bi bằng SVG đặt lớp nền sau avatar và chữ */
.cv-tpl-organic .cv-organic-wave-svg {
    position: absolute;
    top: 0;
    left: 0;
    width: 390px;
    height: 268px;
    z-index: 1;
    pointer-events: none;
}

.cv-tpl-organic .cv-wave-main {
    fill: var(--cv-wave-main, #8299a8);
}

.cv-tpl-organic .cv-wave-sub {
    fill: var(--cv-wave-sub, #b8c2b4);
}

/* Phần đầu: Avatar tròn trái + Tên, Chức danh, Mục tiêu tách hẳn sang phải */
.cv-tpl-organic .cv-header {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: flex-start;
    gap: 92px;
    min-height: 274px;
    padding: 36px 40px 20px 56px;
}

.cv-tpl-organic .cv-avatar-wrap {
    width: 174px;
    height: 174px;
    border-radius: 50%;
    border: 6px solid #ffffff;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.1);
    overflow: hidden;
    flex-shrink: 0;
    background: #eef1f6;
}

.cv-tpl-organic .cv-header-info {
    flex: 1;
    min-width: 0;
    padding-top: 14px;
}

.cv-tpl-organic .cv-name {
    font-size: 2.05em;
    font-weight: 700;
    color: #1e293b;
    line-height: 1.2;
}

.cv-tpl-organic .cv-role {
    font-size: 1.12em;
    font-weight: 700;
    color: var(--cv-color);
    margin-top: 4px;
    margin-bottom: 12px;
}

.cv-tpl-organic .cv-header-summary {
    color: #334155;
    font-size: 0.93em;
    line-height: 1.62;
    white-space: pre-line;
}

/* Phần thân 2 cột nền trắng sạch sẽ, luôn nằm dưới sóng cong */
.cv-tpl-organic .cv-body {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: flex-start;
    gap: 34px;
    padding: 8px 40px 36px 40px;
}

.cv-tpl-organic .cv-col-left {
    width: 34%;
    flex-shrink: 0;
}

.cv-tpl-organic .cv-col-right {
    width: 66%;
    min-width: 0;
}

/* Tiêu đề mục chữ đậm + gạch chân màu nhấn */
.cv-tpl-organic .cv-sec-block {
    margin-bottom: 22px;
}

.cv-tpl-organic .cv-sec-title {
    font-size: 1.15em;
    font-weight: 700;
    color: #1e293b;
    padding-bottom: 6px;
    border-bottom: 1.8px solid var(--cv-border-soft, #cbd5e1);
    margin-bottom: 12px;
}

/* Icon liên hệ hình tròn đặc màu nhấn */
.cv-tpl-organic .cv-contact-line {
    align-items: center;
    gap: 10px;
    margin-bottom: 9px;
    color: #334155;
}

.cv-tpl-organic .cv-contact-line i {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    background: var(--cv-color);
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    margin-top: 0;
    flex-shrink: 0;
}

/* Danh sách kỹ năng dạng chữ sạch sẽ giống mẫu */
.cv-tpl-organic .cv-skill-plain {
    margin-bottom: 7px;
    color: #334155;
    font-size: 0.94em;
}

.cv-tpl-organic .cv-accent-head {
    font-weight: 700;
    color: var(--cv-color);
    margin-bottom: 2px;
}

/* ===== HIỂN THỊ VẠCH BÁO NGẮT TRANG A4 TRÊN MÀN HÌNH (ẨN KHI IN / XUẤT PDF) ===== */
.cv-sheet {
    position: relative;
}

.cv-page-break-guide {
    position: absolute;
    left: 0;
    right: 0;
    border-top: 2px dashed #ef4444;
    z-index: 20;
    pointer-events: none;
    display: flex;
    justify-content: flex-end;
}

.cv-page-break-label {
    background: #ef4444;
    color: #ffffff;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 10px;
    border-radius: 0 0 6px 6px;
    margin-right: 14px;
    box-shadow: 0 2px 6px rgba(239, 68, 68, 0.25);
}

/* Chống cắt đôi khối nội dung khi sang trang mới */
.cv-section,
.cv-main-section,
.cv-sec-block {
    break-inside: auto;
}

.cv-item-block {
    break-inside: avoid;
    page-break-inside: avoid;
}

@media print {
    .cv-page-break-guide {
        display: none !important;
    }
}
</style>