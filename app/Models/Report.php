<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    public const UPDATED_AT = null;

    public const STATUS_LABELS = [
        'cho_xu_ly' => 'Chờ xử lý',
        'da_xu_ly'  => 'Đã xử lý',
        'bo_qua'    => 'Đã đóng',
    ];

    protected $fillable = [
        'user_id',
        'reportable_type',
        'reportable_id',
        'ly_do',
        'mo_ta',
        'trang_thai',
        'admin_id',
        'ghi_chu_xu_ly',
        'ngay_xu_ly',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'ngay_xu_ly' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class);
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }
}