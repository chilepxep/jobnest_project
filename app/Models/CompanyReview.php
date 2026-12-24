<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyReview extends Model
{
    public const UPDATED_AT = null;

    public const STATUSES = [
        'cho_duyet' => ['label' => 'Chờ duyệt',  'badge' => 'bg-warning bg-opacity-10 text-warning'],
        'da_duyet'  => ['label' => 'Đã duyệt',   'badge' => 'bg-success bg-opacity-10 text-success'],
        'tu_choi'   => ['label' => 'Bị từ chối', 'badge' => 'bg-danger bg-opacity-10 text-danger'],
    ];

    protected $fillable = [
        'company_id',
        'candidate_id',
        'diem_danh_gia',
        'tieu_de',
        'noi_dung',
        'trang_thai',
    ];

    protected $casts = [
        'diem_danh_gia' => 'integer',
        'created_at'    => 'datetime',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }
}