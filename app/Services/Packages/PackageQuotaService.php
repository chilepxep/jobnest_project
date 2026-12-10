<?php

namespace App\Services\Packages;

use App\Models\Company;
use App\Models\CompanyOrder;
use App\Models\CompanyPackageLog;
use App\Models\Job;
use Carbon\Carbon;
use DomainException;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PackageQuotaService
{
    /** Số ngày mặc định duy trì nhãn Ưu tiên / Hot khi áp dụng lên 1 tin */
    private const DEFAULT_BOOST_DAYS = 14;

    /**
     * Tổng hợp toàn bộ hạn mức còn lại của công ty để hiển thị trên Dashboard & form Đăng tin.
     */
    public function getSummary(Company $company): array
    {
        $orders = $this->getActiveOrders($company);

        $postRemaining     = 0;
        $fullCvRemaining   = 0;
        $priorityRemaining = 0;
        $hotRemaining      = 0;

        foreach ($orders as $order) {
            $type = $order->gioi_han_snapshot['loai'] ?? $order->package?->loai;

            if (in_array($type, ['dang_tin', 'goi_dich_vu'], true)) {
                $postRemaining += max(0, (int) $order->so_luot_con_lai);
            }

            // Gói 'xem_cv' nếu không cấu hình riêng so_tin_xem_cv_day_du thì dùng so_luot_con_lai
            if ($type === 'xem_cv' && $order->snapshotLimit('so_tin_xem_cv_day_du') === 0) {
                $fullCvRemaining += max(0, (int) $order->so_luot_con_lai);
            } else {
                $fullCvRemaining += $order->remainingFullCvSlots();
            }

            $priorityRemaining += $order->remainingPrioritySlots();
            $hotRemaining      += $order->remainingHotSlots();
        }

        return [
            'active_orders_count' => $orders->count(),
            'post_remaining'      => $postRemaining,
            'full_cv_remaining'   => $fullCvRemaining,
            'priority_remaining'  => $priorityRemaining,
            'hot_remaining'       => $hotRemaining,
            'nearest_expiry'      => $orders->whereNotNull('ngay_het_han')->sortBy('ngay_het_han')->first()?->ngay_het_han,
            'orders'              => $orders,
        ];
    }

    /**
     * Áp dụng gói khi đăng tin mới:
     * $options = ['consume_post' => bool, 'enable_full_cv' => bool, 'enable_priority' => bool, 'enable_hot' => bool]
     */
    public function applyForNewJob(Company $company, Job $job, array $options = [], ?int $actorId = null): ?CompanyOrder
    {
        $consumePost    = (bool) ($options['consume_post'] ?? false);
        $enableFullCv   = (bool) ($options['enable_full_cv'] ?? false);
        $enablePriority = (bool) ($options['enable_priority'] ?? false);
        $enableHot      = (bool) ($options['enable_hot'] ?? false);

        return DB::transaction(function () use ($company, $job, $consumePost, $enableFullCv, $enablePriority, $enableHot, $actorId) {
            $primaryOrder = null;

            if ($consumePost) {
                $primaryOrder = $this->consumePostSlot($company, $job, $actorId);
            }

            if ($enableFullCv && !$job->quyen_xem_cv_day_du) {
                $usedOrder = $this->unlockJobFullCv($company, $job, $actorId);
                $primaryOrder ??= $usedOrder;
            }

            if ($enablePriority) {
                $usedOrder = $this->applyBoostToJob($company, $job, 'priority', $actorId);
                $primaryOrder ??= $usedOrder;
            }

            if ($enableHot) {
                $usedOrder = $this->applyBoostToJob($company, $job, 'hot', $actorId);
                $primaryOrder ??= $usedOrder;
            }

            if ($primaryOrder && !$job->company_order_id) {
                $job->update(['company_order_id' => $primaryOrder->id]);
            }

            return $primaryOrder;
        });
    }

    /**
     * Trừ 1 lượt đăng tin từ đơn sắp hết hạn nhất.
     */
    public function consumePostSlot(Company $company, Job $job, ?int $actorId = null): CompanyOrder
    {
        return DB::transaction(function () use ($company, $job, $actorId) {
            $order = $this->lockUsableOrders($company)
                ->first(function (CompanyOrder $o) {
                    $type = $o->gioi_han_snapshot['loai'] ?? $o->package?->loai;
                    return in_array($type, ['dang_tin', 'goi_dich_vu'], true)
                        && (int) $o->so_luot_con_lai > 0;
                });

            if (!$order) {
                throw new DomainException('Công ty đã hết lượt đăng tin. Vui lòng mua thêm gói dịch vụ.');
            }

            $order->decrement('so_luot_con_lai');

            $job->update(['company_order_id' => $order->id]);

            $this->log($company->id, $order->id, $job->id, $actorId, 'dang_tin', 'so_luot', -1, 'Đăng tin: ' . $job->tieu_de);

            return $order->fresh();
        });
    }

    /**
     * Mở khóa quyền xem Full CV & liên hệ ứng viên cho 1 tin tuyển dụng.
     */
    public function unlockJobFullCv(Company $company, Job $job, ?int $actorId = null): CompanyOrder
    {
        if ((int) $job->company_id !== (int) $company->id) {
            throw new DomainException('Tin tuyển dụng không thuộc công ty của bạn.');
        }

        if ($job->quyen_xem_cv_day_du) {
            throw new DomainException('Tin tuyển dụng này đã được mở khóa xem Full CV trước đó.');
        }

        return DB::transaction(function () use ($company, $job, $actorId) {
            $order = $this->lockUsableOrders($company)
                ->first(function (CompanyOrder $o) {
                    $type = $o->gioi_han_snapshot['loai'] ?? $o->package?->loai;
                    if ($type === 'xem_cv' && $o->snapshotLimit('so_tin_xem_cv_day_du') === 0) {
                        return (int) $o->so_luot_con_lai > 0;
                    }
                    return $o->remainingFullCvSlots() > 0;
                });

            if (!$order) {
                throw new DomainException('Bạn đã hết lượt mở khóa Full CV. Vui lòng nâng cấp hoặc mua thêm gói dịch vụ.');
            }

            $type = $order->gioi_han_snapshot['loai'] ?? $order->package?->loai;
            if ($type === 'xem_cv' && $order->snapshotLimit('so_tin_xem_cv_day_du') === 0) {
                $order->decrement('so_luot_con_lai');
            } else {
                $order->increment('da_dung_tin_xem_cv');
            }

            $job->update([
                'quyen_xem_cv_day_du' => true,
                'company_order_id'    => $job->company_order_id ?: $order->id,
            ]);

            $this->log($company->id, $order->id, $job->id, $actorId, 'mo_khoa_cv', 'tin_xem_cv', -1, 'Mở khóa Full CV cho tin: ' . $job->tieu_de);

            return $order->fresh();
        });
    }

    /**
     * Gắn quyền lợi Tin Ưu tiên ('priority') hoặc Tin Hot ('hot') + đẩy tin lên đầu.
     */
    public function applyBoostToJob(Company $company, Job $job, string $type, ?int $actorId = null): CompanyOrder
    {
        if ((int) $job->company_id !== (int) $company->id) {
            throw new DomainException('Tin tuyển dụng không thuộc công ty của bạn.');
        }

        if (!in_array($type, ['priority', 'hot'], true)) {
            throw new DomainException('Loại đẩy tin không hợp lệ.');
        }

        return DB::transaction(function () use ($company, $job, $type, $actorId) {
            $order = $this->lockUsableOrders($company)
                ->first(fn (CompanyOrder $o) => $type === 'priority'
                    ? $o->remainingPrioritySlots() > 0
                    : $o->remainingHotSlots() > 0
                );

            if (!$order) {
                $label = $type === 'priority' ? 'tin ưu tiên' : 'tin Hot';
                throw new DomainException("Công ty đã hết lượt {$label}. Vui lòng mua thêm gói dịch vụ.");
            }

            $until = $this->resolveBoostUntil($order);
            $updates = [
                'pushed_at'        => now(),
                'company_order_id' => $job->company_order_id ?: $order->id,
            ];

            if ($type === 'priority') {
                $order->increment('da_dung_tin_uu_tien');
                $updates['urgent_until'] = $this->maxDate($job->urgent_until, $until);
                if (!empty($order->gioi_han_snapshot['hien_thi_noi_bat'])) {
                    $updates['highlight_until'] = $this->maxDate($job->highlight_until, $until);
                }
                $action = 'gan_tin_uu_tien';
                $quotaKey = 'tin_uu_tien';
                $note = 'Gắn Tin Ưu tiên & đẩy tin: ' . $job->tieu_de;
            } else {
                $order->increment('da_dung_tin_hot');
                $updates['hot_until'] = $this->maxDate($job->hot_until, $until);
                $action = 'gan_tin_hot';
                $quotaKey = 'tin_hot';
                $note = 'Gắn Tin Hot & đẩy tin: ' . $job->tieu_de;
            }

            $job->update($updates);
            $this->log($company->id, $order->id, $job->id, $actorId, $action, $quotaKey, -1, $note);

            return $order->fresh();
        });
    }

    private function getActiveOrders(Company $company): Collection
    {
        return CompanyOrder::with('package')
            ->where('company_id', $company->id)
            ->active()
            ->orderByRaw('ngay_het_han IS NULL ASC, ngay_het_han ASC, id ASC')
            ->get();
    }

    private function lockUsableOrders(Company $company): Collection
    {
        return CompanyOrder::with('package')
            ->where('company_id', $company->id)
            ->active()
            ->orderByRaw('ngay_het_han IS NULL ASC, ngay_het_han ASC, id ASC')
            ->lockForUpdate()
            ->get();
    }

    private function resolveBoostUntil(CompanyOrder $order): Carbon
    {
        $defaultUntil = now()->addDays(self::DEFAULT_BOOST_DAYS);
        if ($order->ngay_het_han && $order->ngay_het_han->lt($defaultUntil)) {
            return $order->ngay_het_han->copy();
        }
        return $defaultUntil;
    }

    private function maxDate(?Carbon $current, Carbon $candidate): Carbon
    {
        return ($current && $current->gt($candidate)) ? $current : $candidate;
    }

    private function log(
        int $companyId,
        int $orderId,
        ?int $jobId,
        ?int $actorId,
        string $action,
        string $quotaKey,
        int $delta,
        string $note
    ): void {
        CompanyPackageLog::create([
            'company_id'        => $companyId,
            'company_order_id'  => $orderId,
            'job_id'            => $jobId,
            'actor_id'          => $actorId,
            'hanh_dong'         => $action,
            'loai_han_muc'      => $quotaKey,
            'so_luong_thay_doi' => $delta,
            'ghi_chu'           => $note,
        ]);
    }
}