<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CompanyOrder;
use App\Models\CompanyPackageLog;
use App\Models\Package;
use App\Services\Packages\PackageOrderService;
use App\Services\Packages\PackageQuotaService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PackageController extends Controller {
    public function __construct(
        private readonly PackageOrderService $orderService,
        private readonly PackageQuotaService $quotaService,
    )
    {}

    /**
     * Trang bảng giá gói dịch vụ & tóm tắt hạn mức hiện có.
     */
    public function index(Request $request)
    {
        $company = $this->company();
        $selectedType = $request->query('loai');

        $packages = Package::selling()
            ->when(
                $selectedType && array_key_exists($selectedType, Package::TYPES),
                fn ($q) => $q->where('loai', $selectedType)
            )
            ->orderByDesc('hien_thi_noi_bat')
            ->orderBy('gia')
            ->get();

        $quotaSummary = $this->quotaService->getSummary($company);
        $pendingOrdersCount = CompanyOrder::where('company_id', $company->id)
            ->where('trang_thai_thanh_toan', CompanyOrder::STATUS_PENDING)
            ->count();

        $support = config('billing.support');

        return view('employer.packages.index', compact(
            'company',
            'packages',
            'selectedType',
            'quotaSummary',
            'pendingOrdersCount',
            'support'
        ));
    }

    /**
     * Tạo đơn hàng mới từ gói đã chọn + phương thức thanh toán.
     */
    public function storeOrder(Request $request, Package $package)
    {
        $company = $this->company();

        $validated = $request->validate([
            'phuong_thuc_thanh_toan' => ['required', Rule::in(array_keys(CompanyOrder::PAYMENT_METHODS))],
        ], [
            'phuong_thuc_thanh_toan.required' => 'Vui lòng chọn phương thức thanh toán.',
            'phuong_thuc_thanh_toan.in'       => 'Phương thức thanh toán không hợp lệ.',
        ]);

        try {
            $order = $this->orderService->createOrder(
                $company,
                $package,
                $validated['phuong_thuc_thanh_toan']
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('employer.packages.orders.show', $order)
            ->with('success', 'Đã tạo đơn hàng ' . $order->ma_giao_dich . '. Vui lòng hoàn tất thanh toán theo hướng dẫn bên dưới.');
    }

    /**
     * Trang chi tiết đơn hàng & hướng dẫn thanh toán đa phương thức.
     */
    public function showOrder(CompanyOrder $order)
    {
        Gate::authorize('view', $order);
        $order->load('package', 'company');

        $bank    = config('billing.bank');
        $ewallet = config('billing.ewallet');
        $support = config('billing.support');

        // Tạo link ảnh VietQR tự động điền số tiền & nội dung chuyển khoản
        $vietQrUrl = sprintf(
            'https://img.vietqr.io/image/%s-%s-compact2.png?amount=%d&addInfo=%s&accountName=%s',
            rawurlencode($bank['bank_id']),
            rawurlencode($bank['account_no']),
            (int) $order->so_tien,
            rawurlencode($order->ma_giao_dich),
            rawurlencode($bank['account_name'])
        );

        return view('employer.packages.payment', compact(
            'order',
            'bank',
            'ewallet',
            'support',
            'vietQrUrl'
        ));
    }

    /**
     * Cho phép HR đổi phương thức thanh toán khi đơn vẫn đang ở trạng thái chờ thanh toán.
     */
    public function changePaymentMethod(Request $request, CompanyOrder $order)
    {
        Gate::authorize('update', $order);

        if ($order->trang_thai_thanh_toan !== CompanyOrder::STATUS_PENDING) {
            return back()->with('error', 'Không thể đổi phương thức cho đơn hàng đã hoàn tất hoặc đã hủy.');
        }

        $validated = $request->validate([
            'phuong_thuc_thanh_toan' => ['required', Rule::in(array_keys(CompanyOrder::PAYMENT_METHODS))],
        ]);

        $order->update([
            'phuong_thuc_thanh_toan' => $validated['phuong_thuc_thanh_toan'],
        ]);

        return back()->with('success', 'Đã cập nhật phương thức thanh toán.');
    }

    /**
     * Hủy đơn hàng đang chờ thanh toán.
     */
    public function cancelOrder(CompanyOrder $order)
    {
        Gate::authorize('update', $order);

        try {
            $this->orderService->cancelOrder($order);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('employer.packages.my')
            ->with('success', 'Đã hủy đơn hàng ' . $order->ma_giao_dich . '.');
    }

    /**
     * Nút giả lập thanh toán thành công (CHỈ HOẠT ĐỘNG Ở MÔI TRƯỜNG LOCAL ĐỂ TEST).
     */
    public function simulatePay(CompanyOrder $order)
    {
        abort_unless(app()->environment('local'), 403, 'Tính năng chỉ khả dụng ở môi trường thử nghiệm.');
        Gate::authorize('update', $order);

        try {
            $this->orderService->activateOrder(
                $order,
                Auth::id(),
                'Kích hoạt gói (Giả lập thanh toán môi trường local)'
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('employer.packages.my')
            ->with('success', 'Thanh toán thành công! Gói dịch vụ đã được kích hoạt vào tài khoản công ty.');
    }

    /**
     * Trang quản lý gói đang dùng, lịch sử đơn hàng & nhật ký trừ lượt.
     */
    public function myPackages()
    {
        $company = $this->company();
        $quotaSummary = $this->quotaService->getSummary($company);

        $orders = CompanyOrder::with('package')
            ->where('company_id', $company->id)
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'orders_page');

        $logs = CompanyPackageLog::with(['order', 'job:id,tieu_de', 'actor'])
            ->where('company_id', $company->id)
            ->orderByDesc('id')
            ->paginate(12, ['*'], 'logs_page');

        return view('employer.packages.my-packages', compact(
            'company',
            'quotaSummary',
            'orders',
            'logs'
        ));
    }

    private function company(): Company
    {
        $company = Auth::user()?->employer?->company;
        abort_if(!$company, 403, 'Tài khoản của bạn chưa được liên kết với công ty nào.');

        return $company;
    }

}