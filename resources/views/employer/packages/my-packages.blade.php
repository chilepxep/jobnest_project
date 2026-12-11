@extends('layouts.contentNavbarLayout')

@section('title', 'Gói của tôi & Lịch sử đơn hàng')


@section('content')
@include('_partials.expiring-package-alert')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Gói dịch vụ của tôi</h4>
            <p class="text-muted small mb-0">Theo dõi hạn mức còn lại, lịch sử mua gói và nhật ký sử dụng lượt.</p>
        </div>
        <a href="{{ route('employer.packages.index') }}" class="btn btn-primary">
            <i class="bx bx-plus-circle me-1"></i> Mua thêm gói dịch vụ
        </a>
    </div>

    {{-- Tổng quan hạn mức --}}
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

    {{-- Bảng lịch sử đơn hàng --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-bottom">
            <h6 class="fw-bold mb-0"><i class="bx bx-receipt text-primary me-1"></i>Lịch sử đơn hàng</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Mã giao dịch</th>
                        <th>Gói dịch vụ</th>
                        <th>Số tiền</th>
                        <th>Phương thức</th>
                        <th>Trạng thái</th>
                        <th>Hạn sử dụng</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                    @php
                    $st = \App\Models\CompanyOrder::STATUSES[$order->trang_thai_thanh_toan] ?? ['label' =>
                    $order->trang_thai_thanh_toan, 'badge' => 'bg-label-secondary'];
                    @endphp
                    <tr>
                        <td><code>{{ $order->ma_giao_dich }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $order->package_name }}</div>
                            <small class="text-muted">Mua ngày {{ $order->ngay_mua?->format('d/m/Y H:i') }}</small>
                        </td>
                        <td class="fw-semibold text-primary">{{ number_format($order->so_tien) }}đ</td>
                        <td class="small">
                            {{ \App\Models\CompanyOrder::PAYMENT_METHODS[$order->phuong_thuc_thanh_toan] ?? '—' }}</td>
                        <td><span class="badge {{ $st['badge'] }}">{{ $st['label'] }}</span></td>
                        <td class="small">
                            @if ($order->trang_thai_thanh_toan === \App\Models\CompanyOrder::STATUS_PAID)
                            {{ $order->ngay_het_han?->format('d/m/Y') ?? 'Không giới hạn' }}
                            @if ($order->isExpired())
                            <span class="badge bg-label-secondary ms-1">Hết hạn</span>
                            @endif
                            @else
                            —
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('employer.packages.orders.show', $order) }}"
                                class="btn btn-xs btn-outline-primary">
                                {{ $order->trang_thai_thanh_toan === \App\Models\CompanyOrder::STATUS_PENDING ? 'Thanh toán' : 'Chi tiết' }}
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">Bạn chưa có đơn hàng nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($orders->hasPages())
        <div class="card-footer bg-transparent">{{ $orders->links() }}</div>
        @endif
    </div>

    {{-- Nhật ký sử dụng hạn mức --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-bottom">
            <h6 class="fw-bold mb-0"><i class="bx bx-history text-info me-1"></i>Nhật ký cộng / trừ lượt</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Thời gian</th>
                        <th>Hành động</th>
                        <th>Thay đổi</th>
                        <th>Chi tiết</th>
                        <th>Người thực hiện</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                    <tr>
                        <td class="small text-muted">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                        <td><span class="badge bg-label-secondary">{{ $log->hanh_dong }}</span></td>
                        <td class="fw-bold {{ $log->so_luong_thay_doi >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ $log->so_luong_thay_doi > 0 ? '+' : '' }}{{ $log->so_luong_thay_doi }}
                        </td>
                        <td class="small">{{ $log->ghi_chu }}</td>
                        <td class="small">{{ $log->actor?->name ?? $log->actor?->email ?? 'Hệ thống' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">Chưa có lịch sử sử dụng lượt nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
        <div class="card-footer bg-transparent">{{ $logs->links() }}</div>
        @endif
    </div>
</div>
@endsection