@extends('layouts.candidate')

@section('title', 'Hồ sơ cá nhân')

@push('styles')
<style>
.profile-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #fff;
}

.avatar-preview-wrap {
    width: 96px;
    height: 96px;
    border-radius: 50%;
    border: 3px solid var(--brand-soft);
    overflow: hidden;
    background: #f3f4f6;
}

.avatar-preview-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.industry-chip-input {
    display: none;
}

.industry-chip-label {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.38rem 0.85rem;
    border-radius: 999px;
    border: 1px solid #dfe3e8;
    background: #fff;
    color: #4b5563;
    font-size: 0.83rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s ease;
    user-select: none;
}

.industry-chip-label:hover {
    border-color: var(--brand);
    color: var(--brand);
}

.industry-chip-input:checked+.industry-chip-label {
    background: var(--brand);
    border-color: var(--brand);
    color: #fff;
}
</style>
@endpush

@section('content')
<section class="py-4 bg-surface">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">Hồ sơ cá nhân ứng viên</h1>
                <p class="small text-muted mb-0">
                    Hoàn thiện đầy đủ thông tin bắt buộc để mở khóa tính năng ứng tuyển và tự động điền khi tạo CV
                    online.
                </p>
            </div>
            <a href="{{ route('candidate.jobs.index') }}" class="btn btn-pill-outline btn-sm px-3">
                <i class="bx bx-search me-1"></i>Tìm việc làm
            </a>
        </div>

        <div class="row g-4">
            {{-- ==================== CỘT TRÁI: AVATAR + TIẾN ĐỘ HỒ SƠ ==================== --}}
            <div class="col-lg-4">
                {{-- Card ảnh đại diện & tóm tắt --}}
                <div class="profile-card p-4 text-center mb-4">
                    <div class="avatar-preview-wrap mx-auto mb-3">
                        <img src="{{ $user->avatar_full_url }}" alt="{{ $candidate->ho_ten }}" id="avatarPreviewImg">
                    </div>

                    <h5 class="fw-bold mb-1">{{ $candidate->ho_ten }}</h5>
                    <div class="small text-muted mb-2">{{ $user->email }}</div>
                    <span class="badge bg-brand-soft text-brand rounded-pill px-3 py-2 mb-3">
                        {{ $jobSearchStatuses[$candidate->trang_thai_tim_viec] ?? 'Đang tìm việc' }}
                    </span>

                    <div class="d-flex justify-content-center gap-2">
                        <label for="avatarInput" class="btn btn-sm btn-outline-primary rounded-pill px-3 mb-0"
                            style="cursor: pointer;">
                            <i class="bx bx-camera me-1"></i>Đổi ảnh
                        </label>

                        @if ($user->avatar_url)
                        <form method="POST" action="{{ route('candidate.profile.avatar.destroy') }}"
                            onsubmit="return confirm('Bạn muốn gỡ ảnh đại diện hiện tại?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                Gỡ ảnh
                            </button>
                        </form>
                        @endif
                    </div>
                    <div class="small text-muted mt-2" style="font-size: 0.76rem;">
                        Định dạng JPG, PNG, WEBP — tối đa 2MB. Bấm <strong>Lưu hồ sơ</strong> để áp dụng ảnh mới.
                    </div>
                </div>

                {{-- Card Tiến độ hoàn thiện & Điều kiện ứng tuyển --}}
                <div class="profile-card p-4 sticky-lg-top" style="top: 96px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Mức độ hoàn thiện</h6>
                        <span class="fw-bold text-brand">{{ $completion['percent'] }}%</span>
                    </div>

                    <div class="progress rounded-pill mb-3" style="height: 8px;">
                        <div class="progress-bar {{ $completion['can_apply'] ? 'bg-success' : 'bg-primary' }}"
                            role="progressbar"
                            style="--progress-width: {{ min(100, max(0, (int) $completion['percent'])) }}%; width: var(--progress-width);">
                        </div>
                    </div>
                    @if ($completion['can_apply'])
                    <div class="alert alert-success border-0 rounded-3 small mb-3">
                        <i class="bx bx-check-shield me-1"></i>
                        <strong>Đủ điều kiện ứng tuyển!</strong> Hồ sơ của bạn đã hoàn thành đủ các mục bắt buộc.
                    </div>
                    @else
                    <div class="alert alert-warning border-0 rounded-3 small mb-3">
                        <i class="bx bx-error-circle me-1"></i>
                        <strong>Chưa đủ điều kiện ứng tuyển</strong>
                        ({{ $completion['required_done'] }}/{{ $completion['required_total'] }} mục bắt buộc).
                    </div>

                    <div class="small fw-semibold text-dark mb-2">Cần bổ sung để mở khóa ứng tuyển:</div>
                    <ul class="list-unstyled small text-muted d-flex flex-column gap-1 mb-3">
                        @foreach ($completion['missing_required'] as $item)
                        <li><i class="bx bx-x-circle text-danger me-1"></i>{{ $item }}</li>
                        @endforeach
                    </ul>
                    @endif

                    @if (! empty($completion['missing_recommended']))
                    <div class="border-top pt-3">
                        <div class="small fw-semibold text-muted mb-2">Khuyến nghị thêm để gây ấn tượng:</div>
                        <ul class="list-unstyled small text-muted d-flex flex-column gap-1 mb-0">
                            @foreach ($completion['missing_recommended'] as $item)
                            <li><i class="bx bx-plus-circle text-brand me-1"></i>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ==================== CỘT PHẢI: FORM THÔNG TIN HỒ SƠ ==================== --}}
            <div class="col-lg-8">
                <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data"
                    novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Input file ẩn liên kết với nút "Đổi ảnh" ở cột trái --}}
                    <input type="file" id="avatarInput" name="avatar" accept="image/jpeg,image/png,image/webp"
                        class="d-none">

                    @error('avatar')
                    <div class="alert alert-danger border-0 rounded-3 small mb-3">{{ $message }}</div>
                    @enderror

                    {{-- Khối 1: Thông tin cá nhân & Liên hệ --}}
                    <div class="profile-card p-4 mb-4">
                        <h6 class="fw-bold mb-3 border-start border-4 border-primary ps-3">
                            1. Thông tin cá nhân & Liên hệ
                        </h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="ho_ten" class="form-label small fw-semibold">
                                    Họ và tên <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="ho_ten" name="ho_ten"
                                    value="{{ old('ho_ten', $candidate->ho_ten) }}"
                                    class="form-control rounded-3 @error('ho_ten') is-invalid @enderror" required>
                                @error('ho_ten')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">
                                    Số điện thoại <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                                    class="form-control rounded-3 @error('phone') is-invalid @enderror"
                                    placeholder="09xxxxxxxx" required>
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="ngay_sinh" class="form-label small fw-semibold">
                                    Ngày sinh <span class="text-danger">*</span>
                                </label>
                                <input type="date" id="ngay_sinh" name="ngay_sinh"
                                    value="{{ old('ngay_sinh', $candidate->ngay_sinh?->format('Y-m-d')) }}"
                                    class="form-control rounded-3 @error('ngay_sinh') is-invalid @enderror" required>
                                @error('ngay_sinh')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="gioi_tinh" class="form-label small fw-semibold">
                                    Giới tính <span class="text-danger">*</span>
                                </label>
                                <select id="gioi_tinh" name="gioi_tinh"
                                    class="form-select rounded-3 @error('gioi_tinh') is-invalid @enderror" required>
                                    <option value="">-- Chọn giới tính --</option>
                                    @foreach ($genders as $key => $label)
                                    <option value="{{ $key }}" @selected(old('gioi_tinh', $candidate->gioi_tinh) ===
                                        $key)>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('gioi_tinh')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="profileProvince" class="form-label small fw-semibold">
                                    Tỉnh / Thành phố <span class="text-danger">*</span>
                                </label>
                                <select id="profileProvince" name="province_id"
                                    data-district-url="{{ route('api.districts', ['province_id' => '__ID__']) }}"
                                    class="form-select rounded-3 @error('province_id') is-invalid @enderror" required>
                                    <option value="">-- Chọn Tỉnh / Thành phố --</option>
                                    @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}" @selected(old('province_id', $candidate->
                                        province_id) == $province->id)>
                                        {{ $province->ten_tinh }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('province_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="profileDistrict" class="form-label small fw-semibold">
                                    Quận / Huyện <span class="text-danger">*</span>
                                </label>
                                <select id="profileDistrict" name="district_id"
                                    class="form-select rounded-3 @error('district_id') is-invalid @enderror"
                                    {{ old('province_id', $candidate->province_id) ? '' : 'disabled' }} required>
                                    <option value="">-- Chọn Quận / Huyện --</option>
                                    @foreach ($districts as $district)
                                    <option value="{{ $district->id }}" @selected(old('district_id', $candidate->
                                        district_id) == $district->id)>
                                        {{ $district->ten_quan_huyen }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('district_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="dia_chi_chi_tiet" class="form-label small fw-semibold">
                                    Địa chỉ chi tiết <span class="text-muted fw-normal">(không bắt buộc)</span>
                                </label>
                                <input type="text" id="dia_chi_chi_tiet" name="dia_chi_chi_tiet"
                                    value="{{ old('dia_chi_chi_tiet', $candidate->dia_chi_chi_tiet) }}"
                                    class="form-control rounded-3 @error('dia_chi_chi_tiet') is-invalid @enderror"
                                    placeholder="Số nhà, tên đường, phường/xã...">
                                @error('dia_chi_chi_tiet')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Khối 2: Định hướng nghề nghiệp --}}
                    <div class="profile-card p-4 mb-4">
                        <h6 class="fw-bold mb-3 border-start border-4 border-primary ps-3">
                            2. Định hướng & Thông tin nghề nghiệp
                        </h6>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="trang_thai_tim_viec" class="form-label small fw-semibold">
                                    Trạng thái tìm việc <span class="text-danger">*</span>
                                </label>
                                <select id="trang_thai_tim_viec" name="trang_thai_tim_viec"
                                    class="form-select rounded-3 @error('trang_thai_tim_viec') is-invalid @enderror"
                                    required>
                                    @foreach ($jobSearchStatuses as $key => $label)
                                    <option value="{{ $key }}" @selected(old('trang_thai_tim_viec', $candidate->
                                        trang_thai_tim_viec) === $key)>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('trang_thai_tim_viec')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="trinh_do_hoc_van" class="form-label small fw-semibold">
                                    Trình độ học vấn cao nhất <span class="text-danger">*</span>
                                </label>
                                <select id="trinh_do_hoc_van" name="trinh_do_hoc_van"
                                    class="form-select rounded-3 @error('trinh_do_hoc_van') is-invalid @enderror"
                                    required>
                                    <option value="">-- Chọn trình độ --</option>
                                    @foreach ($educationLabels as $key => $label)
                                    <option value="{{ $key }}" @selected(old('trinh_do_hoc_van', $candidate->
                                        trinh_do_hoc_van) === $key)>
                                        {{ $label }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('trinh_do_hoc_van')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="so_nam_kinh_nghiem" class="form-label small fw-semibold">
                                    Số năm kinh nghiệm <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" id="so_nam_kinh_nghiem" name="so_nam_kinh_nghiem" step="0.5"
                                        min="0" max="50"
                                        value="{{ old('so_nam_kinh_nghiem', $candidate->so_nam_kinh_nghiem) }}"
                                        class="form-control rounded-start-3 @error('so_nam_kinh_nghiem') is-invalid @enderror"
                                        placeholder="Nhập 0 nếu chưa có" required>
                                    <span class="input-group-text rounded-end-3 bg-surface small">năm</span>
                                    @error('so_nam_kinh_nghiem')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="muc_luong_mong_muon" class="form-label small fw-semibold">
                                    Mức lương mong muốn (VNĐ/tháng) <span class="text-danger">*</span>
                                </label>
                                <input type="number" id="muc_luong_mong_muon" name="muc_luong_mong_muon" step="500000"
                                    min="1000000" max="500000000"
                                    value="{{ old('muc_luong_mong_muon', $candidate->muc_luong_mong_muon) }}"
                                    class="form-control rounded-3 @error('muc_luong_mong_muon') is-invalid @enderror"
                                    placeholder="Ví dụ: 15000000" required>
                                <div class="form-text small text-brand fw-medium" id="salaryFormattedHint"></div>
                                @error('muc_luong_mong_muon')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="muc_tieu_nghe_nghiep" class="form-label small fw-semibold">
                                    Mục tiêu nghề nghiệp <span class="text-danger">*</span>
                                </label>
                                <textarea id="muc_tieu_nghe_nghiep" name="muc_tieu_nghe_nghiep" rows="4"
                                    class="form-control rounded-3 @error('muc_tieu_nghe_nghiep') is-invalid @enderror"
                                    placeholder="Tóm tắt định hướng nghề nghiệp ngắn hạn, dài hạn và thế mạnh nổi bật của bạn..."
                                    required>{{ old('muc_tieu_nghe_nghiep', $candidate->muc_tieu_nghe_nghiep) }}</textarea>
                                @error('muc_tieu_nghe_nghiep')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Khối 3: Ngành nghề quan tâm --}}
                    <div class="profile-card p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0 border-start border-4 border-primary ps-3">
                                3. Ngành nghề quan tâm <span class="text-danger">*</span>
                            </h6>
                            <span class="small text-muted">Chọn 1 – 5 ngành</span>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($industries as $industry)
                            <input type="checkbox" class="industry-chip-input" id="industry_{{ $industry->id }}"
                                name="industry_ids[]" value="{{ $industry->id }}" @checked(in_array((int) $industry->id,
                            $selectedIndustryIds, true))>
                            <label class="industry-chip-label" for="industry_{{ $industry->id }}">
                                {{ $industry->ten_nganh }}
                            </label>
                            @endforeach
                        </div>

                        @error('industry_ids')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        @error('industry_ids.*')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <button type="submit" class="btn btn-brand rounded-3 px-4 py-2">
                            <i class="bx bx-save me-1"></i>Lưu thông tin hồ sơ
                        </button>
                    </div>
                </form>

                {{-- ==================== KHỐI 4: KỸ NĂNG CHUYÊN MÔN ==================== --}}
                <div class="profile-card p-4 mt-4" id="section-skills">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold mb-0 border-start border-4 border-primary ps-3">
                            4. Kỹ năng chuyên môn
                        </h6>
                        <span class="small text-muted">{{ $candidate->skills->count() }} kỹ năng đã thêm</span>
                    </div>

                    {{-- Form thêm / cập nhật kỹ năng nhanh --}}
                    <form method="POST" action="{{ route('candidate.profile.skills.store') }}"
                        class="row g-2 align-items-end mb-3">
                        @csrf
                        <div class="col-md-6">
                            <label for="skill_id" class="form-label small fw-semibold">Chọn kỹ năng</label>
                            <select id="skill_id" name="skill_id"
                                class="form-select form-select-sm rounded-3 @error('skill_id') is-invalid @enderror"
                                required>
                                <option value="">-- Chọn kỹ năng --</option>
                                @foreach ($allSkills as $sk)
                                <option value="{{ $sk->id }}" @selected(old('skill_id')==$sk->id)>
                                    {{ $sk->ten_ky_nang }}
                                </option>
                                @endforeach
                            </select>
                            @error('skill_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="muc_do" class="form-label small fw-semibold">Mức độ</label>
                            <select id="muc_do" name="muc_do"
                                class="form-select form-select-sm rounded-3 @error('muc_do') is-invalid @enderror"
                                required>
                                @foreach ($skillLevels as $key => $label)
                                <option value="{{ $key }}" @selected(old('muc_do', 'trung_binh' )===$key)>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                            @error('muc_do')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-brand btn-sm rounded-3 py-1">
                                <i class="bx bx-plus"></i> Lưu
                            </button>
                        </div>
                    </form>

                    {{-- Danh sách kỹ năng hiện có --}}
                    @if ($candidate->skills->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($candidate->skills as $skill)
                        @php
                        $levelKey = $skill->pivot->muc_do ?? 'trung_binh';
                        $levelLabel = $skillLevels[$levelKey] ?? $levelKey;
                        @endphp
                        <div
                            class="d-inline-flex align-items-center gap-2 border rounded-pill px-3 py-1 bg-surface small">
                            <span class="fw-semibold text-dark">{{ $skill->ten_ky_nang }}</span>
                            <span class="badge bg-brand-soft text-brand rounded-pill fw-normal">{{ $levelLabel }}</span>
                            <form method="POST" action="{{ route('candidate.profile.skills.destroy', $skill->id) }}"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link p-0 text-muted text-decoration-none lh-1"
                                    title="Gỡ kỹ năng">
                                    <i class="bx bx-x fs-6"></i>
                                </button>
                            </form>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-3 bg-surface rounded-3 small text-muted">
                        Bạn chưa thêm kỹ năng nào. Bổ sung kỹ năng sẽ giúp hồ sơ nổi bật hơn với nhà tuyển dụng.
                    </div>
                    @endif
                </div>

                {{-- ==================== KHỐI 5: KINH NGHIỆM LÀM VIỆC ==================== --}}
                <div class="profile-card p-4 mt-4" id="section-experiences">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold mb-0 border-start border-4 border-primary ps-3">
                            5. Kinh nghiệm làm việc
                        </h6>
                        <button type="button" class="btn btn-sm btn-pill-outline py-1 px-3" id="btnAddExperience"
                            data-store-url="{{ route('candidate.profile.experiences.store') }}" data-bs-toggle="modal"
                            data-bs-target="#experienceModal">
                            <i class="bx bx-plus me-1"></i>Thêm kinh nghiệm
                        </button>
                    </div>

                    @forelse ($candidate->experiences as $exp)
                    <div class="border rounded-3 p-3 {{ !$loop->last ? 'mb-3' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-bold text-dark">{{ $exp->vi_tri_cong_viec }}</div>
                                <div class="small text-brand fw-medium">{{ $exp->ten_cong_ty }}</div>
                                <div class="small text-muted mt-1">
                                    <i class="bx bx-calendar me-1"></i>
                                    {{ $exp->tu_thang?->format('m/Y') }} –
                                    @if ($exp->dang_lam_viec)
                                    <span class="badge bg-success bg-opacity-10 text-success">Hiện tại</span>
                                    @else
                                    {{ $exp->den_thang?->format('m/Y') }}
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-light text-primary btn-edit-experience"
                                    title="Chỉnh sửa" data-bs-toggle="modal" data-bs-target="#experienceModal"
                                    data-action="{{ route('candidate.profile.experiences.update', $exp->id) }}"
                                    data-company="{{ $exp->ten_cong_ty }}" data-position="{{ $exp->vi_tri_cong_viec }}"
                                    data-from="{{ $exp->tu_thang?->format('Y-m') }}"
                                    data-to="{{ $exp->den_thang?->format('Y-m') }}"
                                    data-current="{{ $exp->dang_lam_viec ? '1' : '0' }}"
                                    data-desc="{{ $exp->mo_ta_cong_viec }}">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                <form method="POST"
                                    action="{{ route('candidate.profile.experiences.destroy', $exp->id) }}"
                                    onsubmit="return confirm('Xóa mục kinh nghiệm này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Xóa">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @if ($exp->mo_ta_cong_viec)
                        <div class="small text-muted mt-2 pt-2 border-top" style="white-space: pre-line;">
                            {{ $exp->mo_ta_cong_viec }}</div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4 bg-surface rounded-3 small text-muted">
                        Chưa có kinh nghiệm làm việc nào. Nếu bạn đã đi làm hoặc thực tập, hãy bổ sung để gây ấn tượng
                        với nhà tuyển dụng.
                    </div>
                    @endforelse
                </div>

                {{-- ==================== KHỐI 6: QUÁ TRÌNH HỌC VẤN ==================== --}}
                <div class="profile-card p-4 mt-4" id="section-educations">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <h6 class="fw-bold mb-0 border-start border-4 border-primary ps-3">
                            6. Quá trình học vấn
                        </h6>
                        <button type="button" class="btn btn-sm btn-pill-outline py-1 px-3" id="btnAddEducation"
                            data-store-url="{{ route('candidate.profile.educations.store') }}" data-bs-toggle="modal"
                            data-bs-target="#educationModal">
                            <i class="bx bx-plus me-1"></i>Thêm học vấn
                        </button>
                    </div>

                    @forelse ($candidate->educations as $edu)
                    <div class="border rounded-3 p-3 {{ !$loop->last ? 'mb-3' : '' }}">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-bold text-dark">{{ $edu->ten_truong }}</div>
                                <div class="small text-brand fw-medium">
                                    {{ $edu->chuyen_nganh ?: 'Chưa cập nhật chuyên ngành' }}
                                    @if ($edu->bang_cap)
                                    · <span class="text-muted">{{ $edu->bang_cap }}</span>
                                    @endif
                                </div>
                                <div class="small text-muted mt-1">
                                    <i class="bx bx-calendar me-1"></i>
                                    {{ $edu->tu_nam }} –
                                    @if ($edu->dang_hoc)
                                    <span class="badge bg-success bg-opacity-10 text-success">Đang theo học</span>
                                    @else
                                    {{ $edu->den_nam }}
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" class="btn btn-sm btn-light text-primary btn-edit-education"
                                    title="Chỉnh sửa" data-bs-toggle="modal" data-bs-target="#educationModal"
                                    data-action="{{ route('candidate.profile.educations.update', $edu->id) }}"
                                    data-school="{{ $edu->ten_truong }}" data-major="{{ $edu->chuyen_nganh }}"
                                    data-degree="{{ $edu->bang_cap }}" data-from="{{ $edu->tu_nam }}"
                                    data-to="{{ $edu->den_nam }}" data-current="{{ $edu->dang_hoc ? '1' : '0' }}"
                                    data-desc="{{ $edu->mo_ta }}">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                <form method="POST"
                                    action="{{ route('candidate.profile.educations.destroy', $edu->id) }}"
                                    onsubmit="return confirm('Xóa mục học vấn này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light text-danger" title="Xóa">
                                        <i class="bx bx-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @if ($edu->mo_ta)
                        <div class="small text-muted mt-2 pt-2 border-top" style="white-space: pre-line;">
                            {{ $edu->mo_ta }}</div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-4 bg-surface rounded-3 small text-muted">
                        Chưa có thông tin học vấn. Hãy thêm trường học / chứng chỉ đào tạo của bạn.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ==================== MODAL THÊM / SỬA KINH NGHIỆM ==================== --}}
<div class="modal fade" id="experienceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" id="experienceForm" action="{{ route('candidate.profile.experiences.store') }}">
                @csrf
                <input type="hidden" name="_method" id="expMethodInput" value="POST">

                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="expModalTitle">Thêm kinh nghiệm làm việc</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Vị trí công việc <span
                                class="text-danger">*</span></label>
                        <input type="text" name="vi_tri_cong_viec" id="expPosition" class="form-control rounded-3"
                            placeholder="Ví dụ: Lập trình viên PHP / Laravel" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên công ty <span
                                class="text-danger">*</span></label>
                        <input type="text" name="ten_cong_ty" id="expCompany" class="form-control rounded-3"
                            placeholder="Ví dụ: Công ty TNHH ABC" required>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Từ tháng <span
                                    class="text-danger">*</span></label>
                            <input type="month" name="tu_thang" id="expFrom" class="form-control rounded-3" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Đến tháng</label>
                            <input type="month" name="den_thang" id="expTo" class="form-control rounded-3">
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="dang_lam_viec" id="expCurrent" value="1">
                        <label class="form-check-label small" for="expCurrent">Tôi đang làm việc tại đây</label>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Mô tả công việc & thành tựu</label>
                        <textarea name="mo_ta_cong_viec" id="expDesc" rows="4" class="form-control rounded-3"
                            placeholder="Nêu các đầu việc chính, dự án nổi bật hoặc kết quả đạt được..."></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-brand rounded-3 px-4">Lưu kinh nghiệm</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL THÊM / SỬA HỌC VẤN ==================== --}}
<div class="modal fade" id="educationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" id="educationForm" action="{{ route('candidate.profile.educations.store') }}">
                @csrf
                <input type="hidden" name="_method" id="eduMethodInput" value="POST">

                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="eduModalTitle">Thêm quá trình học vấn</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tên trường / Cơ sở đào tạo <span
                                class="text-danger">*</span></label>
                        <input type="text" name="ten_truong" id="eduSchool" class="form-control rounded-3"
                            placeholder="Ví dụ: Đại học Công nghệ Thông tin" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label class="form-label small fw-semibold">Chuyên ngành</label>
                            <input type="text" name="chuyen_nganh" id="eduMajor" class="form-control rounded-3"
                                placeholder="Ví dụ: Kỹ thuật phần mềm">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold">Bằng cấp / Xếp loại</label>
                            <input type="text" name="bang_cap" id="eduDegree" class="form-control rounded-3"
                                placeholder="Ví dụ: Cử nhân - Giỏi">
                        </div>
                    </div>
                    <div class="row g-3 mb-2">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Từ năm <span
                                    class="text-danger">*</span></label>
                            <input type="number" name="tu_nam" id="eduFrom" min="1950" max="{{ now()->year + 1 }}"
                                class="form-control rounded-3" placeholder="2020" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Đến năm</label>
                            <input type="number" name="den_nam" id="eduTo" min="1950" max="{{ now()->year + 10 }}"
                                class="form-control rounded-3" placeholder="2024">
                        </div>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="dang_hoc" id="eduCurrent" value="1">
                        <label class="form-check-label small" for="eduCurrent">Tôi đang theo học tại đây</label>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Mô tả thêm (GPA, học bổng, hoạt động...)</label>
                        <textarea name="mo_ta" id="eduDesc" rows="3" class="form-control rounded-3"></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-brand rounded-3 px-4">Lưu học vấn</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// 1. Live preview ảnh đại diện trước khi bấm Lưu
const avatarInput = document.getElementById('avatarInput');
const avatarPreviewImg = document.getElementById('avatarPreviewImg');
if (avatarInput && avatarPreviewImg) {
    avatarInput.addEventListener('change', function() {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = e => {
            avatarPreviewImg.src = e.target.result;
        };
        reader.readAsDataURL(file);
    });
}

// 2. Tải Quận/Huyện động theo Tỉnh/Thành
const provinceSelect = document.getElementById('profileProvince');
const districtSelect = document.getElementById('profileDistrict');
const districtApiTemplate = provinceSelect ? provinceSelect.dataset.districtUrl : '';

if (provinceSelect && districtSelect) {
    provinceSelect.addEventListener('change', async function() {
        const provinceId = this.value;
        districtSelect.innerHTML = '<option value="">-- Chọn Quận / Huyện --</option>';

        if (!provinceId) {
            districtSelect.disabled = true;
            return;
        }

        districtSelect.disabled = true;
        try {
            const res = await fetch(districtApiTemplate.replace('__ID__', provinceId));
            if (!res.ok) throw new Error('Failed to load districts');
            const data = await res.json();

            data.forEach(item => {
                const opt = document.createElement('option');
                opt.value = item.id;
                opt.textContent = item.ten_quan_huyen;
                districtSelect.appendChild(opt);
            });
            districtSelect.disabled = false;
        } catch (e) {
            districtSelect.disabled = false;
        }
    });
}

// 3. Hiển thị định dạng tiền VNĐ trực tiếp bên dưới ô Mức lương mong muốn
const salaryInput = document.getElementById('muc_luong_mong_muon');
const salaryHint = document.getElementById('salaryFormattedHint');

function updateSalaryHint() {
    if (!salaryInput || !salaryHint) return;
    const val = parseInt(salaryInput.value, 10);
    if (!isNaN(val) && val > 0) {
        salaryHint.textContent = 'Tương đương: ' + val.toLocaleString('vi-VN') + ' VNĐ / tháng';
    } else {
        salaryHint.textContent = '';
    }
}
if (salaryInput) {
    salaryInput.addEventListener('input', updateSalaryHint);
    updateSalaryHint();
}

// 4. Giới hạn chọn tối đa 5 ngành nghề quan tâm ngay trên giao diện
const industryCheckboxes = document.querySelectorAll('.industry-chip-input');
industryCheckboxes.forEach(cb => {
    cb.addEventListener('change', function() {
        const checkedCount = document.querySelectorAll('.industry-chip-input:checked').length;
        if (checkedCount > 5) {
            this.checked = false;
            alert('Bạn chỉ được chọn tối đa 5 ngành nghề quan tâm.');
        }
    });
});


// 5. Điều khiển Modal Kinh nghiệm làm việc (Thêm & Sửa)
const expForm = document.getElementById('experienceForm');
const expMethod = document.getElementById('expMethodInput');
const expTitle = document.getElementById('expModalTitle');
const expCurrent = document.getElementById('expCurrent');
const expTo = document.getElementById('expTo');

function syncExpCurrentState() {
    if (!expCurrent || !expTo) return;
    expTo.disabled = expCurrent.checked;
    expTo.required = !expCurrent.checked;
    if (expCurrent.checked) expTo.value = '';
}
if (expCurrent) expCurrent.addEventListener('change', syncExpCurrentState);

const btnAddExp = document.getElementById('btnAddExperience');
if (btnAddExp && expForm) {
    btnAddExp.addEventListener('click', function() {
        expForm.action = this.dataset.storeUrl;
        expMethod.value = 'POST';
        expTitle.textContent = 'Thêm kinh nghiệm làm việc';
        expForm.reset();
        syncExpCurrentState();
    });
}

document.querySelectorAll('.btn-edit-experience').forEach(btn => {
    btn.addEventListener('click', function() {
        expForm.action = this.dataset.action;
        expMethod.value = 'PUT';
        expTitle.textContent = 'Chỉnh sửa kinh nghiệm làm việc';
        document.getElementById('expCompany').value = this.dataset.company || '';
        document.getElementById('expPosition').value = this.dataset.position || '';
        document.getElementById('expFrom').value = this.dataset.from || '';
        document.getElementById('expTo').value = this.dataset.to || '';
        expCurrent.checked = this.dataset.current === '1';
        document.getElementById('expDesc').value = this.dataset.desc || '';
        syncExpCurrentState();
    });
});

// 6. Điều khiển Modal Quá trình học vấn (Thêm & Sửa)
const eduForm = document.getElementById('educationForm');
const eduMethod = document.getElementById('eduMethodInput');
const eduTitle = document.getElementById('eduModalTitle');
const eduCurrent = document.getElementById('eduCurrent');
const eduTo = document.getElementById('eduTo');

function syncEduCurrentState() {
    if (!eduCurrent || !eduTo) return;
    eduTo.disabled = eduCurrent.checked;
    eduTo.required = !eduCurrent.checked;
    if (eduCurrent.checked) eduTo.value = '';
}
if (eduCurrent) eduCurrent.addEventListener('change', syncEduCurrentState);

const btnAddEdu = document.getElementById('btnAddEducation');
if (btnAddEdu && eduForm) {
    btnAddEdu.addEventListener('click', function() {
        eduForm.action = this.dataset.storeUrl;
        eduMethod.value = 'POST';
        eduTitle.textContent = 'Thêm quá trình học vấn';
        eduForm.reset();
        syncEduCurrentState();
    });
}

document.querySelectorAll('.btn-edit-education').forEach(btn => {
    btn.addEventListener('click', function() {
        eduForm.action = this.dataset.action;
        eduMethod.value = 'PUT';
        eduTitle.textContent = 'Chỉnh sửa quá trình học vấn';
        document.getElementById('eduSchool').value = this.dataset.school || '';
        document.getElementById('eduMajor').value = this.dataset.major || '';
        document.getElementById('eduDegree').value = this.dataset.degree || '';
        document.getElementById('eduFrom').value = this.dataset.from || '';
        document.getElementById('eduTo').value = this.dataset.to || '';
        eduCurrent.checked = this.dataset.current === '1';
        document.getElementById('eduDesc').value = this.dataset.desc || '';
        syncEduCurrentState();
    });
});
</script>
@endpush