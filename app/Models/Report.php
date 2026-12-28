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

    public const STATUS_BADGES = [
        'cho_xu_ly' => 'bg-warning bg-opacity-10 text-warning',
        'da_xu_ly'  => 'bg-success bg-opacity-10 text-success',
        'bo_qua'    => 'bg-secondary bg-opacity-10 text-secondary',
    ];

    public const REASONS = [
        'job' => [
            'Lừa đảo, thu phí ứng viên trái phép',
            'Thông tin mô tả / mức lương sai sự thật',
            'Tin tuyển dụng có nội dung phản cảm, vi phạm pháp luật',
            'Tin hết hạn hoặc đăng trùng lặp nhiều lần',
            'Lý do khác',
        ],
        'company' => [
            'Công ty có dấu hiệu lừa đảo, mạo danh',
            'Thông tin doanh nghiệp / địa chỉ không chính xác',
            'Môi trường làm việc / nội dung giới thiệu vi phạm quy định',
            'Lý do khác',
        ],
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