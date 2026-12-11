@extends('layouts.contentNavbarLayout')

@section('title', 'Mua gói dịch vụ tuyển dụng')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Gói dịch vụ tuyển dụng</h4>
            <p class="text-muted small mb-0">
                Nâng cấp hạn mức đăng tin, mở khóa Full CV ứng viên và đẩy tin nổi bật để tuyển dụng nhanh hơn.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('employer.packages.my') }}" class="btn btn-outline-primary">
                <i class="bx bx-receipt me-1"></i> Gói của tôi
                @if ($pendingOrdersCount > 0)
                <span class="badge bg-warning text-dark ms-1">{{ $pendingOrdersCount }} chờ TT</span>
                @endif
            </a>
        </div>
    </div>

    {{-- Thanh tóm tắt hạn mức hiện tại --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small mb-1">
                        <i class="bx bx-briefcase text-primary me-1"></i>Lượt đăng tin
                    </div>
                    <div class="fs-4 fw-bold text-primary">{{ number_format($quotaSummary['post_remaining'] ?? 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small mb-1">
                        <i class="bx bx-file-find text-success me-1"></i>Full CV (theo tin)
                    </div>
                    <div class="fs-4 fw-bold text-success">{{ number_format($quotaSummary['full_cv_remaining'] ?? 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small mb-1">
                        <i class="bx bx-user-check text-info me-1"></i>Xem CV lẻ
                    </div>
                    <div class="fs-4 fw-bold text-info">{{ number_format($quotaSummary['single_cv_remaining'] ?? 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small mb-1">
                        <i class="bx bx-up-arrow-circle text-warning me-1"></i>Lượt tin Ưu tiên
                    </div>
                    <div class="fs-4 fw-bold text-warning">{{ number_format($quotaSummary['priority_remaining'] ?? 0) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body py-3">
                    <div class="text-muted small mb-1">
                        <i class="bx bxs-hot text-danger me-1"></i>Lượt tin Hot
                    </div>
                    <div class="fs-4 fw-bold text-danger">{{ number_format($quotaSummary['hot_remaining'] ?? 0) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bộ lọc loại gói --}}
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('employer.packages.index') }}"
            class="btn btn-sm {{ !$selectedType ? 'btn-primary' : 'btn-outline-secondary' }}">
            Tất cả gói
        </a>
        @foreach (\App\Models\Package::TYPES as $typeKey => $typeLabel)
        <a href="{{ route('employer.packages.index', ['loai' => $typeKey]) }}"
            class="btn btn-sm {{ $selectedType === $typeKey ? 'btn-primary' : 'btn-outline-secondary' }}">
            {{ $typeLabel }}
        </a>
        @endforeach
    </div>

    {{-- Danh sách gói dịch vụ --}}
    @if ($packages->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5 text-muted">
            <i class="bx bx-package fs-1 mb-2 d-block"></i>
            Hiện chưa có gói dịch vụ nào khả dụng trong danh mục này.
        </div>
    </div>
    @else
    <div class="row g-4 mb-4">
        @foreach ($packages as $pkg)
        <div class="col-md-6 col-lg-4">
            <div
                class="card h-100 shadow-sm {{ $pkg->hien_thi_noi_bat ? 'border border-primary border-2' : 'border-0' }} position-relative">
                @if ($pkg->hien_thi_noi_bat)
                <span class="badge bg-primary position-absolute top-0 end-0 m-3">
                    <i class="bx bx-star me-1"></i>Phổ biến nhất
                </span>
                @endif

                <div class="card-body d-flex flex-column">
                    <span class="badge bg-label-info align-self-start mb-2">{{ $pkg->type_label }}</span>
                    <h5 class="fw-bold mb-1">{{ $pkg->ten_goi }}</h5>
                    @if ($pkg->ma_goi)
                    <div class="small text-muted mb-3">Mã gói: <code>{{ $pkg->ma_goi }}</code></div>
                    @endif

                    <div class="my-2">
                        <span class="fs-2 fw-bold text-primary">{{ number_format($pkg->gia) }}đ</span>
                        <span class="text-muted small">
                            / {{ $pkg->so_ngay_hieu_luc ? $pkg->so_ngay_hieu_luc . ' ngày' : 'không giới hạn ngày' }}
                        </span>
                    </div>

                    @if ($pkg->mo_ta)
                    <p class="text-muted small mb-3">{{ $pkg->mo_ta }}</p>
                    @endif

                    <ul class="list-unstyled small mb-4 flex-grow-1">
                        @if ($pkg->so_luot > 0)
                        <li class="mb-2">
                            <i class="bx bx-check-circle text-success me-2"></i>
                            <strong>{{ number_format($pkg->so_luot) }}</strong>
                            {{ $pkg->loai === 'xem_cv' ? 'lượt mở khóa CV' : 'lượt đăng tin tuyển dụng' }}
                        </li>
                        @endif
                        @if (($pkg->so_tin_xem_cv_day_du ?? 0) > 0)
                        <li class="mb-2">
                            <i class="bx bx-check-circle text-success me-2"></i>
                            <strong>{{ $pkg->so_tin_xem_cv_day_du }}</strong> tin xem Full CV & liên hệ ứng viên
                        </li>
                        @endif
                        @if (($pkg->so_tin_uu_tien ?? 0) > 0)
                        <li class="mb-2">
                            <i class="bx bx-check-circle text-success me-2"></i>
                            <strong>{{ $pkg->so_tin_uu_tien }}</strong> lượt gắn nhãn Tin Ưu tiên & đẩy top
                        </li>
                        @endif
                        @if (($pkg->so_tin_hot ?? 0) > 0)
                        <li class="mb-2">
                            <i class="bx bx-check-circle text-success me-2"></i>
                            <strong>{{ $pkg->so_tin_hot }}</strong> lượt gắn nhãn Tin Hot nổi bật
                        </li>
                        @endif
                        @if ($pkg->hien_thi_noi_bat)
                        <li class="mb-2">
                            <i class="bx bx-check-circle text-success me-2"></i>
                            Hỗ trợ làm nổi bật tiêu đề tin tuyển dụng
                        </li>
                        @endif
                    </ul>

                    <button type="button"
                        class="btn {{ $pkg->hien_thi_noi_bat ? 'btn-primary' : 'btn-outline-primary' }} w-100 fw-semibold js-open-buy-modal"
                        data-action="{{ route('employer.packages.order.store', $pkg) }}" data-name="{{ $pkg->ten_goi }}"
                        data-price="{{ number_format($pkg->gia) }}đ"
                        data-duration="{{ $pkg->so_ngay_hieu_luc ? $pkg->so_ngay_hieu_luc . ' ngày' : 'Không giới hạn' }}">
                        <i class="bx bx-cart-add me-1"></i> Chọn mua gói này
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- Khối Liên hệ Admin / Bộ phận hỗ trợ doanh nghiệp --}}
    <div class="card border-0 shadow-sm bg-label-primary">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3 p-4">
            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bx bx-support me-1"></i>Cần tư vấn gói riêng hoặc mua qua Admin / Xuất hóa đơn VAT?
                </h5>
                <p class="mb-0 small text-body">
                    Đội ngũ hỗ trợ doanh nghiệp làm việc từ <strong>{{ $support['working_hours'] }}</strong> — sẵn sàng
                    tư vấn gói tối ưu và kích hoạt thủ công ngay sau khi xác nhận.
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="tel:{{ preg_replace('/\s+/', '', $support['hotline']) }}" class="btn btn-primary">
                    <i class="bx bx-phone-call me-1"></i> Hotline: {{ $support['hotline'] }}
                </a>
                <a href="{{ $support['zalo_url'] }}" target="_blank" rel="noopener" class="btn btn-info">
                    <i class="bx bx-message-rounded-dots me-1"></i> Chat Zalo hỗ trợ
                </a>
                <a href="mailto:{{ $support['email'] }}?subject=Tu van mua goi dich vu - {{ urlencode($company->ten_cong_ty) }}"
                    class="btn btn-outline-primary bg-white">
                    <i class="bx bx-envelope me-1"></i> {{ $support['email'] }}
                </a>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CHỌN PHƯƠNG THỨC THANH TOÁN --}}
<div class="modal fade" id="buyPackageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="buyPackageForm" class="modal-content">
            @csrf
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Xác nhận mua gói dịch vụ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="p-3 rounded bg-light mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold" id="modalPkgName">-</div>
                        <small class="text-muted">Thời hạn: <span id="modalPkgDuration">-</span></small>
                    </div>
                    <div class="fs-5 fw-bold text-primary" id="modalPkgPrice">0đ</div>
                </div>

                <label class="form-label fw-semibold small mb-2">Chọn phương thức thanh toán:</label>

                <div class="d-flex flex-column gap-2">
                    <label class="border rounded p-3 d-flex align-items-start gap-2 cursor-pointer">
                        <input class="form-check-input mt-1" type="radio" name="phuong_thuc_thanh_toan"
                            value="chuyen_khoan" checked>
                        <div>
                            <div class="fw-semibold"><i class="bx bx-qr text-primary me-1"></i>Chuyển khoản ngân hàng
                                (VietQR)</div>
                            <small class="text-muted">Quét mã QR điền sẵn số tiền & mã giao dịch, kích hoạt
                                nhanh.</small>
                        </div>
                    </label>

                    <label class="border rounded p-3 d-flex align-items-start gap-2 cursor-pointer">
                        <input class="form-check-input mt-1" type="radio" name="phuong_thuc_thanh_toan"
                            value="vi_dien_tu">
                        <div>
                            <div class="fw-semibold"><i class="bx bx-wallet text-danger me-1"></i>Ví điện tử (MoMo /
                                ZaloPay)</div>
                            <small class="text-muted">Chuyển khoản trực tiếp qua ví điện tử với mã đơn hàng.</small>
                        </div>
                    </label>

                    <label class="border rounded p-3 d-flex align-items-start gap-2 cursor-pointer">
                        <input class="form-check-input mt-1" type="radio" name="phuong_thuc_thanh_toan"
                            value="the_tin_dung">
                        <div>
                            <div class="fw-semibold"><i class="bx bx-credit-card text-info me-1"></i>Thẻ tín dụng / Thẻ
                                ATM nội địa</div>
                            <small class="text-muted">Thanh toán qua cổng thẻ Visa, Mastercard, Napas.</small>
                        </div>
                    </label>

                    <label class="border rounded p-3 d-flex align-items-start gap-2 cursor-pointer">
                        <input class="form-check-input mt-1" type="radio" name="phuong_thuc_thanh_toan"
                            value="lien_he_admin">
                        <div>
                            <div class="fw-semibold"><i class="bx bx-support text-success me-1"></i>Liên hệ Admin / Tư
                                vấn viên hỗ trợ</div>
                            <small class="text-muted">Tạo mã đơn trước để gửi Zalo/Hotline cho Admin tư vấn, làm hợp
                                đồng hoặc xuất hóa đơn VAT.</small>
                        </div>
                    </label>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Đóng</button>
                <button type="submit" class="btn btn-primary fw-semibold">
                    Tiếp tục thanh toán <i class="bx bx-right-arrow-alt ms-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const modalEl = document.getElementById('buyPackageModal');
    const formEl = document.getElementById('buyPackageForm');
    const nameEl = document.getElementById('modalPkgName');
    const priceEl = document.getElementById('modalPkgPrice');
    const durationEl = document.getElementById('modalPkgDuration');

    document.querySelectorAll('.js-open-buy-modal').forEach((btn) => {
        btn.addEventListener('click', () => {
            formEl.action = btn.dataset.action;
            nameEl.textContent = btn.dataset.name;
            priceEl.textContent = btn.dataset.price;
            durationEl.textContent = btn.dataset.duration;

            const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
            modal.show();
        });
    });
});
</script>
@endsection