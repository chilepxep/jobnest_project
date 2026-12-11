@extends('layouts.contentNavbarLayout')

@section('title', 'Tìm kiếm ứng viên')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Header & Số lượt mở khóa lẻ --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tìm kiếm ứng viên</h4>
            <p class="text-muted small mb-0">
                Lọc hồ sơ theo ngành nghề, kỹ năng, khu vực và trình độ. Thông tin liên hệ sẽ hiển thị sau khi mở khóa.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-label-info fs-6 py-2 px-3">
                <i class="bx bx-user-check me-1"></i>
                Còn {{ number_format($quotaSummary['single_cv_remaining'] ?? 0) }} lượt Xem CV lẻ
            </span>
            <a href="{{ route('employer.packages.index', ['loai' => 'xem_cv']) }}" class="btn btn-primary btn-sm">
                <i class="bx bx-cart-add me-1"></i> Mua thêm lượt
            </a>
        </div>
    </div>

    {{-- Khối bộ lọc đa tiêu chí --}}
    @php
    $selectedSkillIds = array_map('intval', $filters['skill_ids'] ?? []);
    $selectedSkills = $skills->whereIn('id', $selectedSkillIds);
    $activeFilterCount = collect([
    $filters['q'] !== '',
    filled($filters['industry_id']),
    filled($filters['province_id']),
    !empty($selectedSkillIds),
    filled($filters['education']),
    filled($filters['min_exp']),
    ])->filter()->count();
    @endphp

    <div class="card border-0 shadow-sm mb-4 candidate-filter-card">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('employer.candidates.index') }}" id="candidateFilterForm">
                {{-- HÀNG 1: THANH TÌM KIẾM CHÍNH --}}
                <div class="row g-3 align-items-center mb-3">
                    <div class="col-lg-8 col-xl-9">
                        <div class="input-group input-group-merge">
                            <span class="input-group-text bg-white border-end-0 text-primary">
                                <i class="bx bx-search fs-5"></i>
                            </span>
                            <input type="text" name="q" value="{{ $filters['q'] }}"
                                class="form-control form-control-lg border-start-0 ps-1"
                                placeholder="Nhập vị trí mong muốn, tên ứng viên hoặc từ khóa chuyên môn...">
                        </div>
                    </div>
                    <div class="col-lg-4 col-xl-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1 fw-semibold">
                            <i class="bx bx-search-alt me-1"></i> Tìm kiếm
                        </button>
                        <a href="{{ route('employer.candidates.index') }}" class="btn btn-outline-secondary btn-lg px-3"
                            title="Xóa tất cả bộ lọc">
                            <i class="bx bx-reset"></i>
                        </a>
                    </div>
                </div>

                <hr class="my-3 text-light">

                {{-- HÀNG 2: 4 BỘ LỌC CỐT LÕI CHIA ĐỀU 4 CỘT --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-semibold text-body mb-1">
                            <i class="bx bx-briefcase-alt-2 text-primary me-1"></i>Ngành nghề / Lĩnh vực
                        </label>
                        <select name="industry_id" class="form-select">
                            <option value="">Tất cả ngành nghề</option>
                            @foreach ($industries as $ind)
                            <option value="{{ $ind->id }}" @selected((string)$filters['industry_id']===(string)$ind->
                                id)>
                                {{ $ind->ten_nganh ?? $ind->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-semibold text-body mb-1">
                            <i class="bx bx-map text-danger me-1"></i>Khu vực
                        </label>
                        <select name="province_id" class="form-select">
                            <option value="">Toàn quốc</option>
                            @foreach ($provinces as $prov)
                            <option value="{{ $prov->id }}" @selected((string)$filters['province_id']===(string)$prov->
                                id)>
                                {{ $prov->ten_tinh }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-semibold text-body mb-1">
                            <i class="bx bx-graduation text-info me-1"></i>Trình độ học vấn
                        </label>
                        <select name="education" class="form-select">
                            <option value="">Tất cả trình độ</option>
                            @foreach (\App\Models\Candidate::EDUCATION_LABELS as $val => $label)
                            <option value="{{ $val }}" @selected($filters['education']===$val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label class="form-label fw-semibold text-body mb-1">
                            <i class="bx bx-time-five text-warning me-1"></i>Kinh nghiệm tối thiểu
                        </label>
                        <select name="min_exp" class="form-select">
                            <option value="">Không yêu cầu</option>
                            @foreach ([1, 2, 3, 5, 7, 10] as $yr)
                            <option value="{{ $yr }}" @selected((string)$filters['min_exp']===(string)$yr)>
                                Từ {{ $yr }} năm trở lên
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- HÀNG 3: CHỌN NHIỀU KỸ NĂNG DẠNG DROPDOWN + TAG --}}
                <div class="row g-3 align-items-center">
                    <div class="col-lg-6">
                        <label class="form-label fw-semibold text-body mb-1">
                            <i class="bx bx-code-alt text-success me-1"></i>Kỹ năng chuyên môn
                        </label>
                        <div class="dropdown w-100" data-bs-auto-close="outside">
                            <button type="button"
                                class="form-select text-start d-flex justify-content-between align-items-center"
                                id="skillDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                <span id="skillDropdownLabel" class="text-truncate">
                                    @if ($selectedSkills->isNotEmpty())
                                    Đã chọn {{ $selectedSkills->count() }} kỹ năng
                                    @else
                                    Chọn kỹ năng (có thể chọn nhiều)...
                                    @endif
                                </span>
                            </button>
                            <div class="dropdown-menu w-100 p-3 shadow-lg border">
                                {{-- Thanh tìm kiếm cố định ở trên cùng, không bị trôi khi cuộn --}}
                                <div class="input-group input-group-sm mb-2">
                                    <span class="input-group-text bg-light"><i class="bx bx-search"></i></span>
                                    <input type="text" id="skillSearchInput" class="form-control"
                                        placeholder="Gõ để lọc nhanh kỹ năng...">
                                </div>

                                {{-- Chỉ cuộn phần danh sách kỹ năng --}}
                                <div style="max-height: 240px; overflow-y: auto; overflow-x: hidden;">
                                    <div class="row g-1 mx-0" id="skillCheckboxList">
                                        @foreach ($skills as $skill)
                                        @php
                                        $skillName = $skill->ten_ky_nang ?? $skill->name;
                                        $isChecked = in_array((int)$skill->id, $selectedSkillIds, true);
                                        @endphp
                                        <div class="col-sm-6 px-1 skill-option-item"
                                            data-name="{{ mb_strtolower($skillName) }}">
                                            <label
                                                class="d-flex align-items-center gap-2 py-1 px-2 rounded hover-bg-light cursor-pointer mb-0">
                                                <input class="form-check-input m-0 flex-shrink-0 skill-checkbox"
                                                    type="checkbox" name="skill_ids[]" value="{{ $skill->id }}"
                                                    data-label="{{ $skillName }}" @checked($isChecked)>
                                                <span class="small text-truncate">{{ $skillName }}</span>
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Hiển thị các kỹ năng đang chọn dạng tag + thông tin bộ lọc --}}
                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-1 pt-lg-4" id="selectedSkillsPreview">
                            @foreach ($selectedSkills as $sk)
                            <span class="badge bg-label-primary d-inline-flex align-items-center gap-1 py-2 px-2">
                                {{ $sk->ten_ky_nang ?? $sk->name }}
                                <i class="bx bx-x cursor-pointer remove-skill-tag" data-id="{{ $sk->id }}"></i>
                            </span>
                            @endforeach
                        </div>

                        @if ($activeFilterCount > 0)
                        <div class="small text-muted mt-2">
                            Đang áp dụng <strong>{{ $activeFilterCount }}</strong> tiêu chí lọc ·
                            Tìm thấy <strong>{{ number_format($candidates->total()) }}</strong> hồ sơ phù hợp.
                            <a href="{{ route('employer.candidates.index') }}" class="text-danger ms-1">Xóa bộ lọc</a>
                        </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Danh sách kết quả ứng viên --}}
    <div class="row g-3">
        @forelse ($candidates as $candidate)
        @php
        $isUnlocked = isset($unlockedIds[$candidate->id]);
        @endphp
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column">
                    {{-- Thông tin cơ bản --}}
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="avatar avatar-md flex-shrink-0">
                            <span class="avatar-initial rounded-circle bg-label-primary">
                                {{ mb_strtoupper(mb_substr($candidate->ho_ten ?? 'U', 0, 1)) }}
                            </span>
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <a href="{{ route('employer.candidates.show', $candidate) }}"
                                class="fw-bold text-body d-block text-truncate">
                                {{ $candidate->ho_ten ?? 'Ứng viên #' . $candidate->id }}
                            </a>
                            @php
                            $statusLabel = \App\Models\Candidate::JOB_SEARCH_STATUSES[$candidate->trang_thai_tim_viec]
                            ?? 'Chưa cập nhật trạng thái';
                            $statusColor = match ($candidate->trang_thai_tim_viec) {
                            'san_sang_phong_van' => 'text-success',
                            'dang_tim_viec' => 'text-primary',
                            default => 'text-muted',
                            };
                            @endphp

                            <div class="small fw-medium {{ $statusColor }} text-truncate">
                                <i class="bx bxs-circle me-1"
                                    style="font-size: 0.45rem; vertical-align: middle;"></i>{{ $statusLabel }}
                            </div>
                            <div class="small text-muted mt-1">
                                <i class="bx bx-map me-1"></i>{{ $candidate->province?->ten_tinh ?? 'Toàn quốc' }}
                                @if (isset($candidate->so_nam_kinh_nghiem))
                                <span class="mx-1">•</span>{{ $candidate->so_nam_kinh_nghiem }} năm KN
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Kỹ năng --}}
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        @foreach ($candidate->skills->take(5) as $sk)
                        <span class="badge bg-label-secondary">{{ $sk->ten_ky_nang ?? $sk->name }}</span>
                        @endforeach
                        @if ($candidate->skills->count() > 5)
                        <span class="badge bg-label-light text-muted">+{{ $candidate->skills->count() - 5 }}</span>
                        @endif
                    </div>

                    {{-- Khối thông tin liên hệ (Đã mở khóa vs Đang che) --}}
                    <div class="rounded p-2 mb-3 small {{ $isUnlocked ? 'bg-label-success' : 'bg-light border' }}">
                        @if ($isUnlocked)
                        <div class="fw-semibold text-success mb-1">
                            <i class="bx bx-lock-open-alt me-1"></i>Đã mở khóa liên hệ
                        </div>
                        <div><i class="bx bx-phone me-1"></i>{{ $candidate->user?->phone ?? 'Chưa cập nhật' }}</div>
                        <div class="text-truncate"><i
                                class="bx bx-envelope me-1"></i>{{ $candidate->user?->email ?? 'Chưa cập nhật' }}</div>
                        @else
                        <div class="text-muted">
                            <i class="bx bx-lock-alt me-1 text-warning"></i><strong>Liên hệ đang bị ẩn</strong>
                        </div>
                        <div class="text-muted">SĐT: 09** *** *** · Email: ***@***.***</div>
                        @endif
                    </div>

                    {{-- Nút hành động --}}
                    <div class="mt-auto d-flex gap-2">
                        <a href="{{ route('employer.candidates.show', $candidate) }}"
                            class="btn btn-outline-primary btn-sm flex-grow-1">
                            Xem hồ sơ
                        </a>

                        @if (!$isUnlocked)
                        @if (($quotaSummary['single_cv_remaining'] ?? 0) > 0)
                        <form method="POST" action="{{ route('employer.candidates.unlock', $candidate) }}"
                            onsubmit="return confirm('Trừ 1 lượt Xem CV lẻ để mở khóa SĐT & Email của ứng viên này?');">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="bx bx-lock-open me-1"></i>Mở khóa
                            </button>
                        </form>
                        @else
                        <a href="{{ route('employer.packages.index', ['loai' => 'xem_cv']) }}"
                            class="btn btn-warning btn-sm">
                            Mua lượt
                        </a>
                        @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div
                    class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5 text-muted">
                    <i class="bx bx-user-x fs-1 mb-3"></i>
                    <div>
                        Không tìm thấy ứng viên nào phù hợp với bộ lọc hiện tại.
                    </div>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    @if ($candidates->hasPages())
    <div class="mt-4">{{ $candidates->links() }}</div>
    @endif
</div>
@endsection