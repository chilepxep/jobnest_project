@php
$expiringOrders = $expiringOrders ?? ($quotaSummary['expiring_orders'] ?? collect());
@endphp

@if ($expiringOrders->isNotEmpty())
@php
$nearest = $expiringOrders->first()->ngay_het_han;
$hoursLeft = max(1, (int) now()->diffInHours($nearest, false));
$isUrgent = $hoursLeft <= 24; @endphp <div
    class="alert {{ $isUrgent ? 'alert-danger border-danger' : 'alert-warning border-warning' }} alert-dismissible fade show shadow-sm mb-4"
    role="alert">
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
        <div class="d-flex align-items-start gap-3">
            <i
                class="bx {{ $isUrgent ? 'bx-alarm-exclamation text-danger' : 'bx-time-five text-warning' }} fs-2 mt-1 flex-shrink-0"></i>
            <div>
                <div class="fw-bold text-dark mb-1">
                    @if ($isUrgent)
                    Khẩn cấp: Bạn có {{ $expiringOrders->count() }} gói dịch vụ sắp hết hạn trong {{ $hoursLeft }} giờ
                    tới!
                    @else
                    Nhắc nhở: Bạn có {{ $expiringOrders->count() }} gói dịch vụ sắp hết hạn trong vòng 3 ngày tới
                    @endif
                </div>

                <ul class="mb-0 ps-3 small text-body">
                    @foreach ($expiringOrders as $order)
                    @php
                    $type = $order->gioi_han_snapshot['loai'] ?? $order->package?->loai;
                    $packageName = $order->gioi_han_snapshot['ten_goi'] ?? $order->package?->ten_goi ?? 'Gói dịch vụ';
                    $remainParts = [];

                    if ((int) $order->so_luot_con_lai > 0) {
                    $remainParts[] = $type === 'xem_cv'
                    ? $order->so_luot_con_lai . ' lượt xem CV lẻ'
                    : $order->so_luot_con_lai . ' lượt đăng tin';
                    }
                    if ($type !== 'xem_cv' && $order->remainingFullCvSlots() > 0) {
                    $remainParts[] = $order->remainingFullCvSlots() . ' lượt Full CV';
                    }
                    if ($order->remainingPrioritySlots() > 0) {
                    $remainParts[] = $order->remainingPrioritySlots() . ' Tin Ưu tiên';
                    }
                    if ($order->remainingHotSlots() > 0) {
                    $remainParts[] = $order->remainingHotSlots() . ' Tin Hot';
                    }
                    @endphp
                    <li>
                        <strong>{{ $packageName }}</strong>
                        (hết hạn lúc <strong>{{ $order->ngay_het_han->format('H:i d/m/Y') }}</strong>)
                        — còn dư: <span class="fw-semibold">{{ implode(', ', $remainParts) }}</span>.
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 flex-shrink-0">
            <a href="{{ route('employer.jobs.promotions') }}"
                class="btn btn-sm {{ $isUrgent ? 'btn-danger' : 'btn-warning' }} fw-semibold">
                <i class="bx bx-rocket me-1"></i> Dùng lượt ngay
            </a>
            <a href="{{ route('employer.packages.index') }}" class="btn btn-sm btn-outline-dark">
                <i class="bx bx-cart-add me-1"></i> Mua gia hạn
            </a>
        </div>
    </div>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
    </div>
    @endif