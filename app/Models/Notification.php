<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    public const UPDATED_AT = null;

    /** Metadata hiển thị icon và màu sắc theo từng loại thông báo */
    public const TYPES = [
        'ho_so_cap_nhat' => [
            'label' => 'Cập nhật hồ sơ',
            'icon'  => 'bx-briefcase-alt-2',
            'bg'    => 'bg-primary bg-opacity-10 text-primary',
        ],
        'tin_moi_phu_hop' => [
            'label' => 'Việc làm phù hợp',
            'icon'  => 'bx-bell-ring',
            'bg'    => 'bg-info bg-opacity-10 text-info',
        ],
        'tin_duyet' => [
            'label' => 'Tin được duyệt',
            'icon'  => 'bx-check-circle',
            'bg'    => 'bg-success bg-opacity-10 text-success',
        ],
        'tin_tu_choi' => [
            'label' => 'Tin bị từ chối',
            'icon'  => 'bx-x-circle',
            'bg'    => 'bg-danger bg-opacity-10 text-danger',
        ],
        'cong_ty_duyet' => [
            'label' => 'Duyệt công ty',
            'icon'  => 'bx-buildings',
            'bg'    => 'bg-success bg-opacity-10 text-success',
        ],
        'danh_gia_duyet' => [
            'label' => 'Đánh giá công ty',
            'icon'  => 'bx-star',
            'bg'    => 'bg-warning bg-opacity-10 text-warning',
        ],
        'he_thong' => [
            'label' => 'Hệ thống',
            'icon'  => 'bx-info-circle',
            'bg'    => 'bg-secondary bg-opacity-10 text-secondary',
        ],
    ];

    protected $fillable = [
        'user_id',
        'loai',
        'tieu_de',
        'noi_dung',
        'lien_ket',
        'da_doc',
    ];

    protected $casts = [
        'da_doc'     => 'boolean',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('da_doc', false);
    }

    public function getTypeMetaAttribute(): array
    {
        return self::TYPES[$this->loai] ?? self::TYPES['he_thong'];
    }

    /**
     * Hàm tiện ích gửi nhanh 1 thông báo (dùng chung cho Candidate, Employer, Admin)
     */
    public static function send(
        int $userId,
        string $loai,
        string $tieuDe,
        ?string $noiDung = null,
        ?string $lienKet = null
    ): self {
        return self::create([
            'user_id'  => $userId,
            'loai'     => array_key_exists($loai, self::TYPES) ? $loai : 'he_thong',
            'tieu_de'  => $tieuDe,
            'noi_dung' => $noiDung,
            'lien_ket' => $lienKet,
            'da_doc'   => false,
        ]);
    }

//     Notification::send(
//     userId: $application->candidate->user_id,
//     loai: 'ho_so_cap_nhat',
//     tieuDe: "Hồ sơ ứng tuyển vị trí {$application->job->tieu_de} đã chuyển sang: {$statusLabel}",
//     noiDung: $note ?: 'Nhà tuyển dụng vừa cập nhật trạng thái hồ sơ của bạn.',
//     lienKet: route('candidate.applications.index')
// );
}