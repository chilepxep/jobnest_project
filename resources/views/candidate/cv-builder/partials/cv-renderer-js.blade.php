<script>
(function() {
    const LEVEL_PERCENT = {
        co_ban: 40,
        trung_binh: 65,
        thanh_thao: 85,
        chuyen_gia: 100
    };

    function esc(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function mixHex(hex1, hex2, weight) {
        const parse = (h) => {
            let c = String(h || '').replace('#', '').trim();
            if (c.length === 3) c = c.split('').map(x => x + x).join('');
            if (!/^[0-9a-fA-F]{6}$/.test(c)) return [105, 108, 255];
            return [
                parseInt(c.slice(0, 2), 16),
                parseInt(c.slice(2, 4), 16),
                parseInt(c.slice(4, 6), 16)
            ];
        };
        const a = parse(hex1);
        const b = parse(hex2);
        const toHex = (n) => Math.round(n).toString(16).padStart(2, '0');
        return '#' +
            toHex(a[0] * weight + b[0] * (1 - weight)) +
            toHex(a[1] * weight + b[1] * (1 - weight)) +
            toHex(a[2] * weight + b[2] * (1 - weight));
    }

    function initials(name) {
        const parts = String(name || 'CV').trim().split(/\s+/).filter(Boolean);
        if (!parts.length) return 'CV';
        if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
        return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase();
    }

    function renderAvatar(personal, lightFallback) {
        if (personal.avatar) {
            return `<img src="${esc(personal.avatar)}" alt="${esc(personal.full_name)}" class="cv-avatar-img">`;
        }
        return `<div class="cv-avatar-fallback ${lightFallback ? 'is-light' : ''}">${esc(initials(personal.full_name))}</div>`;
    }

    function contactItems(p, showIcons) {
        const rows = [{
                icon: 'bx-phone',
                val: p.phone
            },
            {
                icon: 'bx-envelope',
                val: p.email
            },
            {
                icon: 'bx-cake',
                val: p.dob
            },
            {
                icon: 'bx-map',
                val: p.address
            },
            {
                icon: 'bx-globe',
                val: p.website
            },
        ].filter(r => r.val && String(r.val).trim() !== '');

        return rows.map(r => {
            const ic = showIcons ? `<i class="bx ${r.icon}"></i>` : '';
            return `<div class="cv-contact-line">${ic}<span>${esc(r.val)}</span></div>`;
        }).join('');
    }

    function contactInline(p, showIcons) {
        const rows = [{
                icon: 'bx-phone',
                val: p.phone
            },
            {
                icon: 'bx-envelope',
                val: p.email
            },
            {
                icon: 'bx-cake',
                val: p.dob
            },
            {
                icon: 'bx-map',
                val: p.address
            },
            {
                icon: 'bx-globe',
                val: p.website
            },
        ].filter(r => r.val && String(r.val).trim() !== '');

        return rows.map(r => {
            const ic = showIcons ? `<i class="bx ${r.icon}" style="margin-right:4px;"></i>` : '';
            return `<span>${ic}${esc(r.val)}</span>`;
        }).join('');
    }

    function renderSectionItems(key, data, L, mode) {
        if (key === 'summary') {
            if (!data.summary) return '';
            return `<div class="cv-desc-text" style="margin-top:0;">${esc(data.summary)}</div>`;
        }

        if (key === 'experience') {
            if (!data.experiences?.length) return '';
            return data.experiences.map(item => {
                if (mode === '2col') {
                    return `
                        <div class="cv-item-block cv-row-2col">
                            <div class="cv-row-date">${esc(item.period)}</div>
                            <div class="cv-row-body">
                                <div style="font-weight:700; color:#0f172a;">${esc(item.company)}</div>
                                <div style="font-weight:600; color:var(--cv-color);">${esc(item.position)}</div>
                                ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                            </div>
                        </div>`;
                }
                const wrapClass = mode === 'timeline' ? 'cv-item-block cv-tl-item' : 'cv-item-block';
                return `
                    <div class="${wrapClass}">
                        <div style="display:flex; justify-content:space-between; gap:10px; align-items:baseline;">
                            <div style="font-weight:700; color:#0f172a;">${esc(item.position)}</div>
                            <div style="font-size:0.86em; color:#64748b; white-space:nowrap;">${esc(item.period)}</div>
                        </div>
                        <div style="font-weight:600; color:var(--cv-color); font-size:0.94em;">${esc(item.company)}</div>
                        ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                    </div>`;
            }).join('');
        }

        if (key === 'education') {
            if (!data.educations?.length) return '';
            return data.educations.map(item => {
                const sub = [item.major, item.degree].filter(Boolean).join(' · ');
                if (mode === 'sidebar') {
                    return `
                        <div class="cv-item-block" style="margin-bottom:10px;">
                            <div style="font-weight:700; color:#fff;">${esc(item.school)}</div>
                            ${sub ? `<div style="font-size:0.9em; opacity:0.9;">${esc(sub)}</div>` : ''}
                            <div style="font-size:0.84em; opacity:0.75;">${esc(item.period)}</div>
                        </div>`;
                }
                if (mode === '2col') {
                    return `
                        <div class="cv-item-block cv-row-2col">
                            <div class="cv-row-date">${esc(item.period)}</div>
                            <div class="cv-row-body">
                                <div style="font-weight:700; color:#0f172a;">${esc(item.school)}</div>
                                ${sub ? `<div style="font-weight:600; color:#475569;">${esc(sub)}</div>` : ''}
                                ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                            </div>
                        </div>`;
                }
                const wrapClass = mode === 'timeline' ? 'cv-item-block cv-tl-item' : 'cv-item-block';
                return `
                    <div class="${wrapClass}">
                        <div style="display:flex; justify-content:space-between; gap:10px; align-items:baseline;">
                            <div style="font-weight:700; color:#0f172a;">${esc(item.school)}</div>
                            <div style="font-size:0.86em; color:#64748b; white-space:nowrap;">${esc(item.period)}</div>
                        </div>
                        ${sub ? `<div style="font-weight:600; color:var(--cv-color); font-size:0.94em;">${esc(sub)}</div>` : ''}
                        ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                    </div>`;
            }).join('');
        }

        if (key === 'projects') {
            if (!data.projects?.length) return '';
            return data.projects.map(item => {
                const meta = [
                    item.role ? `${L.role_prefix}: ${item.role}` : '',
                    item.tech ? `${L.tech_prefix}: ${item.tech}` : ''
                ].filter(Boolean).join(' | ');
                if (mode === '2col') {
                    return `
                        <div class="cv-item-block cv-row-2col">
                            <div class="cv-row-date">${esc(item.period)}</div>
                            <div class="cv-row-body">
                                <div style="font-weight:700; color:#0f172a;">${esc(item.name)}</div>
                                ${meta ? `<div style="font-size:0.9em; color:var(--cv-color); font-weight:500;">${esc(meta)}</div>` : ''}
                                ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                            </div>
                        </div>`;
                }
                const wrapClass = mode === 'timeline' ? 'cv-item-block cv-tl-item' : 'cv-item-block';
                return `
                    <div class="${wrapClass}">
                        <div style="display:flex; justify-content:space-between; gap:10px; align-items:baseline;">
                            <div style="font-weight:700; color:#0f172a;">${esc(item.name)}</div>
                            <div style="font-size:0.86em; color:#64748b; white-space:nowrap;">${esc(item.period)}</div>
                        </div>
                        ${meta ? `<div style="font-size:0.9em; color:var(--cv-color); font-weight:500;">${esc(meta)}</div>` : ''}
                        ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                    </div>`;
            }).join('');
        }

        if (key === 'skills') {
            if (!data.skills?.length) return '';
            if (mode === 'sidebar') {
                return data.skills.map(sk => {
                    const pct = LEVEL_PERCENT[sk.level] || 70;
                    const lvl = (L.skill_levels && L.skill_levels[sk.level]) ? L.skill_levels[sk
                        .level] : '';
                    return `
                        <div style="margin-bottom:9px;">
                            <div style="display:flex; justify-content:space-between; font-size:0.9em;">
                                <span>${esc(sk.name)}</span>
                                <span style="opacity:0.8; font-size:0.85em;">${esc(lvl)}</span>
                            </div>
                            <div class="cv-skill-bar"><div class="cv-skill-fill" style="width:${pct}%;"></div></div>
                        </div>`;
                }).join('');
            }
            return `<div style="display:flex; flex-wrap:wrap; gap:7px;">` + data.skills.map(sk => {
                const lvl = (L.skill_levels && L.skill_levels[sk.level]) ? L.skill_levels[sk.level] :
                    '';
                return `<span class="cv-skill-chip">${esc(sk.name)}${lvl ? ` <small>· ${esc(lvl)}</small>` : ''}</span>`;
            }).join('') + `</div>`;
        }

        if (key === 'certificates') {
            if (!data.certificates?.length) return '';
            return data.certificates.map(item => `
                <div class="cv-item-block" style="display:flex; justify-content:space-between; gap:10px;">
                    <div>
                        <span style="font-weight:600; color:#0f172a;">${esc(item.name)}</span>
                        ${item.org ? `<span style="color:#64748b;"> — ${esc(item.org)}</span>` : ''}
                    </div>
                    <span style="color:#64748b; font-size:0.88em; white-space:nowrap;">${esc(item.year)}</span>
                </div>`).join('');
        }

        if (key === 'activities') {
            if (!data.activities?.length) return '';
            return data.activities.map(item => `
                <div class="cv-item-block">
                    <div style="display:flex; justify-content:space-between; gap:10px;">
                        <span style="font-weight:700; color:#0f172a;">${esc(item.title)}</span>
                        <span style="color:#64748b; font-size:0.88em; white-space:nowrap;">${esc(item.period)}</span>
                    </div>
                    ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                </div>`).join('');
        }

        return '';
    }

    function renderSheet(payload, labelsMap, fontsMap) {
        const s = payload.settings || {};
        const p = payload.personal || {};
        const tpl = s.template || 'modern';
        const lang = (s.lang && labelsMap[s.lang]) ? s.lang : 'vi';
        const L = labelsMap[lang];
        const fontCss = (fontsMap[s.font] && fontsMap[s.font].css) ? fontsMap[s.font].css :
            "'Be Vietnam Pro', sans-serif";
        const order = Array.isArray(s.section_order) ? s.section_order : ['summary', 'experience', 'education',
            'projects', 'skills', 'certificates', 'activities'
        ];
        const enabled = s.sections || {};
        const activeKeys = order.filter(k => enabled[k] !== false);

        const baseColor = s.color || '#696cff';
        const waveMain = mixHex(baseColor, '#7d93a1', 0.32);
        const waveSub = mixHex(baseColor, '#b8c2b4', 0.20);
        const borderSoft = mixHex(baseColor, '#e2e8f0', 0.55);

        const sheetStyle =
            `--cv-color:${esc(baseColor)}; --cv-wave-main:${waveMain}; --cv-wave-sub:${waveSub}; --cv-border-soft:${borderSoft}; --cv-font:${fontCss}; --cv-size:${Number(s.font_size || 13)}px; --cv-leading:${Number(s.line_height || 1.55)};`;

        let innerHtml = '';

        if (tpl === 'modern') {
            const sideKeys = activeKeys.filter(k => k === 'education' || k === 'skills');
            const mainKeys = activeKeys.filter(k => k !== 'education' && k !== 'skills');

            const sideHtml = sideKeys.map(k => {
                const body = renderSectionItems(k, payload, L, 'sidebar');
                return body ?
                    `<div class="cv-side-section"><div class="cv-side-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            const mainHtml = mainKeys.map(k => {
                const body = renderSectionItems(k, payload, L, 'default');
                return body ?
                    `<div class="cv-main-section"><div class="cv-main-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            innerHtml = `
                <div class="cv-tpl-modern">
                    <aside class="cv-sidebar">
                        ${s.show_avatar !== false ? `<div class="cv-avatar-wrap">${renderAvatar(p, false)}</div>` : ''}
                        <div class="cv-name">${esc(p.full_name || 'Họ và tên')}</div>
                        <div class="cv-role">${esc(p.job_title || '')}</div>
                        <div class="cv-side-section">
                            <div class="cv-side-title">${esc(L.contact)}</div>
                            ${contactItems(p, s.show_icons !== false)}
                        </div>
                        ${sideHtml}
                    </aside>
                    <main class="cv-main">${mainHtml}</main>
                </div>`;
        } else if (tpl === 'classic') {
            const sectionsHtml = activeKeys.map(k => {
                const body = renderSectionItems(k, payload, L, '2col');
                return body ?
                    `<div class="cv-section"><div class="cv-section-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            innerHtml = `
                <div class="cv-tpl-classic">
                    <header class="cv-header">
                        ${s.show_avatar !== false ? `<div class="cv-avatar-wrap">${renderAvatar(p, true)}</div>` : ''}
                        <div style="flex:1; min-width:0;">
                            <div class="cv-name">${esc(p.full_name || 'Họ và tên')}</div>
                            <div class="cv-role">${esc(p.job_title || '')}</div>
                            <div class="cv-contact-grid">${contactItems(p, s.show_icons !== false)}</div>
                        </div>
                    </header>
                    ${sectionsHtml}
                </div>`;
        } else if (tpl === 'minimal') {
            const sectionsHtml = activeKeys.map(k => {
                const body = renderSectionItems(k, payload, L, '2col');
                return body ?
                    `<div class="cv-section"><div class="cv-section-bar">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            innerHtml = `
                <div class="cv-tpl-minimal">
                    <header class="cv-header">
                        ${s.show_avatar !== false ? `<div class="cv-avatar-wrap">${renderAvatar(p, true)}</div>` : ''}
                        <div>
                            <div class="cv-name">${esc(p.full_name || 'Họ và tên')}</div>
                            <div class="cv-role">${esc(p.job_title || '')}</div>
                            <div class="cv-contact-inline">${contactInline(p, s.show_icons !== false)}</div>
                        </div>
                    </header>
                    ${sectionsHtml}
                </div>`;
        } else if (tpl === 'creative') {
            const leftKeys = activeKeys.filter(k => ['summary', 'skills', 'certificates'].includes(k));
            const rightKeys = activeKeys.filter(k => !['summary', 'skills', 'certificates'].includes(k));

            const leftHtml = leftKeys.map(k => {
                const body = renderSectionItems(k, payload, L, 'default');
                return body ?
                    `<div style="margin-bottom:18px;"><div class="cv-sec-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            const rightHtml = rightKeys.map(k => {
                const body = renderSectionItems(k, payload, L, 'default');
                return body ?
                    `<div style="margin-bottom:18px;"><div class="cv-sec-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            innerHtml = `
                <div class="cv-tpl-creative">
                    <header class="cv-banner">
                        ${s.show_avatar !== false ? `<div class="cv-avatar-wrap">${renderAvatar(p, false)}</div>` : ''}
                        <div style="flex:1; min-width:0;">
                            <div class="cv-name">${esc(p.full_name || 'Họ và tên')}</div>
                            <div class="cv-role">${esc(p.job_title || '')}</div>
                            <div class="cv-banner-contacts">${contactInline(p, s.show_icons !== false)}</div>
                        </div>
                    </header>
                    <div class="cv-body">
                        <aside class="cv-col-left">${leftHtml}</aside>
                        <main class="cv-col-right">${rightHtml}</main>
                    </div>
                </div>`;
        } else if (tpl === 'organic') {
            const leftKeys = activeKeys.filter(k => ['education', 'skills', 'certificates'].includes(k));
            const rightKeys = activeKeys.filter(k => ['experience', 'projects', 'activities'].includes(k));

            const renderOrganicSection = (key) => {
                if (key === 'education') {
                    if (!payload.educations?.length) return '';
                    return payload.educations.map(item => `
                        <div class="cv-item-block">
                            <div class="cv-accent-head">${esc(item.school)}${item.period ? ` | ${esc(item.period)}` : ''}</div>
                            ${item.major ? `<div style="font-size:0.93em;"><strong>Chuyên ngành:</strong> ${esc(item.major)}</div>` : ''}
                            ${item.degree ? `<div style="font-size:0.93em;"><strong>Xếp loại:</strong> ${esc(item.degree)}</div>` : ''}
                            ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                        </div>`).join('');
                }
                if (key === 'skills') {
                    if (!payload.skills?.length) return '';
                    return payload.skills.map(sk => {
                        const lvl = (L.skill_levels && L.skill_levels[sk.level]) ?
                            ` (${L.skill_levels[sk.level]})` : '';
                        return `<div class="cv-skill-plain">${esc(sk.name)}<span style="color:#64748b; font-size:0.88em;">${esc(lvl)}</span></div>`;
                    }).join('');
                }
                if (key === 'certificates') {
                    if (!payload.certificates?.length) return '';
                    return payload.certificates.map(item => `
                        <div class="cv-item-block">
                            ${item.year ? `<div class="cv-accent-head">${esc(item.year)}</div>` : ''}
                            <div style="font-size:0.93em; color:#334155;">${esc(item.name)}${item.org ? ` - ${esc(item.org)}` : ''}</div>
                        </div>`).join('');
                }
                if (key === 'experience') {
                    if (!payload.experiences?.length) return '';
                    return payload.experiences.map(item => `
                        <div class="cv-item-block">
                            <div class="cv-accent-head">${esc(item.company)}${item.period ? ` | ${esc(item.period)}` : ''}</div>
                            <div style="font-weight:700; color:#0f172a; margin-bottom:4px;">${esc(item.position)}</div>
                            ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                        </div>`).join('');
                }
                if (key === 'projects') {
                    if (!payload.projects?.length) return '';
                    return payload.projects.map(item => `
                        <div class="cv-item-block">
                            <div class="cv-accent-head">${esc(item.name)}${item.period ? ` | ${esc(item.period)}` : ''}</div>
                            ${item.role ? `<div style="font-weight:700; color:#0f172a;">${esc(item.role)}${item.tech ? ` · <span style="font-weight:500; color:#475569;">${esc(item.tech)}</span>` : ''}</div>` : ''}
                            ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                        </div>`).join('');
                }
                if (key === 'activities') {
                    if (!payload.activities?.length) return '';
                    return payload.activities.map(item => `
                        <div class="cv-item-block">
                            <div class="cv-accent-head">${esc(item.title)}${item.period ? ` | ${esc(item.period)}` : ''}</div>
                            ${item.desc ? `<div class="cv-desc-text">${esc(item.desc)}</div>` : ''}
                        </div>`).join('');
                }
                return '';
            };

            const leftHtml = leftKeys.map(k => {
                const body = renderOrganicSection(k);
                return body ?
                    `<div class="cv-sec-block"><div class="cv-sec-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            const rightHtml = rightKeys.map(k => {
                const body = renderOrganicSection(k);
                return body ?
                    `<div class="cv-sec-block"><div class="cv-sec-title">${esc(L[k])}</div>${body}</div>` :
                    '';
            }).join('');

            const waveSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="390" height="268" viewBox="0 0 390 268" fill="none">
                <defs>
                    <pattern id="d" width="16" height="16" patternUnits="userSpaceOnUse">
                        <circle cx="4" cy="4" r="1.4" fill="rgba(255,255,255,0.45)"/>
                    </pattern>
                </defs>
                <path fill="${waveMain}" d="M 0 0 L 348 0 C 296 34, 274 88, 258 148 C 240 212, 198 242, 140 242 C 74 242, 26 218, 0 184 Z"/>
                <path fill="url(#d)" d="M 0 0 L 348 0 C 296 34, 274 88, 258 148 C 240 212, 198 242, 140 242 C 74 242, 26 218, 0 184 Z"/>
                <path fill="${waveSub}" d="M 0 156 C 46 168, 74 198, 82 232 C 58 250, 26 258, 0 256 Z"/>
            </svg>`;
            const waveDataUri = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(waveSvg);

            innerHtml = `
                <div class="cv-tpl-organic">
                    <img class="cv-organic-wave-svg" src="${waveDataUri}" alt="">

                    <header class="cv-header">
                        ${s.show_avatar !== false ? `<div class="cv-avatar-wrap">${renderAvatar(p, true)}</div>` : ''}
                        <div class="cv-header-info">
                            <div class="cv-name">${esc(p.full_name || 'Họ và tên')}</div>
                            <div class="cv-role">${esc(p.job_title || '')}</div>
                            ${enabled.summary !== false && payload.summary ? `<div class="cv-header-summary">${esc(payload.summary)}</div>` : ''}
                        </div>
                    </header>

                    <div class="cv-body">
                        <aside class="cv-col-left">
                            <div class="cv-sec-block">
                                <div class="cv-sec-title">${esc(L.contact)}</div>
                                ${contactItems(p, s.show_icons !== false)}
                            </div>
                            ${leftHtml}
                        </aside>
                        <main class="cv-col-right">${rightHtml}</main>
                    </div>
                </div>`;
        } else {
            // Timeline
            const sectionsHtml = activeKeys.map(k => {
                const isTimeline = ['experience', 'education', 'projects'].includes(k);
                const body = renderSectionItems(k, payload, L, isTimeline ? 'timeline' : 'default');
                if (!body) return '';
                return `
                    <div class="cv-section">
                        <div class="cv-section-title">${esc(L[k])}</div>
                        ${isTimeline ? `<div class="cv-tl-list">${body}</div>` : body}
                    </div>`;
            }).join('');

            innerHtml = `
                <div class="cv-tpl-timeline">
                    <header class="cv-header">
                        <div style="flex:1; min-width:0;">
                            <div class="cv-name">${esc(p.full_name || 'Họ và tên')}</div>
                            <div class="cv-role">${esc(p.job_title || '')}</div>
                            <div style="display:flex; flex-wrap:wrap; gap:4px 16px; font-size:0.9em; color:#475569;">
                                ${contactInline(p, s.show_icons !== false)}
                            </div>
                        </div>
                        ${s.show_avatar !== false ? `<div class="cv-avatar-wrap">${renderAvatar(p, true)}</div>` : ''}
                    </header>
                    ${sectionsHtml}
                </div>`;
        }

        return `<div class="cv-sheet" style="${sheetStyle}">${innerHtml}</div>`;
    }

    function applySmartPdfPagination(sheetEl) {
        if (!sheetEl) return;

        // Khổ A4 quy đổi chính xác theo chiều rộng 794px (297 / 210 * 794)
        const PAGE_H = 1122.94;
        const TOP_MARGIN = 44; // ~11.5mm khoảng thở đầu trang 2 trở đi
        const BOTTOM_MARGIN = 44; // ~11.5mm khoảng thở đáy mỗi trang

        const HEADING_SEL = '.cv-sec-title, .cv-section-title, .cv-main-title, .cv-side-title, .cv-section-bar';
        const BLOCK_SEL = HEADING_SEL + ', .cv-item-block, .cv-skill-plain, .cv-contact-line';

        const blocks = Array.from(sheetEl.querySelectorAll(BLOCK_SEL));

        blocks.forEach((el) => {
            const sheetTop = sheetEl.getBoundingClientRect().top;
            const rect = el.getBoundingClientRect();
            const relTop = rect.top - sheetTop;
            const blockH = rect.height;

            // Bỏ qua nếu khối quá dài hơn cả 1 trang A4
            if (blockH <= 0 || blockH > (PAGE_H - TOP_MARGIN - BOTTOM_MARGIN)) return;

            const pageIdx = Math.floor(relTop / PAGE_H);
            const pageBottomLimit = (pageIdx + 1) * PAGE_H - BOTTOM_MARGIN;

            // Nếu là tiêu đề mục: cộng thêm 48px để không bị đứng trơ trọi ở cuối trang
            const isHeading = el.matches(HEADING_SEL);
            const effectiveBottom = relTop + blockH + (isHeading ? 48 : 0);

            if (effectiveBottom > pageBottomLimit) {
                const nextPageTop = (pageIdx + 1) * PAGE_H + TOP_MARGIN;
                const pushPx = Math.ceil(nextPageTop - relTop);
                const currentMt = parseFloat(window.getComputedStyle(el).marginTop) || 0;
                el.style.marginTop = (currentMt + pushPx) + 'px';
            }
        });
    }

    window.JobNestCvRenderer = {
        renderSheet,
        applySmartPdfPagination
    };
})();
</script>