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
use App\Models\CvView;
use App\Models\Employer;
use App\Models\Application;

class PackageQuotaService
{
    /** Số ngày mặc định duy trì nhãn Ưu tiên / Hot khi áp dụng lên 1 tin */
    private const DEFAULT_BOOST_DAYS = 14;

    /**
     * Tổng hợp toàn bộ hạn mức còn lại của công ty để hiển thị trên Dashboard & form Đăng tin.
     */
    public function getSummary(Company $company, int $warningDays = 3): array
    {
        $orders = $this->getActiveOrders($company);

        $postRemaining     = 0;
        $fullCvRemaining   = 0;
        $singleCvRemaining = 0;
        $priorityRemaining = 0;
        $hotRemaining      = 0;

        foreach ($orders as $order) {
            $type = $order->gioi_han_snapshot['loai'] ?? $order->package?->loai;

            if (in_array($type, ['dang_tin', 'goi_dich_vu'], true)) {
                $postRemaining += max(0, (int) $order->so_luot_con_lai);
            }

            if ($type === 'xem_cv') {
                $singleCvRemaining += max(0, (int) $order->so_luot_con_lai);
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
            'single_cv_remaining' => $singleCvRemaining,
            'priority_remaining'  => $priorityRemaining,
            'hot_remaining'       => $hotRemaining,
            'nearest_expiry'      => $orders->whereNotNull('ngay_het_han')->sortBy('ngay_het_han')->first()?->ngay_het_han,
            'expiring_orders'     => $this->filterExpiringOrders($orders, $warningDays),
            'orders'              => $orders,
        ];
    }

    /**
     * Lấy danh sách gói sắp hết hạn trong vòng $days ngày mà vẫn còn lượt chưa dùng.
     */
    public function getExpiringOrders(Company $company, int $days = 3)
    {
        return $this->filterExpiringOrders($this->getActiveOrders($company), $days);
    }

    private function filterExpiringOrders($orders, int $days = 3)
    {
        $threshold = now()->addDays($days);

        return $orders
            ->filter(function (CompanyOrder $order) use ($threshold) {
                if (!$order->ngay_het_han || $order->ngay_het_han->gt($threshold)) {
                    return false;
                }

                // Chỉ cảnh báo nếu gói đó vẫn còn ít nhất 1 loại lượt chưa dùng
                return (int) $order->so_luot_con_lai > 0
                    || $order->remainingFullCvSlots() > 0
                    || $order->remainingPrioritySlots() > 0
                    || $order->remainingHotSlots() > 0;
            })
            ->sortBy('ngay_het_han')
            ->values();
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
     * Mở khóa quyền xem Full CV cho toàn bộ ứng viên của 1 TIN TUYỂN DỤNG
     * (Chỉ tiêu thụ từ so_tin_xem_cv_day_du của gói dịch vụ, không đụng vào gói xem_cv lẻ).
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
                    return $type !== 'xem_cv' && $o->remainingFullCvSlots() > 0;
                });

            if (!$order) {
                throw new DomainException('Công ty đã hết lượt mở khóa Full CV theo tin. Bạn có thể mua thêm gói dịch vụ hoặc mở khóa lẻ từng hồ sơ ứng viên.');
            }

            $order->increment('da_dung_tin_xem_cv');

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

    /**
     * Kiểm tra công ty có quyền xem liên hệ của 1 ứng viên hay không
     * (Đã mở khóa lẻ trong cv_views HOẶC đã nộp vào tin có quyen_xem_cv_day_du = 1 của công ty).
     */
    public function canCompanyViewCandidate(Company $company, int $candidateId, ?int $cvId = null): bool
    {
        if ($this->hasUnlockedCandidateCv($company, $candidateId, $cvId)) {
            return true;
        }

        return Application::where('candidate_id', $candidateId)
            ->whereHas('job', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                  ->where('quyen_xem_cv_day_du', true);
            })
            ->exists();
    }

    /**
     * Lấy danh sách candidate_id (dạng map [id => true]) mà công ty ĐÃ có quyền xem liên hệ
     * trong tập $candidateIds truyền vào (chỉ tốn tối đa 2 query, tránh N+1 ở trang danh sách).
     */
    public function getUnlockedCandidateMap(Company $company, array $candidateIds): array
    {
        if (empty($candidateIds)) {
            return [];
        }

        // 1. Các ứng viên đã mở khóa lẻ trong cv_views
        $fromCvViews = CvView::whereHas('employer', fn ($q) => $q->where('company_id', $company->id))
            ->whereIn('candidate_id', $candidateIds)
            ->pluck('candidate_id')
            ->all();

        // 2. Các ứng viên đã ứng tuyển vào tin đã mở Full CV của công ty
        $fromFullCvJobs = Application::whereIn('candidate_id', $candidateIds)
            ->whereHas('job', function ($q) use ($company) {
                $q->where('company_id', $company->id)
                  ->where('quyen_xem_cv_day_du', true);
            })
            ->pluck('candidate_id')
            ->all();

        $mergedIds = array_unique(array_merge($fromCvViews, $fromFullCvJobs));

        return array_fill_keys($mergedIds, true);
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

    /**
     * Kiểm tra ứng viên (hoặc CV cụ thể) đã từng được mở khóa bởi bất kỳ HR nào trong công ty chưa.
     */
    public function hasUnlockedCandidateCv(Company $company, int $candidateId, ?int $cvId = null): bool
    {
        return CvView::where('candidate_id', $candidateId)
            ->when($cvId !== null, function ($q) use ($cvId) {
                $q->where(function ($sub) use ($cvId) {
                    $sub->where('cv_id', $cvId)->orWhereNull('cv_id');
                });
            })
            ->whereHas('employer', fn ($q) => $q->where('company_id', $company->id))
            ->exists();
    }

    /**
     * Kiểm tra HR có quyền xem thông tin liên hệ + CV gốc của một đơn ứng tuyển hay không:
     * Đúng khi (1) Tin tuyển dụng đã bật Full CV HOẶC (2) Hồ sơ ứng viên đã được mở khóa lẻ trong cv_views.
     */
    public function canViewApplicationContact(Company $company, Job $job, int $candidateId, ?int $cvId = null): bool
    {
        if ($job->quyen_xem_cv_day_du) {
            return true;
        }

        return $this->hasUnlockedCandidateCv($company, $candidateId, $cvId);
    }

    /**
     * Mở khóa lẻ 1 hồ sơ ứng viên bằng gói `loai = 'xem_cv'` và lưu vào bảng `cv_views`.
     * An toàn chống trừ trùng nếu ứng viên đã được mở khóa trước đó trong công ty.
     */
    public function unlockCandidateCv(
        Company $company,
        Employer $employer,
        int $candidateId,
        ?int $cvId = null,
        ?int $jobId = null
    ): CvView {
        if ((int) $employer->company_id !== (int) $company->id) {
            throw new DomainException('Tài khoản nhà tuyển dụng không thuộc công ty này.');
        }

        return DB::transaction(function () use ($company, $employer, $candidateId, $cvId, $jobId) {
            $existing = CvView::where('candidate_id', $candidateId)
                ->when($cvId !== null, function ($q) use ($cvId) {
                    $q->where(function ($sub) use ($cvId) {
                        $sub->where('cv_id', $cvId)->orWhereNull('cv_id');
                    });
                })
                ->whereHas('employer', fn ($q) => $q->where('company_id', $company->id))
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            $order = $this->lockUsableOrders($company)
                ->first(function (CompanyOrder $o) {
                    $type = $o->gioi_han_snapshot['loai'] ?? $o->package?->loai;
                    return $type === 'xem_cv' && (int) $o->so_luot_con_lai > 0;
                });

            if (!$order) {
                throw new DomainException('Công ty đã hết lượt mở khóa lẻ hồ sơ ứng viên. Vui lòng mua thêm gói Xem CV.');
            }

            $order->decrement('so_luot_con_lai');

            $cvView = CvView::create([
                'employer_id'      => $employer->id,
                'candidate_id'     => $candidateId,
                'cv_id'            => $cvId,
                'company_order_id' => $order->id,
            ]);

            $this->log(
                $company->id,
                $order->id,
                $jobId,
                $employer->user_id,
                'mo_khoa_cv',
                'xem_cv_le',
                -1,
                "Mở khóa lẻ hồ sơ ứng viên #{$candidateId}" . ($cvId ? " (CV #{$cvId})" : '')
            );

            return $cvView;
        });
    }
}