@extends('layouts.contentNavbarLayout')

@section('title', 'Thanh toán đơn hàng ' . $order->ma_giao_dich)

@section('content')
@php
$statusMeta = \App\Models\CompanyOrder::STATUSES[$order->trang_thai_thanh_toan] ?? [
'label' => $order->trang_thai_thanh_toan,
'badge' => 'bg-label-secondary',
];
$methodLabel = \App\Models\CompanyOrder::PAYMENT_METHODS[$order->phuong_thuc_thanh_toan] ?? 'Chưa chọn';
$isPending = $order->trang_thai_thanh_toan === \App\Models\CompanyOrder::STATUS_PENDING;
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <a href="{{ route('employer.packages.my') }}" class="text-muted small d-inline-block mb-1">
                <i class="bx bx-arrow-back me-1"></i>Quay lại danh sách đơn hàng
            </a>
            <h4 class="fw-bold mb-0">Đơn hàng #{{ $order->ma_giao_dich }}</h4>
        </div>
        <span class="badge {{ $statusMeta['badge'] }} fs-6 px-3 py-2">{{ $statusMeta['label'] }}</span>
    </div>

    <div class="row g-4">
        {{-- CỘT TRÁI: HƯỚNG DẪN THANH TOÁN THEO PHƯƠNG THỨC --}}
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div
                    class="card-header bg-transparent border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h6 class="fw-bold mb-0"><i class="bx bx-credit-card text-primary me-1"></i>{{ $methodLabel }}</h6>

                    @if ($isPending)
                    <form method="POST" action="{{ route('employer.packages.orders.payment-method', $order) }}"
                        class="d-flex align-items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="phuong_thuc_thanh_toan" class="form-select form-select-sm"
                            onchange="this.form.submit()">
                            @foreach (\App\Models\CompanyOrder::PAYMENT_METHODS as $key => $label)
                            <option value="{{ $key }}" @selected($order->phuong_thuc_thanh_toan === $key)>{{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </form>
                    @endif
                </div>

                <div class="card-body">
                    @if ($order->trang_thai_thanh_toan === \App\Models\CompanyOrder::STATUS_PAID)
                    <div class="text-center py-4">
                        <i class="bx bx-check-circle text-success" style="font-size: 4rem;"></i>
                        <h5 class="fw-bold mt-2">Đơn hàng đã được thanh toán & kích hoạt!</h5>
                        <p class="text-muted small mb-3">
                            Hạn sử dụng đến:
                            <strong>{{ $order->ngay_het_han?->format('d/m/Y H:i') ?? 'Không giới hạn' }}</strong>
                        </p>
                        <a href="{{ route('employer.packages.my') }}" class="btn btn-primary">Xem hạn mức của tôi</a>
                    </div>
                    @elseif ($order->trang_thai_thanh_toan === \App\Models\CompanyOrder::STATUS_FAILED)
                    <div class="text-center py-4">
                        <i class="bx bx-x-circle text-danger" style="font-size: 4rem;"></i>
                        <h5 class="fw-bold mt-2">Đơn hàng đã bị hủy</h5>
                        <a href="{{ route('employer.packages.index') }}" class="btn btn-outline-primary mt-2">Chọn mua
                            gói khác</a>
                    </div>
                    @else
                    {{-- 1. CHUYỂN KHOẢN NGÂN HÀNG VIETQR --}}
                    @if ($order->phuong_thuc_thanh_toan === 'chuyen_khoan')
                    <div class="row g-3 align-items-center">
                        <div class="col-md-5 text-center">
                            <img src="{{ $vietQrUrl }}" alt="Mã VietQR thanh toán"
                                class="img-fluid rounded border p-2 bg-white" style="max-width: 230px;">
                            <div class="small text-muted mt-2">Mở ứng dụng ngân hàng và quét mã QR</div>
                        </div>
                        <div class="col-md-7">
                            <div class="mb-2">
                                <small class="text-muted d-block">Ngân hàng</small>
                                <strong>{{ $bank['bank_name'] }}</strong>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Số tài khoản</small>
                                <div class="d-flex align-items-center gap-2">
                                    <strong class="fs-5">{{ $bank['account_no'] }}</strong>
                                    <button type="button" class="btn btn-xs btn-outline-secondary js-copy-btn"
                                        data-copy="{{ $bank['account_no'] }}">Sao chép</button>
                                </div>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Chủ tài khoản</small>
                                <strong>{{ $bank['account_name'] }}</strong>
                            </div>
                            <div class="mb-2">
                                <small class="text-muted d-block">Số tiền cần chuyển</small>
                                <strong class="text-primary fs-5">{{ number_format($order->so_tien) }}đ</strong>
                            </div>
                            <div class="p-2 rounded bg-label-warning">
                                <small class="d-block">Nội dung chuyển khoản (bắt buộc nhập đúng):</small>
                                <div class="d-flex align-items-center justify-content-between mt-1">
                                    <strong class="fs-6 text-dark">{{ $order->ma_giao_dich }}</strong>
                                    <button type="button" class="btn btn-xs btn-warning js-copy-btn"
                                        data-copy="{{ $order->ma_giao_dich }}">Sao chép mã</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 2. VÍ ĐIỆN TỬ --}}
                    @elseif ($order->phuong_thuc_thanh_toan === 'vi_dien_tu')
                    <div class="alert alert-info mb-3">
                        <i class="bx bx-wallet me-1"></i>Vui lòng chuyển khoản qua ví <strong>MoMo / ZaloPay</strong>
                        theo thông tin dưới đây và ghi đúng mã giao dịch ở phần lời nhắn.
                    </div>
                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Số điện thoại ví</span>
                            <div>
                                <strong>{{ $ewallet['momo_phone'] }}</strong>
                                <button type="button" class="btn btn-xs btn-outline-secondary ms-2 js-copy-btn"
                                    data-copy="{{ $ewallet['momo_phone'] }}">Sao chép</button>
                            </div>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tên người nhận</span>
                            <strong>{{ $ewallet['momo_name'] }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Số tiền</span>
                            <strong class="text-primary">{{ number_format($order->so_tien) }}đ</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Lời nhắn chuyển tiền</span>
                            <div>
                                <strong class="text-danger">{{ $order->ma_giao_dich }}</strong>
                                <button type="button" class="btn btn-xs btn-outline-danger ms-2 js-copy-btn"
                                    data-copy="{{ $order->ma_giao_dich }}">Sao chép</button>
                            </div>
                        </li>
                    </ul>

                    {{-- 3. THẺ TÍN DỤNG / ATM --}}
                    @elseif ($order->phuong_thuc_thanh_toan === 'the_tin_dung')
                    <div class="alert alert-secondary mb-3">
                        <i class="bx bx-info-circle me-1"></i>
                        Cổng thanh toán thẻ trực tuyến (VNPay / OnePay) đang ở chế độ chờ tích hợp khóa API thật. Bạn có
                        thể chuyển sang <strong>Chuyển khoản VietQR</strong> hoặc <strong>Liên hệ Admin</strong> bằng ô
                        chọn ở góc trên bên phải.
                    </div>

                    {{-- 4. LIÊN HỆ ADMIN / NGƯỜI HỖ TRỢ --}}
                    @else
                    <div class="alert alert-success mb-3">
                        <div class="fw-bold mb-1"><i class="bx bx-support me-1"></i>Đơn hàng đã được ghi nhận cho bộ
                            phận CSKH & Admin!</div>
                        <div class="small">
                            Vui lòng gửi mã đơn <strong>{{ $order->ma_giao_dich }}</strong> cho Admin qua một trong các
                            kênh bên dưới để được hỗ trợ thanh toán, ký hợp đồng / xuất hóa đơn VAT và kích hoạt gói
                            ngay lập tức.
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <a href="tel:{{ preg_replace('/\s+/', '', $support['hotline']) }}"
                                class="btn btn-outline-primary w-100 py-3">
                                <i class="bx bx-phone-call fs-4 d-block mb-1"></i>
                                <span class="small d-block">Gọi Hotline</span>
                                <strong>{{ $support['hotline'] }}</strong>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ $support['zalo_url'] }}" target="_blank" rel="noopener"
                                class="btn btn-outline-info w-100 py-3">
                                <i class="bx bx-message-rounded-dots fs-4 d-block mb-1"></i>
                                <span class="small d-block">Nhắn Zalo Admin</span>
                                <strong>{{ $support['zalo_phone'] }}</strong>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="mailto:{{ $support['email'] }}?subject=Ho tro kich hoat don hang {{ $order->ma_giao_dich }}"
                                class="btn btn-outline-success w-100 py-3">
                                <i class="bx bx-envelope fs-4 d-block mb-1"></i>
                                <span class="small d-block">Gửi Email CSKH</span>
                                <strong class="small">{{ $support['email'] }}</strong>
                            </a>
                        </div>
                    </div>

                    <div class="p-3 rounded bg-light small">
                        <div class="fw-semibold mb-1">Mẫu tin nhắn gửi nhanh cho Admin:</div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <code
                                id="supportMsg">Hỗ trợ kích hoạt đơn {{ $order->ma_giao_dich }} - Gói {{ $order->package_name }} - Công ty {{ $order->company->ten_cong_ty }}</code>
                            <button type="button" class="btn btn-xs btn-primary flex-shrink-0 js-copy-btn"
                                data-copy="Hỗ trợ kích hoạt đơn {{ $order->ma_giao_dich }} - Gói {{ $order->package_name }} - Công ty {{ $order->company->ten_cong_ty }}">
                                Sao chép
                            </button>
                        </div>
                    </div>
                    @endif

                    {{-- HÀNH ĐỘNG ĐƠN HÀNG --}}
                    <hr class="my-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <form method="POST" action="{{ route('employer.packages.orders.cancel', $order) }}"
                            onsubmit="return confirm('Bạn có chắc muốn hủy đơn hàng này?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bx bx-x me-1"></i> Hủy đơn hàng
                            </button>
                        </form>

                        @if (app()->environment('local'))
                        <form method="POST" action="{{ route('employer.packages.orders.simulate-pay', $order) }}">
                            @csrf
                            <button type="submit" class="btn btn-success fw-semibold">
                                <i class="bx bx-check-double me-1"></i> [Local Test] Giả lập thanh toán thành công
                            </button>
                        </form>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- CỘT PHẢI: TÓM TẮT QUYỀN LỢI GÓI --}}
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bx bx-package text-primary me-1"></i>Thông tin gói đăng ký</h6>
                </div>
                <div class="card-body">
                    <h5 class="fw-bold mb-1">{{ $order->package_name }}</h5>
                    <div class="text-muted small mb-3">
                        Ngày tạo đơn: {{ $order->ngay_mua?->format('d/m/Y H:i') }}
                    </div>

                    @php $snap = $order->gioi_han_snapshot ?? []; @endphp
                    <ul class="list-group list-group-flush small mb-3">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Thời hạn hiệu lực</span>
                            <strong>{{ !empty($snap['so_ngay_hieu_luc']) ? $snap['so_ngay_hieu_luc'] . ' ngày' : 'Không giới hạn' }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Số lượt chính</span>
                            <strong>{{ number_format((int) ($snap['so_luot'] ?? 0)) }} lượt</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tin xem Full CV</span>
                            <strong>{{ number_format((int) ($snap['so_tin_xem_cv_day_du'] ?? 0)) }} tin</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tin Ưu tiên</span>
                            <strong>{{ number_format((int) ($snap['so_tin_uu_tien'] ?? 0)) }} lượt</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <span class="text-muted">Tin Hot</span>
                            <strong>{{ number_format((int) ($snap['so_tin_hot'] ?? 0)) }} lượt</strong>
                        </li>
                    </ul>

                    <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                        <span class="fw-semibold">Tổng thanh toán</span>
                        <span class="fs-4 fw-bold text-primary">{{ number_format($order->so_tien) }}đ</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-copy-btn').forEach((btn) => {
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(btn.dataset.copy || '');
                const oldText = btn.textContent;
                btn.textContent = 'Đã chép!';
                setTimeout(() => btn.textContent = oldText, 1500);
            } catch (e) {}
        });
    });
});
</script>
@endsection