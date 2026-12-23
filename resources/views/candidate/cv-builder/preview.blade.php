<!DOCTYPE html>
<html lang="{{ $payload['settings']['lang'] ?? 'vi' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $cv->ten_cv }} - {{ config('jobnest.brand_name', 'JobNest') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    @include('candidate.cv-builder.partials.cv-styles')
    <style>
    body {
        background: #e5e7eb;
        margin: 0;
        padding: 0;
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    .preview-topbar {
        background: #ffffff;
        border-bottom: 1px solid #d1d5db;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .preview-stage {
        padding: 28px 16px 48px;
        display: flex;
        justify-content: center;
        overflow-x: auto;
    }

    .preview-paper-wrap {
        box-shadow: 0 18px 42px rgba(15, 23, 42, 0.22);
        background: #ffffff;
    }

    /* Lề trên 12mm cho trang 2 trở đi; riêng trang 1 giữ 0mm để không cắt banner/sóng cong */
    @page {
        size: A4 portrait;
        margin: 12mm 0 12mm 0;
    }

    @page :first {
        margin-top: 0;
    }

    @media print {
        body {
            background: #ffffff !important;
        }

        .no-print {
            display: none !important;
        }

        .preview-stage {
            padding: 0 !important;
            margin: 0 !important;
            display: block !important;
            overflow: visible !important;
        }

        .preview-paper-wrap {
            box-shadow: none !important;
        }

        .cv-sheet {
            width: 210mm !important;
            min-height: 297mm !important;
            margin: 0 !important;
        }
    }
    </style>
</head>

<body>
    @php
    $hasSavedPdf = $cv->file_url && \Illuminate\Support\Facades\Storage::disk('public')->exists($cv->file_url);
    @endphp

    <div class="preview-topbar py-2 px-3 px-md-4 no-print">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('candidate.cv-builder.edit', $cv->id) }}"
                    class="btn btn-sm btn-outline-secondary rounded-3">
                    <i class="bx bx-edit-alt me-1"></i>Chỉnh sửa CV
                </a>
                <a href="{{ route('candidate.cvs.index') }}" class="btn btn-sm btn-light border rounded-3">
                    <i class="bx bx-folder me-1"></i>Quản lý CV
                </a>
                <span class="fw-semibold small text-dark ms-2 d-none d-md-inline">{{ $cv->ten_cv }}</span>
                <span id="previewPageBadge" class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill">1
                    trang</span>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @if ($hasSavedPdf)
                <a href="{{ route('candidate.cvs.download', $cv->id) }}"
                    class="btn btn-sm btn-danger rounded-3 px-3 fw-semibold">
                    <i class="bx bxs-file-pdf me-1"></i>Tải PDF
                </a>
                @else
                <button type="button" id="btnFallbackPdf" class="btn btn-sm btn-danger rounded-3 px-3 fw-semibold">
                    <i class="bx bxs-file-pdf me-1"></i>Tải PDF
                </button>
                @endif

                <button type="button" id="btnDownloadWord" class="btn btn-sm btn-primary rounded-3 px-3 fw-semibold">
                    <i class="bx bxs-file-doc me-1"></i>Tải Word (.doc)
                </button>

                <button type="button" id="btnPrintCv" class="btn btn-sm btn-dark rounded-3 px-3 fw-semibold">
                    <i class="bx bx-printer me-1"></i>In CV
                </button>
            </div>
        </div>
    </div>

    @if (session('success'))
    <div class="container mt-3 no-print">
        <div
            class="alert alert-success border-0 rounded-3 small mb-0 d-flex align-items-center justify-content-between">
            <span><i class="bx bx-check-circle me-1"></i>{{ session('success') }}</span>
            @if ($hasSavedPdf)
            <span class="badge bg-success bg-opacity-10 text-success">Đã lưu tệp PDF trên hệ thống</span>
            @endif
        </div>
    </div>
    @endif

    <div class="preview-stage">
        <div class="preview-paper-wrap" id="cvPrintMount" data-cv-name="{{ $cv->ten_cv }}"
            data-payload="{{ base64_encode(json_encode($payload, JSON_UNESCAPED_UNICODE)) }}"
            data-labels="{{ base64_encode(json_encode($labelsMap, JSON_UNESCAPED_UNICODE)) }}"
            data-fonts="{{ base64_encode(json_encode($fonts, JSON_UNESCAPED_UNICODE)) }}">
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    @include('candidate.cv-builder.partials.cv-renderer-js')

    <script>
    (function() {
        function decodeB64Json(b64) {
            const binary = atob(b64 || '');
            const bytes = Uint8Array.from(binary, c => c.charCodeAt(0));
            return JSON.parse(new TextDecoder('utf-8').decode(bytes));
        }

        function esc(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        }

        const mount = document.getElementById('cvPrintMount');
        if (!mount || !window.JobNestCvRenderer) return;

        const cvName = mount.dataset.cvName || 'CV';
        const payload = decodeB64Json(mount.dataset.payload);
        const labelsMap = decodeB64Json(mount.dataset.labels);
        const fontsMap = decodeB64Json(mount.dataset.fonts);

        mount.innerHTML = window.JobNestCvRenderer.renderSheet(payload, labelsMap, fontsMap);

        // 1. Đếm số trang & vẽ vạch báo ngắt trang trên màn hình (tự ẩn khi in)
        const sheet = mount.querySelector('.cv-sheet');
        const badge = document.getElementById('previewPageBadge');
        if (sheet) {
            const A4_H = 1123;
            const pages = Math.max(1, Math.ceil((sheet.scrollHeight - 8) / A4_H));
            if (badge) {
                badge.textContent = pages > 1 ? `${pages} trang` : '1 trang';
                badge.className = pages > 1 ?
                    'badge bg-warning text-dark rounded-pill' :
                    'badge bg-success bg-opacity-10 text-success rounded-pill';
            }
            for (let p = 1; p < pages; p++) {
                const guide = document.createElement('div');
                guide.className = 'cv-page-break-guide';
                guide.style.top = (p * A4_H) + 'px';
                guide.innerHTML =
                    `<span class="cv-page-break-label">Hết trang ${p} — Bắt đầu trang ${p + 1}</span>`;
                sheet.appendChild(guide);
            }
        }

        // 2. Nút In CV
        document.getElementById('btnPrintCv')?.addEventListener('click', () => window.print());

        // 3. Fallback tải PDF cho CV online cũ chưa có file_url
        document.getElementById('btnFallbackPdf')?.addEventListener('click', async function() {
            const offscreen = document.createElement('div');
            offscreen.style.cssText =
                'position:fixed; left:-10000px; top:0; width:794px; background:#ffffff; z-index:-1;';
            offscreen.innerHTML = window.JobNestCvRenderer.renderSheet(payload, labelsMap, fontsMap);
            document.body.appendChild(offscreen);

            try {
                if (document.fonts && document.fonts.ready) {
                    await document.fonts.ready;
                }
                const offSheet = offscreen.querySelector('.cv-sheet');
                window.JobNestCvRenderer.applySmartPdfPagination(offSheet);

                await window.html2pdf()
                    .set({
                        margin: 0,
                        filename: cvName.replace(/[^\p{L}\p{N}\s_-]/gu, '') + '.pdf',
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
                                const container = clonedDoc.querySelector(
                                    '.html2pdf__container');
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
                    .from(offSheet)
                    .save();
            } finally {
                offscreen.remove();
            }
        });

        // 4. Nút Tải Word (.doc) dùng bố cục Table chuẩn Microsoft Word, đồng bộ font tiếng Việt
        document.getElementById('btnDownloadWord')?.addEventListener('click', function() {
            const s = payload.settings || {};
            const p = payload.personal || {};
            const L = labelsMap[s.lang || 'vi'] || labelsMap.vi;
            const color = s.color || '#1e293b';
            const tpl = s.template || 'modern';
            const isTwoCol = ['modern', 'creative', 'organic'].includes(tpl);

            const secTitle = (title, isSidebar = false) => isSidebar ?
                `<div style="font-family:Arial,sans-serif; font-size:11pt; font-weight:bold; text-transform:uppercase; color:#ffffff; border-bottom:1px solid rgba(255,255,255,0.4); padding-bottom:3pt; margin:12pt 0 6pt 0;">${esc(title)}</div>` :
                `<div style="font-family:Arial,sans-serif; font-size:11.5pt; font-weight:bold; text-transform:uppercase; color:${color}; border-bottom:1.5pt solid ${color}; padding-bottom:3pt; margin:12pt 0 6pt 0;">${esc(title)}</div>`;

            const renderBlock = (key, isSidebar = false) => {
                const textColor = isSidebar ? '#f8fafc' : '#1e293b';
                const mutedColor = isSidebar ? '#e2e8f0' : '#475569';
                const accent = isSidebar ? '#ffffff' : color;

                if (key === 'summary' && payload.summary) {
                    return secTitle(L.summary, isSidebar) +
                        `<p style="font-family:Arial,sans-serif; font-size:10.5pt; color:${textColor}; margin:0 0 8pt 0; white-space:pre-line;">${esc(payload.summary)}</p>`;
                }
                if (key === 'experience' && payload.experiences?.length) {
                    return secTitle(L.experience, isSidebar) + payload.experiences.map(item => `
                        <p style="font-family:Arial,sans-serif; font-size:10.5pt; color:${textColor}; margin:0 0 8pt 0;">
                            <strong style="color:${accent};">${esc(item.company)}</strong> ${item.period ? `<span style="color:${mutedColor};">(${esc(item.period)})</span>` : ''}<br>
                            <strong>${esc(item.position)}</strong><br>
                            <span style="color:${mutedColor}; white-space:pre-line;">${esc(item.desc)}</span>
                        </p>`).join('');
                }
                if (key === 'education' && payload.educations?.length) {
                    return secTitle(L.education, isSidebar) + payload.educations.map(item => `
                        <p style="font-family:Arial,sans-serif; font-size:10.5pt; color:${textColor}; margin:0 0 8pt 0;">
                            <strong style="color:${accent};">${esc(item.school)}</strong> ${item.period ? `<span style="color:${mutedColor};">(${esc(item.period)})</span>` : ''}<br>
                            <span>${esc([item.major, item.degree].filter(Boolean).join(' · '))}</span>
                            ${item.desc ? `<br><span style="color:${mutedColor}; white-space:pre-line;">${esc(item.desc)}</span>` : ''}
                        </p>`).join('');
                }
                if (key === 'projects' && payload.projects?.length) {
                    return secTitle(L.projects, isSidebar) + payload.projects.map(item => `
                        <p style="font-family:Arial,sans-serif; font-size:10.5pt; color:${textColor}; margin:0 0 8pt 0;">
                            <strong style="color:${accent};">${esc(item.name)}</strong> ${item.period ? `<span style="color:${mutedColor};">(${esc(item.period)})</span>` : ''}<br>
                            <span>${esc([item.role, item.tech].filter(Boolean).join(' | '))}</span>
                            ${item.desc ? `<br><span style="color:${mutedColor}; white-space:pre-line;">${esc(item.desc)}</span>` : ''}
                        </p>`).join('');
                }
                if (key === 'skills' && payload.skills?.length) {
                    const rows = payload.skills.map(sk => {
                        const lvl = (L.skill_levels && L.skill_levels[sk.level]) ?
                            ` (${L.skill_levels[sk.level]})` : '';
                        return `<div style="font-family:Arial,sans-serif; font-size:10pt; color:${textColor}; margin-bottom:3pt;">• ${esc(sk.name)}${esc(lvl)}</div>`;
                    }).join('');
                    return secTitle(L.skills, isSidebar) + rows;
                }
                if (key === 'certificates' && payload.certificates?.length) {
                    return secTitle(L.certificates, isSidebar) + payload.certificates.map(item => `
                        <p style="font-family:Arial,sans-serif; font-size:10pt; color:${textColor}; margin:0 0 5pt 0;">
                            <strong>${esc(item.name)}</strong>${item.org ? ` — ${esc(item.org)}` : ''}${item.year ? ` (${esc(item.year)})` : ''}
                        </p>`).join('');
                }
                if (key === 'activities' && payload.activities?.length) {
                    return secTitle(L.activities, isSidebar) + payload.activities.map(item => `
                        <p style="font-family:Arial,sans-serif; font-size:10pt; color:${textColor}; margin:0 0 6pt 0;">
                            <strong style="color:${accent};">${esc(item.title)}</strong> ${item.period ? `<span style="color:${mutedColor};">(${esc(item.period)})</span>` : ''}
                            ${item.desc ? `<br><span style="color:${mutedColor}; white-space:pre-line;">${esc(item.desc)}</span>` : ''}
                        </p>`).join('');
                }
                return '';
            };

            const contactLines = [p.phone, p.email, p.dob, p.address, p.website].filter(Boolean);
            const order = Array.isArray(s.section_order) ? s.section_order : ['summary', 'experience',
                'education', 'projects', 'skills', 'certificates', 'activities'
            ];
            const activeKeys = order.filter(k => s.sections?. [k] !== false);
            const avatarTag = (s.show_avatar !== false && p.avatar) ?
                `<div style="margin-bottom:8pt;"><img src="${p.avatar}" width="96" height="96" style="border-radius:48px; border:2px solid #e2e8f0;"></div>` :
                '';

            let bodyHtml = '';
            if (isTwoCol) {
                const isDarkSide = tpl === 'modern';
                const leftBg = isDarkSide ? color : (tpl === 'creative' ? '#f8fafc' : '#ffffff');
                const leftTextColor = isDarkSide ? '#ffffff' : '#1e293b';
                const leftKeys = activeKeys.filter(k => ['education', 'skills', 'certificates'].includes(
                    k));
                const rightKeys = activeKeys.filter(k => !['education', 'skills', 'certificates'].includes(
                    k));

                const contactsHtml = secTitle(L.contact, isDarkSide) + contactLines.map(c =>
                    `<div style="font-family:Arial,sans-serif; font-size:9.5pt; color:${isDarkSide ? '#f8fafc' : '#334155'}; margin-bottom:4pt;">• ${esc(c)}</div>`
                ).join('');

                const headerRow = tpl === 'creative' ?
                    `<tr><td colspan="2" bgcolor="${color}" style="background:${color}; padding:16pt; color:#ffffff;">
                            <div style="font-family:Arial,sans-serif; font-size:20pt; font-weight:bold; color:#ffffff;">${esc(p.full_name)}</div>
                            <div style="font-family:Arial,sans-serif; font-size:12pt; color:#f1f5f9; margin-top:2pt;">${esc(p.job_title)}</div>
                       </td></tr>` :
                    '';

                const leftHeader = isDarkSide ?
                    `${avatarTag}<div style="font-family:Arial,sans-serif; font-size:16pt; font-weight:bold; color:#ffffff;">${esc(p.full_name)}</div>
                       <div style="font-family:Arial,sans-serif; font-size:10.5pt; color:#e2e8f0; margin-bottom:10pt;">${esc(p.job_title)}</div>` :
                    (tpl === 'organic' ? avatarTag : '');

                const rightHeader = tpl === 'organic' ?
                    `<div style="font-family:Arial,sans-serif; font-size:20pt; font-weight:bold; color:#1e293b;">${esc(p.full_name)}</div>
                       <div style="font-family:Arial,sans-serif; font-size:12pt; font-weight:bold; color:${color}; margin:2pt 0 10pt 0;">${esc(p.job_title)}</div>` :
                    '';

                bodyHtml = `
                    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; width:100%;">
                        ${headerRow}
                        <tr valign="top">
                            <td width="34%" bgcolor="${leftBg}" style="width:34%; background:${leftBg}; color:${leftTextColor}; padding:14pt; vertical-align:top; border-right:${isDarkSide ? 'none' : '1pt solid #e2e8f0'};">
                                ${leftHeader}
                                ${contactsHtml}
                                ${leftKeys.map(k => renderBlock(k, isDarkSide)).join('')}
                            </td>
                            <td width="66%" style="width:66%; padding:14pt 16pt; vertical-align:top;">
                                ${rightHeader}
                                ${rightKeys.map(k => renderBlock(k, false)).join('')}
                            </td>
                        </tr>
                    </table>`;
            } else {
                bodyHtml = `
                    <div style="border-bottom:2pt solid ${color}; padding-bottom:10pt; margin-bottom:10pt;">
                        <div style="font-family:Arial,sans-serif; font-size:20pt; font-weight:bold; color:${color};">${esc(p.full_name)}</div>
                        <div style="font-family:Arial,sans-serif; font-size:12pt; font-weight:bold; color:#475569; margin-top:2pt;">${esc(p.job_title)}</div>
                        <div style="font-family:Arial,sans-serif; font-size:9.5pt; color:#64748b; margin-top:5pt;">${contactLines.map(esc).join(' &nbsp;|&nbsp; ')}</div>
                    </div>
                    ${activeKeys.map(k => renderBlock(k, false)).join('')}`;
            }

            const docHtml = `
                <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
                <head>
                    <meta charset="utf-8">
                    <title>${esc(cvName)}</title>
                    <style>
                        @page { size: A4; margin: 1.2cm; }
                        body { font-family: Arial, sans-serif; font-size: 10.5pt; line-height: 1.45; color: #1e293b; margin: 0; }
                    </style>
                </head>
                <body>${bodyHtml}</body>
                </html>`;

            const blob = new Blob(['\ufeff', docHtml], {
                type: 'application/msword;charset=utf-8'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = cvName.replace(/[^\p{L}\p{N}\s_-]/gu, '') + '.doc';
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        });
    })();
    </script>
</body>

</html>