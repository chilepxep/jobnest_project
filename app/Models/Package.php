<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    public $timestamps = false;

    public const TYPES = [
        'dang_tin'    => 'Gói đăng tin',
        'xem_cv'      => 'Gói xem hồ sơ CV',
        'goi_dich_vu' => 'Gói dịch vụ tổng hợp',
    ];

    protected $fillable = [
        'ma_goi',
        'ten_goi',
        'loai',
        'gia',
        'so_ngay_hieu_luc',
        'so_luot',
        'so_tin_xem_cv_day_du',
        'so_tin_uu_tien',
        'so_tin_hot',
        'hien_thi_noi_bat',
        'mo_ta',
        'dang_ban',
    ];

    protected $casts = [
        'gia'                  => 'integer',
        'so_ngay_hieu_luc'     => 'integer',
        'so_luot'              => 'integer',
        'so_tin_xem_cv_day_du' => 'integer',
        'so_tin_uu_tien'       => 'integer',
        'so_tin_hot'           => 'integer',
        'hien_thi_noi_bat'     => 'boolean',
        'dang_ban'             => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(CompanyOrder::class, 'package_id');
    }

    public function scopeSelling(Builder $query): Builder
    {
        return $query->where('dang_ban', true);
    }

    /**
     * Đóng gói cấu hình gói tại thời điểm mua để lưu vào company_orders.gioi_han_snapshot.
     */
    public function toSnapshot(): array
    {
        return [
            'ma_goi'               => $this->ma_goi,
            'ten_goi'              => $this->ten_goi,
            'loai'                 => $this->loai,
            'so_ngay_hieu_luc'     => $this->so_ngay_hieu_luc,
            'so_luot'              => (int) $this->so_luot,
            'so_tin_xem_cv_day_du' => (int) ($this->so_tin_xem_cv_day_du ?? 0),
            'so_tin_uu_tien'       => (int) ($this->so_tin_uu_tien ?? 0),
            'so_tin_hot'           => (int) ($this->so_tin_hot ?? 0),
            'hien_thi_noi_bat'     => (bool) $this->hien_thi_noi_bat,
        ];
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->loai] ?? $this->loai;
    }
}