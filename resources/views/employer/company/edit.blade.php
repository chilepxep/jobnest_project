@extends('layouts.contentNavbarLayout')

@section('title', 'Quản lý hồ sơ công ty')

@section('content')
@php
$statusMeta = \App\Models\Company::STATUSES[$company->trang_thai] ?? [
'label' => $company->trang_thai,
'badge' => 'bg-label-secondary',
];
$scales = \App\Models\Company::SCALES;
@endphp

<style>
.company-cover-box {
    position: relative;
    height: 200px;
    background: linear-gradient(135deg, #696cff 0%, #5a5fe0 55%, #03c3ec 100%);
    border-radius: 0.75rem 0.75rem 0 0;
    overflow: hidden;
}

.company-cover-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.company-cover-actions {
    position: absolute;
    top: 14px;
    right: 14px;
    display: flex;
    gap: 0.5rem;
}

.company-logo-box {
    position: relative;
    width: 104px;
    height: 104px;
    margin-top: -52px;
    border-radius: 0.75rem;
    border: 4px solid #fff;
    background: #fff;
    box-shadow: 0 4px 14px rgba(67, 89, 113, 0.16);
    overflow: hidden;
    flex-shrink: 0;
}

.company-logo-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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
            <h4 class="fw-bold mb-1">Hồ sơ công ty</h4>
            <p class="text-muted small mb-0">
                Xây dựng thương hiệu tuyển dụng chuyên nghiệp để thu hút ứng viên chất lượng.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $statusMeta['badge'] }} px-3 py-2">{{ $statusMeta['label'] }}</span>
            <span class="badge bg-label-info px-3 py-2">
                <i class="bx bx-heart me-1"></i>{{ number_format((int) $company->so_nguoi_theo_doi) }} người theo dõi
            </span>
        </div>
    </div>

    @if ($company->trang_thai === 'tu_choi' && $company->ly_do_tu_choi)
    <div class="alert alert-danger shadow-sm mb-4" role="alert">
        <div class="fw-bold mb-1"><i class="bx bx-error-circle me-1"></i>Hồ sơ doanh nghiệp bị từ chối phê duyệt</div>
        <div class="small">Lý do: {{ $company->ly_do_tu_choi }} — Vui lòng chỉnh sửa thông tin bên dưới và bấm Lưu để
            gửi duyệt lại.</div>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
        <div class="fw-bold mb-1"><i class="bx bx-error-circle me-1"></i>Vui lòng kiểm tra lại thông tin:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form method="POST" action="{{ route('employer.company.update') }}" enctype="multipart/form-data"
        id="companyProfileForm" data-districts-url="{{ url('/api/districts') }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="remove_logo" id="removeLogoInput" value="0">
        <input type="hidden" name="remove_cover" id="removeCoverInput" value="0">

        {{-- CARD 1: ẢNH BÌA & LOGO THƯƠNG HIỆU --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="company-cover-box">
                <img src="{{ $company->cover_full_url ?? '' }}" alt="Ảnh bìa công ty" id="coverPreviewImg"
                    class="{{ $company->cover_full_url ? '' : 'd-none' }}">

                <div class="company-cover-actions">
                    <label for="coverInput" class="btn btn-sm btn-light shadow-sm mb-0">
                        <i class="bx bx-camera me-1"></i> Đổi ảnh bìa
                    </label>
                    <button type="button" id="btnRemoveCover"
                        class="btn btn-sm btn-danger shadow-sm {{ $company->cover_full_url ? '' : 'd-none' }}"
                        title="Gỡ ảnh bìa">
                        <i class="bx bx-trash"></i>
                    </button>
                </div>
                <input type="file" id="coverInput" name="cover_image" class="d-none"
                    accept="image/png,image/jpeg,image/webp">
            </div>

            <div class="card-body pt-0">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3">
                    <div class="d-flex flex-wrap align-items-end gap-3">
                        <div class="company-logo-box">
                            <img src="{{ $company->logo_full_url }}" alt="Logo công ty" id="logoPreviewImg"
                                data-default="{{ asset('images/default-company.png') }}">
                        </div>

                        <div class="pt-2">
                            <h5 class="fw-bold mb-1">{{ $company->ten_cong_ty }}</h5>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <label for="logoInput" class="btn btn-xs btn-outline-primary mb-0">
                                    <i class="bx bx-upload me-1"></i> Tải lên Logo
                                </label>
                                <button type="button" id="btnRemoveLogo"
                                    class="btn btn-xs btn-outline-danger {{ $company->logo_url ? '' : 'd-none' }}">
                                    Gỡ Logo
                                </button>
                                <small class="text-muted">PNG, JPG, WEBP ≤ 2MB (tỷ lệ vuông 1:1 đẹp nhất)</small>
                            </div>
                            <input type="file" id="logoInput" name="logo" class="d-none"
                                accept="image/png,image/jpeg,image/webp">
                        </div>
                    </div>

                    <div class="small text-muted">
                        Đường dẫn công khai: <code>/cong-ty/{{ $company->slug }}</code>
                    </div>
                </div>

                @error('logo') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                @error('cover_image') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
            </div>
        </div>

        {{-- CARD 2: THÔNG TIN CHUNG & LIÊN HỆ --}}
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h6 class="fw-bold mb-0"><i class="bx bx-info-circle text-primary me-1"></i>Thông tin doanh
                            nghiệp</h6>
                    </div>
                    <div class="card-body mt-1">
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="ten_cong_ty" class="form-label small fw-semibold">
                                    Tên công ty <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="ten_cong_ty" name="ten_cong_ty"
                                    class="form-control @error('ten_cong_ty') is-invalid @enderror"
                                    value="{{ old('ten_cong_ty', $company->ten_cong_ty) }}" required>
                                @error('ten_cong_ty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="ma_so_thue" class="form-label small fw-semibold">Mã số thuế</label>
                                <input type="text" id="ma_so_thue" name="ma_so_thue"
                                    class="form-control @error('ma_so_thue') is-invalid @enderror"
                                    value="{{ old('ma_so_thue', $company->ma_so_thue) }}" maxlength="14"
                                    pattern="[0-9]{10}(-[0-9]{3})?"
                                    title="Nhập 10 chữ số (VD: 0312345678) hoặc 13 ký tự chi nhánh (VD: 0312345678-001)"
                                    placeholder="VD: 0312345678">
                                @error('ma_so_thue') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="industry_id" class="form-label small fw-semibold">Lĩnh vực hoạt động</label>
                                <select id="industry_id" name="industry_id"
                                    class="form-select @error('industry_id') is-invalid @enderror">
                                    <option value="">-- Chọn lĩnh vực --</option>
                                    @foreach ($industries as $ind)
                                    <option value="{{ $ind->id }}" @selected((string) old('industry_id', $company->
                                        industry_id) === (string) $ind->id)>
                                        {{ $ind->ten_nganh }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('industry_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="quy_mo" class="form-label small fw-semibold">Quy mô nhân sự</label>
                                <select id="quy_mo" name="quy_mo"
                                    class="form-select @error('quy_mo') is-invalid @enderror">
                                    <option value="">-- Chọn quy mô --</option>
                                    @foreach ($scales as $val => $label)
                                    <option value="{{ $val }}" @selected(old('quy_mo', $company->quy_mo) === $val)>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('quy_mo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="companyDescEditor" class="form-label small fw-semibold">
                                    Giới thiệu công ty, văn hóa & phúc lợi
                                </label>
                                <textarea id="companyDescEditor" name="mo_ta" rows="10"
                                    class="form-control @error('mo_ta') is-invalid @enderror">{{ old('mo_ta', $company->mo_ta) }}</textarea>
                                @error('mo_ta') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- CỘT PHẢI: LIÊN HỆ & ĐỊA CHỈ TRỤ SỞ --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h6 class="fw-bold mb-0"><i class="bx bx-phone-call text-success me-1"></i>Kênh liên hệ</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="website" class="form-label small fw-semibold">Website</label>
                            <input type="url" id="website" name="website"
                                class="form-control @error('website') is-invalid @enderror"
                                value="{{ old('website', $company->website) }}" maxlength="255"
                                pattern="https?://([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(/.*)?"
                                title="Nhập đường dẫn hợp lệ bắt đầu bằng http:// hoặc https://"
                                placeholder="https://congtycuaban.vn">
                            @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email_lien_he" class="form-label small fw-semibold">Email tuyển dụng</label>
                            <input type="email" id="email_lien_he" name="email_lien_he"
                                class="form-control @error('email_lien_he') is-invalid @enderror"
                                value="{{ old('email_lien_he', $company->email_lien_he) }}" maxlength="255"
                                placeholder="hr@congtycuaban.vn">
                            @error('email_lien_he') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-0">
                            <label for="hotline" class="form-label small fw-semibold">Hotline / Điện thoại</label>
                            <input type="tel" id="hotline" name="hotline"
                                class="form-control @error('hotline') is-invalid @enderror"
                                value="{{ old('hotline', $company->hotline) }}" maxlength="16"
                                pattern="((0|\+84)[1-9][0-9 .-]{8,13}|(1800|1900)[0-9 .-]{4,8})"
                                title="Nhập số di động (10 số), số bàn (11 số) hoặc tổng đài 1800/1900"
                                placeholder="VD: 028 1234 5678">
                            @error('hotline') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-bottom">
                        <h6 class="fw-bold mb-0"><i class="bx bx-map-pin text-danger me-1"></i>Địa chỉ trụ sở</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="provinceSelect" class="form-label small fw-semibold">Tỉnh / Thành phố</label>
                            <select id="provinceSelect" name="province_id"
                                class="form-select @error('province_id') is-invalid @enderror">
                                <option value="">-- Chọn Tỉnh / Thành --</option>
                                @foreach ($provinces as $prov)
                                <option value="{{ $prov->id }}" @selected((string) old('province_id', $company->
                                    province_id) === (string) $prov->id)>
                                    {{ $prov->ten_tinh }}
                                </option>
                                @endforeach
                            </select>
                            @error('province_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="districtSelect" class="form-label small fw-semibold">Quận / Huyện</label>
                            <select id="districtSelect" name="district_id"
                                class="form-select @error('district_id') is-invalid @enderror"
                                data-selected="{{ old('district_id', $company->district_id) }}">
                                <option value="">-- Chọn Quận / Huyện --</option>
                                @foreach ($districts as $dist)
                                <option value="{{ $dist->id }}" @selected((string) old('district_id', $company->
                                    district_id) === (string) $dist->id)>
                                    {{ $dist->ten_quan_huyen }}
                                </option>
                                @endforeach
                            </select>
                            @error('district_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-0">
                            <label for="dia_chi_chi_tiet" class="form-label small fw-semibold">Số nhà, tên đường</label>
                            <input type="text" id="dia_chi_chi_tiet" name="dia_chi_chi_tiet"
                                class="form-control @error('dia_chi_chi_tiet') is-invalid @enderror"
                                value="{{ old('dia_chi_chi_tiet', $company->dia_chi_chi_tiet) }}"
                                placeholder="VD: Tầng 8, Tòa nhà ABC, Quận 1">
                            @error('dia_chi_chi_tiet') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold shadow-sm">
                    <i class="bx bx-save me-1"></i> Lưu thay đổi hồ sơ
                </button>
            </div>
        </div>
    </form>
</div>

<script>
(function() {
    const TINYMCE_CDN = 'https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js';

    function isEditorMounted(textarea) {
        if (!textarea || !window.tinymce) return false;
        const editor = window.tinymce.get('companyDescEditor');
        const nextEl = textarea.nextElementSibling;
        return Boolean(
            editor &&
            editor.targetElm === textarea &&
            nextEl &&
            nextEl.classList.contains('tox-tinymce')
        );
    }

    function mountCompanyEditor() {
        const textarea = document.getElementById('companyDescEditor');
        if (!textarea || !window.tinymce) return;

        // Nếu editor đang gắn đúng vào thẻ textarea hiện tại thì không làm gì thêm
        if (isEditorMounted(textarea)) return;

        // Xóa triệt để instance cũ theo ID trong EditorManager (kể cả khi DOM vừa bị thay thế)
        const ghostEditor = window.tinymce.get('companyDescEditor');
        if (ghostEditor) {
            try {
                ghostEditor.remove();
            } catch (e) {
                ghostEditor.destroy();
            }
        }

        // Dọn khung .tox-tinymce thừa nếu còn sót lại cạnh textarea
        if (textarea.nextElementSibling?.classList.contains('tox-tinymce')) {
            textarea.nextElementSibling.remove();
        }
        textarea.style.display = '';

        window.tinymce.init({
            selector: '#companyDescEditor',
            height: 280,
            menubar: false,
            branding: false,
            statusbar: false,
            plugins: 'lists link',
            toolbar: 'undo redo | blocks | bold italic underline | forecolor | bullist numlist | link removeformat',
            content_style: 'body { font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 1.65; color: #374151; }',
            setup: function(editor) {
                editor.on('change keyup blur input', function() {
                    editor.save();
                });
            }
        });
    }

    function bootTinyMCE() {
        const textarea = document.getElementById('companyDescEditor');
        if (!textarea || isEditorMounted(textarea)) return;

        if (window.tinymce) {
            mountCompanyEditor();
            return;
        }

        let script = document.querySelector('script[data-tinymce-loader="1"]');
        if (!script) {
            script = document.createElement('script');
            script.src = TINYMCE_CDN;
            script.referrerPolicy = 'origin';
            script.dataset.tinymceLoader = '1';
            script.onload = mountCompanyEditor;
            document.head.appendChild(script);
        } else {
            script.addEventListener('load', mountCompanyEditor, {
                once: true
            });
        }
    }

    function initCompanyFormEvents() {
        const formEl = document.getElementById('companyProfileForm');
        if (!formEl || formEl.dataset.eventsBound === '1') return;
        formEl.dataset.eventsBound = '1';

        // 1. Live Preview & Gỡ Logo
        const logoInput = document.getElementById('logoInput');
        const logoImg = document.getElementById('logoPreviewImg');
        const removeLogoInput = document.getElementById('removeLogoInput');
        const btnRemoveLogo = document.getElementById('btnRemoveLogo');

        logoInput?.addEventListener('change', () => {
            const file = logoInput.files?. [0];
            if (!file) return;
            logoImg.src = URL.createObjectURL(file);
            removeLogoInput.value = '0';
            btnRemoveLogo?.classList.remove('d-none');
        });

        btnRemoveLogo?.addEventListener('click', () => {
            logoInput.value = '';
            logoImg.src = logoImg.dataset.default;
            removeLogoInput.value = '1';
            btnRemoveLogo.classList.add('d-none');
        });

        // 2. Live Preview & Gỡ Ảnh bìa
        const coverInput = document.getElementById('coverInput');
        const coverImg = document.getElementById('coverPreviewImg');
        const removeCoverInput = document.getElementById('removeCoverInput');
        const btnRemoveCover = document.getElementById('btnRemoveCover');

        coverInput?.addEventListener('change', () => {
            const file = coverInput.files?. [0];
            if (!file) return;
            coverImg.src = URL.createObjectURL(file);
            coverImg.classList.remove('d-none');
            removeCoverInput.value = '0';
            btnRemoveCover?.classList.remove('d-none');
        });

        btnRemoveCover?.addEventListener('click', () => {
            coverInput.value = '';
            coverImg.src = '';
            coverImg.classList.add('d-none');
            removeCoverInput.value = '1';
            btnRemoveCover.classList.add('d-none');
        });

        // 3. Load Quận/Huyện động theo Tỉnh/Thành
        const provinceSelect = document.getElementById('provinceSelect');
        const districtSelect = document.getElementById('districtSelect');
        const baseDistrictsUrl = formEl.dataset.districtsUrl;

        provinceSelect?.addEventListener('change', async () => {
            const provId = provinceSelect.value;
            districtSelect.innerHTML = '<option value="">-- Đang tải... --</option>';

            if (!provId) {
                districtSelect.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';
                return;
            }

            try {
                const res = await fetch(`${baseDistrictsUrl}/${provId}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const list = await res.json();
                districtSelect.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>' +
                    list.map(d => `<option value="${d.id}">${d.ten_quan_huyen}</option>`).join('');
            } catch (e) {
                districtSelect.innerHTML = '<option value="">-- Không tải được dữ liệu --</option>';
            }
        });
    }

    function bootAll() {
        initCompanyFormEvents();
        bootTinyMCE();
    }

    // Đồng bộ nội dung từ TinyMCE ra textarea ngay khi bấm nút Lưu hoặc Submit form
    if (!window.__companyProfileSyncBound) {
        window.__companyProfileSyncBound = true;

        const syncEditor = () => {
            if (window.tinymce) {
                window.tinymce.triggerSave();
            }
        };

        document.addEventListener('pointerdown', function(e) {
            if (e.target && e.target.closest('#companyProfileForm button[type="submit"]')) {
                syncEditor();
            }
        }, true);

        document.addEventListener('submit', function(e) {
            if (e.target && e.target.id === 'companyProfileForm') {
                syncEditor();
            }
        }, true);
    }

    // Theo dõi khi DOM thay thế thẻ #companyDescEditor chưa gắn editor
    if (!window.__companyProfileObserver) {
        let timer = null;
        window.__companyProfileObserver = new MutationObserver(() => {
            const textarea = document.getElementById('companyDescEditor');
            if (!textarea || isEditorMounted(textarea)) return;
            clearTimeout(timer);
            timer = setTimeout(bootAll, 60);
        });
        window.__companyProfileObserver.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootAll);
    } else {
        bootAll();
    }
})();
</script>
@endsection