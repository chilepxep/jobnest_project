<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompanyOrder extends Model
{
    public $timestamps = false;

    public const STATUS_PENDING = 'cho_thanh_toan';
    public const STATUS_PAID    = 'da_thanh_toan';
    public const STATUS_FAILED  = 'that_bai';

    public const STATUSES = [
        self::STATUS_PENDING => ['label' => 'Chờ thanh toán', 'badge' => 'bg-label-warning'],
        self::STATUS_PAID    => ['label' => 'Đã thanh toán',  'badge' => 'bg-label-success'],
        self::STATUS_FAILED  => ['label' => 'Thất bại / Hủy', 'badge' => 'bg-label-danger'],
    ];

    public const PAYMENT_METHODS = [
        'chuyen_khoan'  => 'Chuyển khoản ngân hàng (VietQR)',
        'vi_dien_tu'    => 'Ví điện tử (MoMo / ZaloPay)',
        'the_tin_dung'  => 'Thẻ tín dụng / Thẻ ATM nội địa',
        'lien_he_admin' => 'Liên hệ Admin / Tư vấn viên hỗ trợ',
    ];

    protected $fillable = [
        'company_id',
        'package_id',
        'so_tien',
        'phuong_thuc_thanh_toan',
        'ma_giao_dich',
        'trang_thai_thanh_toan',
        'so_luot_con_lai',
        'gioi_han_snapshot',
        'da_dung_tin_xem_cv',
        'da_dung_tin_uu_tien',
        'da_dung_tin_hot',
        'ngay_mua',
        'ngay_het_han',
    ];

    protected $casts = [
        'so_tien'             => 'integer',
        'so_luot_con_lai'     => 'integer',
        'gioi_han_snapshot'   => 'array',
        'da_dung_tin_xem_cv'  => 'integer',
        'da_dung_tin_uu_tien' => 'integer',
        'da_dung_tin_hot'     => 'integer',
        'ngay_mua'            => 'datetime',
        'ngay_het_han'        => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(CompanyPackageLog::class, 'company_order_id');
    }

    /**
     * Lọc các đơn đã thanh toán và còn hiệu lực (tận dụng index idx_active_orders).
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('trang_thai_thanh_toan', self::STATUS_PAID)
            ->where(function (Builder $q) {
                $q->whereNull('ngay_het_han')
                  ->orWhere('ngay_het_han', '>', now());
            });
    }

    public function isExpired(): bool
    {
        return $this->ngay_het_han !== null && $this->ngay_het_han->isPast();
    }

    public function isUsable(): bool
    {
        return $this->trang_thai_thanh_toan === self::STATUS_PAID && !$this->isExpired();
    }

    public function snapshotLimit(string $key, int $default = 0): int
    {
        return (int) ($this->gioi_han_snapshot[$key] ?? $default);
    }

    public function remainingFullCvSlots(): int
    {
        return max(0, $this->snapshotLimit('so_tin_xem_cv_day_du') - (int) $this->da_dung_tin_xem_cv);
    }

    public function remainingPrioritySlots(): int
    {
        return max(0, $this->snapshotLimit('so_tin_uu_tien') - (int) $this->da_dung_tin_uu_tien);
    }

    public function remainingHotSlots(): int
    {
        return max(0, $this->snapshotLimit('so_tin_hot') - (int) $this->da_dung_tin_hot);
    }

    public function getPackageNameAttribute(): string
    {
        return $this->gioi_han_snapshot['ten_goi']
            ?? $this->package?->ten_goi
            ?? ('Gói #' . $this->package_id);
    }
}