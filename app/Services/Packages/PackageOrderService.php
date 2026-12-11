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
     * Cấp tự động gói trải nghiệm miễn phí (ma_goi = 'free') cho công ty mới (chỉ cấp 1 lần duy nhất).
     */
    public function grantFreePackage(Company $company, ?int $actorId = null): ?CompanyOrder
    {
        $freePackage = Package::where('ma_goi', 'free')->first();
        if (!$freePackage) {
            return null;
        }

        return DB::transaction(function () use ($company, $freePackage, $actorId) {
            // Chặn cấp trùng nếu công ty đã từng nhận gói free
            $alreadyGranted = CompanyOrder::where('company_id', $company->id)
                ->where('package_id', $freePackage->id)
                ->lockForUpdate()
                ->exists();

            if ($alreadyGranted) {
                return null;
            }

            $snapshot   = $freePackage->toSnapshot();
            $totalTurns = (int) ($snapshot['so_luot'] ?? 0);
            $validDays  = isset($snapshot['so_ngay_hieu_luc']) ? (int) $snapshot['so_ngay_hieu_luc'] : null;

            $order = CompanyOrder::create([
                'company_id'             => $company->id,
                'package_id'             => $freePackage->id,
                'so_tien'                => 0,
                'phuong_thuc_thanh_toan' => null,
                'ma_giao_dich'           => 'FREE-' . $company->id . '-' . now()->format('ymd'),
                'trang_thai_thanh_toan'  => CompanyOrder::STATUS_PAID,
                'so_luot_con_lai'        => $totalTurns,
                'gioi_han_snapshot'      => $snapshot,
                'da_dung_tin_xem_cv'     => 0,
                'da_dung_tin_uu_tien'    => 0,
                'da_dung_tin_hot'        => 0,
                'ngay_mua'               => now(),
                'ngay_het_han'           => ($validDays && $validDays > 0) ? now()->addDays($validDays) : null,
            ]);

            CompanyPackageLog::create([
                'company_id'        => $company->id,
                'company_order_id'  => $order->id,
                'actor_id'          => $actorId,
                'hanh_dong'         => 'kich_hoat_goi',
                'loai_han_muc'      => 'so_luot',
                'so_luong_thay_doi' => $totalTurns,
                'ghi_chu'           => 'Tự động tặng ' . $freePackage->ten_goi,
            ]);

            return $order;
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