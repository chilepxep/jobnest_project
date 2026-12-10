<?php

namespace App\Services\Packages;

use App\Models\Company;
use App\Models\CompanyOrder;
use App\Models\CompanyPackageLog;
use App\Models\Package;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DomainException;

class PackageOrderService
{
    /**
     * Tạo đơn hàng mới ở trạng thái chờ thanh toán và lưu snapshot quyền lợi gói.
     */
    public function createOrder(Company $company, Package $package, string $paymentMethod = 'chuyen_khoan'): CompanyOrder
    {
        if (!$package->dang_ban) {
            throw new DomainException('Gói dịch vụ này hiện đã ngừng kinh doanh.');
        }

        if (!array_key_exists($paymentMethod, CompanyOrder::PAYMENT_METHODS)) {
            throw new DomainException('Phương thức thanh toán không hợp lệ.');
        }

        return DB::transaction(function () use ($company, $package, $paymentMethod) {
            return CompanyOrder::create([
                'company_id'             => $company->id,
                'package_id'             => $package->id,
                'so_tien'                => (int) $package->gia,
                'phuong_thuc_thanh_toan' => $paymentMethod,
                'ma_giao_dich'           => $this->generateTransactionCode($company->id),
                'trang_thai_thanh_toan'  => CompanyOrder::STATUS_PENDING,
                'so_luot_con_lai'        => 0, // Chỉ cộng lượt khi đã thanh toán
                'gioi_han_snapshot'      => $package->toSnapshot(),
                'da_dung_tin_xem_cv'     => 0,
                'da_dung_tin_uu_tien'    => 0,
                'da_dung_tin_hot'        => 0,
                'ngay_mua'               => now(),
                'ngay_het_han'           => null,
            ]);
        });
    }

    /**
     * Kích hoạt đơn hàng sau khi thanh toán thành công (idempotent - an toàn khi webhook/callback gọi lặp).
     */
    public function activateOrder(CompanyOrder $order, ?int $actorId = null, ?string $note = null): CompanyOrder
    {
        return DB::transaction(function () use ($order, $actorId, $note) {
            /** @var CompanyOrder $locked */
            $locked = CompanyOrder::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->trang_thai_thanh_toan === CompanyOrder::STATUS_PAID) {
                return $locked;
            }

            if ($locked->trang_thai_thanh_toan === CompanyOrder::STATUS_FAILED) {
                throw new DomainException('Đơn hàng đã bị hủy, không thể kích hoạt.');
            }

            $snapshot = $locked->gioi_han_snapshot ?: $locked->package->toSnapshot();
            $validDays = isset($snapshot['so_ngay_hieu_luc']) ? (int) $snapshot['so_ngay_hieu_luc'] : null;
            $totalTurns = (int) ($snapshot['so_luot'] ?? 0);

            $locked->update([
                'trang_thai_thanh_toan' => CompanyOrder::STATUS_PAID,
                'so_luot_con_lai'       => $totalTurns,
                'gioi_han_snapshot'     => $snapshot,
                'ngay_het_han'          => ($validDays && $validDays > 0) ? now()->addDays($validDays) : null,
            ]);

            CompanyPackageLog::create([
                'company_id'        => $locked->company_id,
                'company_order_id'  => $locked->id,
                'actor_id'          => $actorId,
                'hanh_dong'         => 'kich_hoat_goi',
                'loai_han_muc'      => 'so_luot',
                'so_luong_thay_doi' => $totalTurns,
                'ghi_chu'           => $note ?: ('Kích hoạt gói ' . ($snapshot['ten_goi'] ?? '')),
            ]);

            return $locked->fresh();
        });
    }

    /**
     * Hủy đơn hàng đang chờ thanh toán.
     */
    public function cancelOrder(CompanyOrder $order): CompanyOrder
    {
        return DB::transaction(function () use ($order) {
            /** @var CompanyOrder $locked */
            $locked = CompanyOrder::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if ($locked->trang_thai_thanh_toan !== CompanyOrder::STATUS_PENDING) {
                throw new DomainException('Chỉ có thể hủy đơn hàng đang ở trạng thái chờ thanh toán.');
            }

            $locked->update([
                'trang_thai_thanh_toan' => CompanyOrder::STATUS_FAILED,
            ]);

            return $locked->fresh();
        });
    }

    private function generateTransactionCode(int $companyId): string
    {
        return 'JN' . $companyId . now()->format('ymdHis') . strtoupper(Str::random(4));
    }
}