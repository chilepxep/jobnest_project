@extends('layouts.contentNavbarLayout')

@section('title', 'Trung tâm hỗ trợ Nhà tuyển dụng')

@section('content')
@php
$faqs = [
[
'group' => 'Gói dịch vụ & Thanh toán',
'items' => [
[
'q' => 'Sau khi thanh toán mua gói dịch vụ, bao lâu thì gói được kích hoạt?',
'a' => 'Đơn hàng chuyển khoản thường được Admin xác nhận và kích hoạt trong vòng 15–30 phút trong giờ hành chính (8:00 –
17:30, Thứ 2 – Thứ 7). Bạn có thể theo dõi trạng thái tại mục Đơn hàng / Gói của tôi.',
],
[
'q' => 'Gói dịch vụ sắp hết hạn thì lượt chưa dùng có được cộng dồn không?',
'a' => 'Các lượt đăng tin, đẩy tin và xem CV có thời hạn theo từng gói đã mua. Bạn nên sử dụng hết trước ngày hết hạn
hiển thị trên Dashboard hoặc mua gia hạn sớm để không gián đoạn tuyển dụng.',
],
],
],
[
'group' => 'Đăng tin & Đẩy tin tuyển dụng',
'items' => [
[
'q' => 'Tin tuyển dụng sau khi đăng mất bao lâu để được duyệt hiển thị?',
'a' => 'Tin tuyển dụng mới sẽ được kiểm duyệt trong tối đa 2 giờ làm việc để đảm bảo thông tin minh bạch, không vi phạm
quy định. Sau khi duyệt, tin tự động hiển thị với ứng viên.',
],
[
'q' => 'Chức năng Đẩy tin (Top Job) hoạt động như thế nào?',
'a' => 'Mỗi lần sử dụng 1 lượt Đẩy tin sẽ đưa tin tuyển dụng của bạn lên vị trí ưu tiên trên trang tìm kiếm, giúp tăng
lượt xem và hồ sơ ứng tuyển ngay lập tức.',
],
],
],
[
'group' => 'Tìm kiếm ứng viên & Mở khóa CV',
'items' => [
[
'q' => 'Mở khóa lẻ CV khác gì với quyền Xem Full CV theo tin tuyển dụng?',
'a' => 'Mở khóa lẻ (trừ 1 lượt Xem CV) cho phép bạn xem SĐT, Email và file CV của bất kỳ ứng viên nào trong mục Tìm kiếm
ứng viên. Còn quyền Full CV theo tin tự động mở khóa toàn bộ ứng viên đã nộp đơn vào tin tuyển dụng đó.',
],
[
'q' => 'Ứng viên đã mở khóa một lần có bị trừ lượt khi xem lại không?',
'a' => 'Không. Sau khi công ty đã mở khóa một ứng viên, toàn bộ tài khoản HR thuộc cùng công ty có thể xem lại thông tin
liên hệ và CV của ứng viên đó bất cứ lúc nào mà không tốn thêm lượt.',
],
],
],
[
'group' => 'Tài khoản & Thông tin công ty',
'items' => [
[
'q' => 'Làm thế nào để cập nhật lại logo, địa chỉ hoặc thông tin công ty?',
'a' => 'Bạn vào menu góc phải trên cùng chọn "Thông tin công ty" để chỉnh sửa hồ sơ doanh nghiệp, logo và mô tả công ty.
Tài khoản Quản trị công ty có toàn quyền cập nhật mục này.',
],
],
],
];
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    {{-- 1. HERO BANNER + TÌM KIẾM NHANH FAQ --}}
    <div class="card border-0 shadow-sm mb-4 overflow-hidden"
        style="background: linear-gradient(135deg, #696cff 0%, #4e54c8 100%);">
        <div class="card-body p-4 p-md-5 text-center text-white">
            <span class="badge bg-white text-primary fw-semibold mb-2 px-3 py-1">
                <i class="bx bx-support me-1"></i>Trung tâm Hỗ trợ JobNest
            </span>
            <h3 class="fw-bold text-white mb-2">Chúng tôi có thể giúp gì cho bạn?</h3>
            <p class="text-white-50 mb-4 mx-auto" style="max-width: 560px;">
                Tìm nhanh hướng dẫn sử dụng các tính năng tuyển dụng hoặc gửi yêu cầu trực tiếp tới đội ngũ chăm sóc
                khách hàng.
            </p>

            <div class="mx-auto" style="max-width: 540px;">
                <div class="input-group input-group-lg bg-white rounded shadow-sm p-1">
                    <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="bx bx-search fs-4"></i>
                    </span>
                    <input type="text" id="faqSearchInput" class="form-control border-0 shadow-none"
                        placeholder="Nhập từ khóa cần tìm (vd: mở khóa CV, đẩy tin, duyệt đơn)...">
                    <button type="button" id="clearFaqSearch" class="btn btn-sm btn-link text-muted d-none">
                        <i class="bx bx-x fs-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. KÊNH LIÊN HỆ NHANH --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar avatar-md flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-primary">
                            <i class="bx bx-phone-call fs-4"></i>
                        </span>
                    </div>
                    <div>
                        <div class="small text-muted">Hotline CSKH (8:00 – 17:30)</div>
                        <a href="tel:19001234"
                            class="fw-bold text-body fs-6">{{ config('jobnest.support.hotline') }}</a>
                        <div class="small text-muted">Thứ 2 – Thứ 7</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar avatar-md flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-success">
                            <i class="bx bx-envelope fs-4"></i>
                        </span>
                    </div>
                    <div class="min-w-0">
                        <div class="small text-muted">Email hỗ trợ doanh nghiệp</div>
                        <a href="mailto:support@jobnest.vn" class="fw-bold text-body fs-6 text-truncate d-block">
                            {{ config('jobnest.support.email') }}
                        </a>
                        <div class="small text-muted">Phản hồi trong 2 giờ làm việc</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="avatar avatar-md flex-shrink-0">
                        <span class="avatar-initial rounded bg-label-info">
                            <i class="bx bx-message-rounded-dots fs-4"></i>
                        </span>
                    </div>
                    <div>
                        <div class="small text-muted">Kênh Zalo OA Hỗ trợ</div>
                        <a href="javascript:void(0);" class="fw-bold text-body fs-6">JobNest Tuyển Dụng</a>
                        <div class="small text-muted">Hỗ trợ duyệt tin & đối soát nhanh</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. NỘI DUNG CHÍNH: FAQ (TRÁI) + FORM GỬI YÊU CẦU (PHẢI) --}}
    <div class="row g-4">
        {{-- CỘT TRÁI: CÂU HỎI THƯỜNG GẶP --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0">
                        <i class="bx bx-help-circle text-primary me-1"></i>Câu hỏi thường gặp
                    </h5>
                    <span class="badge bg-label-secondary" id="faqCountBadge">
                        {{ collect($faqs)->sum(fn ($g) => count($g['items'])) }} câu hỏi
                    </span>
                </div>

                <div class="card-body pt-3">
                    <div id="faqGroupsContainer">
                        @foreach ($faqs as $gIndex => $group)
                        <div class="faq-group mb-4 {{ $loop->last ? 'mb-0' : '' }}">
                            <div class="small fw-bold text-uppercase text-primary mb-2">
                                {{ $group['group'] }}
                            </div>

                            <div class="accordion accordion-flush border rounded" id="faqAccordion{{ $gIndex }}">
                                @foreach ($group['items'] as $iIndex => $item)
                                @php
                                $collapseId = "faqCollapse_{$gIndex}_{$iIndex}";
                                $isFirst = $gIndex === 0 && $iIndex === 0;
                                @endphp
                                <div class="accordion-item faq-item"
                                    data-search="{{ mb_strtolower($group['group'] . ' ' . $item['q'] . ' ' . $item['a']) }}">
                                    <h2 class="accordion-header">
                                        <button
                                            class="accordion-button {{ $isFirst ? '' : 'collapsed' }} fw-semibold small py-3"
                                            type="button" data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                            aria-expanded="{{ $isFirst ? 'true' : 'false' }}">
                                            {{ $item['q'] }}
                                        </button>
                                    </h2>
                                    <div id="{{ $collapseId }}"
                                        class="accordion-collapse collapse {{ $isFirst ? 'show' : '' }}"
                                        data-bs-parent="#faqAccordion{{ $gIndex }}">
                                        <div class="accordion-body small text-muted pt-0 pb-3">
                                            {{ $item['a'] }}
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Trạng thái không tìm thấy FAQ --}}
                    <div id="faqEmptyState" class="text-center py-4 text-muted d-none">
                        <i class="bx bx-search-alt fs-1 d-block mb-2"></i>
                        <div class="small">Không tìm thấy câu hỏi phù hợp. Bạn hãy gửi yêu cầu trực tiếp ở biểu mẫu bên
                            cạnh nhé!</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: FORM GỬI YÊU CẦU HỖ TRỢ --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom">
                    <h5 class="fw-bold mb-0">
                        <i class="bx bx-send text-primary me-1"></i>Gửi yêu cầu hỗ trợ
                    </h5>
                </div>

                <div class="card-body pt-3">
                    {{-- Tóm tắt thông tin tài khoản gửi yêu cầu --}}
                    <div class="rounded bg-light p-3 mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Người gửi:</span>
                            <span class="fw-semibold">{{ $employer?->ho_ten ?? $user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Công ty:</span>
                            <span
                                class="fw-semibold text-end">{{ $employer?->company?->ten_cong_ty ?? 'Chưa cập nhật' }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Email phản hồi:</span>
                            <span class="fw-medium">{{ $user->email }}</span>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('employer.support.store') }}">
                        @csrf

                        <div class="row g-3">
                            <div class="col-sm-7">
                                <label class="form-label fw-semibold small">Danh mục hỗ trợ <span
                                        class="text-danger">*</span></label>
                                <select name="category" class="form-select @error('category') is-invalid @enderror"
                                    required>
                                    <option value="package" @selected(old('category')==='package' )>Gói dịch vụ & Thanh
                                        toán</option>
                                    <option value="job" @selected(old('category')==='job' )>Đăng tin & Duyệt tin
                                    </option>
                                    <option value="cv" @selected(old('category')==='cv' )>Tìm kiếm & Mở khóa CV</option>
                                    <option value="account" @selected(old('category')==='account' )>Tài khoản & Công ty
                                    </option>
                                    <option value="technical" @selected(old('category')==='technical' )>Báo lỗi kỹ thuật
                                    </option>
                                    <option value="other" @selected(old('category')==='other' )>Vấn đề khác</option>
                                </select>
                                @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-sm-5">
                                <label class="form-label fw-semibold small">Mức độ ưu tiên</label>
                                <select name="priority" class="form-select @error('priority') is-invalid @enderror">
                                    <option value="normal" @selected(old('priority', 'normal' )==='normal' )>Bình thường
                                    </option>
                                    <option value="urgent" @selected(old('priority')==='urgent' )>Cần xử lý gấp</option>
                                </select>
                                @error('priority')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small">Tiêu đề <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    placeholder="Ví dụ: Cần kích hoạt nhanh đơn hàng mua gói #102" required>
                                @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold small">Mô tả chi tiết <span
                                        class="text-danger">*</span></label>
                                <textarea name="message" rows="4"
                                    class="form-control @error('message') is-invalid @enderror"
                                    placeholder="Mô tả rõ mã đơn hàng, tên tin tuyển dụng hoặc lỗi bạn gặp phải..."
                                    required>{{ old('message') }}</textarea>
                                @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12 pt-1">
                                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                    <i class="bx bx-paper-plane me-1"></i>Gửi yêu cầu hỗ trợ
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. LỊCH SỬ YÊU CẦU HỖ TRỢ ĐÃ GỬI (TỪ BẢNG REPORTS) --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-transparent border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0">
                <i class="bx bx-history text-primary me-1"></i>Lịch sử yêu cầu hỗ trợ của công ty
            </h5>
            <span class="badge bg-label-primary">{{ $myTickets->count() }} yêu cầu gần nhất</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 90px;">Mã</th>
                        <th>Nội dung yêu cầu</th>
                        <th style="width: 140px;">Trạng thái</th>
                        <th style="width: 30%;">Phản hồi từ Admin</th>
                        <th style="width: 150px;">Thời gian gửi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($myTickets as $ticket)
                    @php
                    $badgeClass = match ($ticket->trang_thai) {
                    'da_xu_ly' => 'bg-label-success',
                    'bo_qua' => 'bg-label-secondary',
                    default => 'bg-label-warning',
                    };
                    $statusText = \App\Models\Report::STATUS_LABELS[$ticket->trang_thai] ?? $ticket->trang_thai;
                    @endphp
                    <tr>
                        <td class="fw-semibold text-muted">#{{ $ticket->id }}</td>
                        <td>
                            <div class="fw-semibold text-body">{{ $ticket->ly_do }}</div>
                            @if ($ticket->mo_ta)
                            <div class="small text-muted text-truncate" style="max-width: 380px;"
                                title="{{ $ticket->mo_ta }}">
                                {{ $ticket->mo_ta }}
                            </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                        </td>
                        <td class="small">
                            @if ($ticket->ghi_chu_xu_ly)
                            <div class="text-body">{{ $ticket->ghi_chu_xu_ly }}</div>
                            @if ($ticket->ngay_xu_ly)
                            <div class="text-muted" style="font-size: 0.75rem;">
                                Cập nhật: {{ $ticket->ngay_xu_ly->format('d/m/Y H:i') }}
                            </div>
                            @endif
                            @else
                            <span class="text-muted fst-italic">Đang chờ bộ phận hỗ trợ phản hồi...</span>
                            @endif
                        </td>
                        <td class="small text-muted">
                            {{ $ticket->created_at?->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted small">
                            Công ty chưa gửi yêu cầu hỗ trợ nào.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('faqSearchInput');
    const clearBtn = document.getElementById('clearFaqSearch');
    const faqGroups = document.querySelectorAll('.faq-group');
    const emptyState = document.getElementById('faqEmptyState');
    const countBadge = document.getElementById('faqCountBadge');

    function filterFaq() {
        const kw = searchInput.value.trim().toLowerCase();
        clearBtn.classList.toggle('d-none', kw === '');

        let totalVisible = 0;

        faqGroups.forEach(group => {
            const items = group.querySelectorAll('.faq-item');
            let groupVisible = 0;

            items.forEach(item => {
                const haystack = item.dataset.search || '';
                const matched = kw === '' || haystack.includes(kw);
                item.classList.toggle('d-none', !matched);
                if (matched) groupVisible++;
            });

            group.classList.toggle('d-none', groupVisible === 0);
            totalVisible += groupVisible;
        });

        emptyState.classList.toggle('d-none', totalVisible > 0);
        countBadge.textContent = totalVisible + ' câu hỏi';
    }

    searchInput.addEventListener('input', filterFaq);
    clearBtn.addEventListener('click', function() {
        searchInput.value = '';
        filterFaq();
        searchInput.focus();
    });
});
</script>
@endsection