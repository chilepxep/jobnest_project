@extends('layouts.candidate')

@section('title', 'Tìm kiếm việc làm')

@push('styles')
<style>
.filter-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #fff;
}

.job-item-card {
    border: 1px solid #eceef1;
    border-radius: 1rem;
    background: #fff;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.job-item-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 26px rgba(56, 69, 81, 0.08);
    border-color: var(--brand-border);
}

.job-item-card.is-highlight {
    border-color: var(--brand);
    background: linear-gradient(180deg, #fafaff 0%, #ffffff 100%);
}

.company-logo-box {
    width: 64px;
    height: 64px;
    border-radius: 0.75rem;
    border: 1px solid #eceef1;
    background: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
}

.company-logo-box img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    padding: 4px;
}

.job-title-clamp {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
}
</style>
@endpush

@section('content')
@php
$safeRoute = fn (string $name, array $params = []) => \Illuminate\Support\Facades\Route::has($name)
? route($name, $params)
: '#';

$formatSalary = function ($job) {
if ($job->luong_thoa_thuan) return 'Thỏa thuận';
if ($job->luong_toi_thieu && $job->luong_toi_da) {
$text = number_format($job->luong_toi_thieu / 1_000_000, 1) . ' - ' . number_format($job->luong_toi_da / 1_000_000, 1) .
' triệu';
} elseif ($job->luong_toi_thieu) {
$text = 'Từ ' . number_format($job->luong_toi_thieu / 1_000_000, 1) . ' triệu';
} elseif ($job->luong_toi_da) {
$text = 'Đến ' . number_format($job->luong_toi_da / 1_000_000, 1) . ' triệu';
} else {
return 'Thỏa thuận';
}
return str_replace(['.0 ', '.0 triệu'], [' ', ' triệu'], $text);
};
@endphp

{{-- Thanh tìm kiếm nhanh phía trên --}}
<section class="py-4 bg-surface border-bottom">
    <div class="container">
        <form method="GET" action="{{ route('candidate.jobs.index') }}" id="jobFilterForm">
            <div class="row g-2 align-items-center bg-white p-2 rounded-4 border shadow-sm">
                <div class="col-12 col-lg-5">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-0 text-muted"><i
                                class="bx bx-search fs-5"></i></span>
                        <input type="text" name="q" value="{{ $filters['keyword'] }}"
                            class="form-control border-0 shadow-none"
                            placeholder="Nhập tên vị trí, kỹ năng, công ty...">
                    </div>
                </div>
                <div class="col-12 col-md-4 col-lg-3">
                    <select name="industry_id" class="form-select border-0 bg-surface rounded-3 shadow-none">
                        <option value="">Tất cả ngành nghề</option>
                        @foreach ($industries as $industry)
                        <option value="{{ $industry->id }}" @selected($filters['industryId']==$industry->id)>
                            {{ $industry->ten_nganh }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-2">
                    <select name="province_id" id="filterProvince"
                        data-district-url="{{ route('api.districts', ['province_id' => '__ID__']) }}"
                        class="form-select border-0 bg-surface rounded-3 shadow-none">
                        <option value="">Toàn quốc</option>
                        @foreach ($provinces as $province)
                        <option value="{{ $province->id }}" @selected($filters['provinceId']==$province->id)>
                            {{ $province->ten_tinh }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4 col-lg-2 d-grid">
                    <button type="submit" class="btn btn-brand rounded-3 py-2">
                        <i class="bx bx-search me-1"></i>Tìm kiếm
                    </button>
                </div>
            </div>

            {{-- Giữ nguyên các bộ lọc nâng cao khi submit từ thanh trên --}}
            <div class="row g-4 mt-2">
                {{-- Cột trái: Bộ lọc nâng cao --}}
                <div class="col-lg-3">
                    <div class="filter-card p-3 p-lg-4 sticky-lg-top" style="top: 96px;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bx bx-filter-alt text-brand me-1"></i>Bộ lọc nâng cao
                            </h6>
                            <a href="{{ route('candidate.jobs.index') }}"
                                class="small text-decoration-none text-muted">Đặt lại</a>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Quận / Huyện</label>
                            <select name="district_id" id="filterDistrict" class="form-select form-select-sm rounded-3"
                                {{ $filters['provinceId'] ? '' : 'disabled' }}>
                                <option value="">Tất cả quận/huyện</option>
                                @foreach ($districts as $district)
                                <option value="{{ $district->id }}" @selected($filters['districtId']==$district->id)>
                                    {{ $district->ten_quan_huyen }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Hình thức làm việc</label>
                            <select name="loai_hinh_lam_viec" class="form-select form-select-sm rounded-3">
                                <option value="">Tất cả hình thức</option>
                                @foreach ($workTypes as $key => $label)
                                <option value="{{ $key }}" @selected($filters['workType']===$key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Cấp bậc</label>
                            <select name="cap_bac" class="form-select form-select-sm rounded-3">
                                <option value="">Tất cả cấp bậc</option>
                                @foreach ($levels as $key => $label)
                                <option value="{{ $key }}" @selected($filters['level']===$key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kinh nghiệm</label>
                            <select name="exp" class="form-select form-select-sm rounded-3">
                                <option value="">Tất cả mức kinh nghiệm</option>
                                @foreach ($experienceRanges as $key => $label)
                                <option value="{{ $key }}" @selected($filters['expRange']===$key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Mức lương từ (triệu VNĐ)</label>
                            <input type="number" name="salary_min" min="0" step="1" value="{{ $filters['salaryMin'] }}"
                                class="form-control form-control-sm rounded-3" placeholder="Ví dụ: 15">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-brand btn-sm rounded-3 py-2">
                                Áp dụng bộ lọc
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Cột phải: Kết quả việc làm --}}
                <div class="col-lg-9">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="text-muted small">
                            Tìm thấy <strong class="text-dark fs-6">{{ number_format($jobs->total()) }}</strong> việc
                            làm phù hợp
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <label class="small text-muted text-nowrap mb-0">Sắp xếp:</label>
                            <select name="sort" class="form-select form-select-sm rounded-3" style="width: auto;"
                                onchange="this.form.submit()">
                                <option value="relevant" @selected($filters['sort']==='relevant' )>Ưu tiên nổi bật
                                </option>
                                <option value="newest" @selected($filters['sort']==='newest' )>Mới đăng nhất</option>
                                <option value="salary_desc" @selected($filters['sort']==='salary_desc' )>Lương cao nhất
                                </option>
                                <option value="urgent" @selected($filters['sort']==='urgent' )>Tuyển gấp</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        @forelse ($jobs as $job)
                        @php
                        $isHot = $job->hot_until && \Carbon\Carbon::parse($job->hot_until)->isFuture();
                        $isUrgent = $job->urgent_until && \Carbon\Carbon::parse($job->urgent_until)->isFuture();
                        $isHighlight = $job->highlight_until &&
                        \Carbon\Carbon::parse($job->highlight_until)->isFuture();
                        $hasSpecial = $isHot || $isUrgent || $isHighlight;
                        $isSaved = in_array($job->id, $savedJobIds, true);
                        $primaryLoc = $job->locations->firstWhere('la_dia_diem_chinh', 1) ?? $job->locations->first();
                        $logoUrl = $job->company?->logo_full_url
                        ?? ($job->company?->logo_url ? asset('storage/' . ltrim($job->company->logo_url, '/')) : null);
                        $companyUrl = $safeRoute('candidate.companies.show', ['slug' => $job->company->slug]);
                        $daysLeft =
                        now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($job->han_nop_ho_so)->startOfDay(),
                        false);
                        @endphp
                        <div class="job-card-special p-3 p-md-4 {{ $isHighlight ? 'is-highlight' : '' }}">
                            @if ($hasSpecial)
                            <span class="job-flame-badge" title="Tin tuyển dụng nổi bật">
                                <svg viewBox="0 0 36 38" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <defs>
                                        <linearGradient id="flameGradList{{ $job->id }}" x1="4" y1="36" x2="32" y2="2"
                                            gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#ff6d00" />
                                            <stop offset="0.6" stop-color="#ff9100" />
                                            <stop offset="1" stop-color="#ffc400" />
                                        </linearGradient>
                                    </defs>
                                    <path
                                        d="M18 36C27.4 36 34 29.2 34 20.5C34 14.5 31.8 8.2 32.8 2.2C27.5 4.2 24.2 7.2 22.8 9.2C20.8 5.2 17.5 3 14.5 1.8C15.2 6.8 11.2 10.5 7.2 14.5C3.8 17.9 2 21.8 2 25.5C2 31.5 8.8 36 18 36Z"
                                        fill="url(#flameGradList{{ $job->id }})" />
                                    <path
                                        d="M18 13.5L19.85 17.25L24 17.85L21 20.78L21.71 24.9L18 22.95L14.29 24.9L15 20.78L12 17.85L16.15 17.25L18 13.5Z"
                                        fill="#ffffff" />
                                </svg>
                            </span>
                            @endif

                            <div class="d-flex gap-3 align-items-start">
                                <a href="{{ $companyUrl }}" class="company-logo-box">
                                    @if ($logoUrl)
                                    <img src="{{ $logoUrl }}" alt="{{ $job->company->ten_cong_ty }}">
                                    @else
                                    <span class="fw-bold text-brand fs-4">
                                        {{ mb_strtoupper(mb_substr($job->company->ten_cong_ty ?? 'C', 0, 1)) }}
                                    </span>
                                    @endif
                                </a>

                                <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="overflow-hidden" style="min-width: 0;">
                                            <div class="d-flex flex-wrap align-items-center gap-1 mb-1">
                                                @if ($isHot)
                                                <span class="badge-hot-pill">HOT</span>
                                                @endif
                                                @if ($isUrgent)
                                                <span class="badge-urgent-pill">GẤP</span>
                                                @endif
                                                <span class="badge bg-surface text-muted fw-normal rounded-pill">
                                                    {{ $workTypes[$job->loai_hinh_lam_viec] ?? $job->loai_hinh_lam_viec }}
                                                </span>
                                            </div>

                                            <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                                                title="{{ $job->tieu_de }}"
                                                class="fw-bold fs-6 text-dark text-decoration-none job-title-clamp {{ $isHighlight ? 'job-title-highlight' : '' }}">
                                                {{ $job->tieu_de }}
                                            </a>
                                            <a href="{{ $companyUrl }}"
                                                class="small text-muted text-decoration-none d-block text-truncate text-uppercase mt-1"
                                                style="font-size: 0.78rem;">
                                                {{ $job->company->ten_cong_ty }}
                                            </a>
                                        </div>

                                        <div class="text-end flex-shrink-0">
                                            <div class="fw-bold text-brand">{{ $formatSalary($job) }}</div>
                                            <div class="small text-muted">
                                                {{ $daysLeft === 0 ? 'Hết hạn hôm nay' : "Còn {$daysLeft} ngày" }}
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-2 border-top">
                                        <div class="d-flex flex-wrap gap-2">
                                            @if ($primaryLoc?->province)
                                            <span class="job-meta-pill">
                                                <i
                                                    class="bx bx-map text-brand"></i>{{ $primaryLoc->province->ten_tinh }}
                                                @if ($job->locations->count() > 1)
                                                (+{{ $job->locations->count() - 1 }})
                                                @endif
                                            </span>
                                            @endif
                                            <span class="job-meta-pill">
                                                <i
                                                    class="bx bx-briefcase text-brand"></i>{{ $levels[$job->cap_bac] ?? $job->cap_bac }}
                                            </span>
                                            @foreach ($job->skills->take(3) as $skill)
                                            <span class="job-meta-pill">{{ $skill->ten_ky_nang }}</span>
                                            @endforeach
                                        </div>

                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ route('candidate.jobs.show', $job->slug) }}"
                                                class="btn btn-sm btn-pill-outline py-1 px-3">
                                                Xem chi tiết
                                            </a>

                                            @if (auth()->check() && auth()->user()->role === 'candidate')
                                            <button type="submit" form="save-job-{{ $job->id }}"
                                                class="btn-save-circle {{ $isSaved ? 'is-saved' : '' }}"
                                                title="{{ $isSaved ? 'Bỏ lưu' : 'Lưu việc làm' }}">
                                                <i class="bx {{ $isSaved ? 'bxs-heart' : 'bx-heart' }} fs-6"></i>
                                            </button>
                                            @else
                                            <a href="{{ route('candidate.login') }}"
                                                class="btn-save-circle text-decoration-none"
                                                title="Đăng nhập để lưu việc">
                                                <i class="bx bx-heart fs-6"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-5 bg-white rounded-4 border">
                            <i class="bx bx-search-alt fs-1 text-muted mb-2 d-block"></i>
                            <h6 class="fw-bold">Không tìm thấy việc làm phù hợp</h6>
                            <p class="small text-muted mb-3">Thử nới lỏng bộ lọc hoặc đổi từ khóa tìm kiếm khác.</p>
                            <a href="{{ route('candidate.jobs.index') }}"
                                class="btn btn-brand btn-sm rounded-pill px-4">
                                Xem tất cả việc làm
                            </a>
                        </div>
                        @endforelse
                    </div>

                    @if ($jobs->hasPages())
                    <div class="mt-4 d-flex justify-content-center">
                        {{ $jobs->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </form>

        {{-- Các form POST lưu việc đặt ngoài form GET chính để tránh lồng thẻ <form> --}}
        @if (auth()->check() && auth()->user()->role === 'candidate')
        @foreach ($jobs as $job)
        <form id="save-job-{{ $job->id }}" method="POST" action="{{ route('candidate.jobs.save', $job->id) }}"
            class="d-none">
            @csrf
        </form>
        @endforeach
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
const provinceSelect = document.getElementById('filterProvince');
const districtSelect = document.getElementById('filterDistrict');
const districtApiTemplate = provinceSelect ? provinceSelect.dataset.districtUrl : '';

if (provinceSelect && districtSelect) {
    provinceSelect.addEventListener('change', async function() {
        const provinceId = this.value;
        districtSelect.innerHTML = '<option value="">Tất cả quận/huyện</option>';

        if (!provinceId) {
            districtSelect.disabled = true;
            return;
        }

        districtSelect.disabled = true;
        try {
            const res = await fetch(districtApiTemplate.replace('__ID__', provinceId));
            if (!res.ok) throw new Error('Load districts failed');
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
</script>
@endpush