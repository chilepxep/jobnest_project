<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyPackageLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'company_id',
        'company_order_id',
        'job_id',
        'actor_id',
        'hanh_dong',
        'loai_han_muc',
        'so_luong_thay_doi',
        'ghi_chu',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(CompanyOrder::class, 'company_order_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}