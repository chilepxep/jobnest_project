<?php

namespace App\Models;

use App\Traits\HasManagedFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Company extends Model
{
    use HasManagedFiles;

    public const SCALES = [
        '1-10'      => '1 - 10 nhân viên',
        '11-50'     => '11 - 50 nhân viên',
        '51-200'    => '51 - 200 nhân viên',
        '201-500'   => '201 - 500 nhân viên',
        '501-1000'  => '501 - 1.000 nhân viên',
        '1000+'     => 'Trên 1.000 nhân viên',
    ];

    public const STATUSES = [
        'cho_duyet' => ['label' => 'Chờ Admin phê duyệt', 'badge' => 'bg-label-warning'],
        'da_duyet'  => ['label' => 'Đã xác thực',         'badge' => 'bg-label-success'],
        'tu_choi'   => ['label' => 'Bị từ chối duyệt',    'badge' => 'bg-label-danger'],
        'tam_khoa'  => ['label' => 'Tạm khóa',            'badge' => 'bg-label-secondary'],
    ];

    protected $fillable = [
        'ten_cong_ty', 'slug', 'mo_ta', 'logo_url', 'cover_image_url',
        'website', 'quy_mo', 'industry_id', 'province_id', 'district_id',
        'dia_chi_chi_tiet', 'email_lien_he', 'hotline', 'ma_so_thue',
        'trang_thai', 'ly_do_tu_choi', 'so_nguoi_theo_doi',
    ];

    /** Tự động dọn ảnh trên disk 'public' nếu công ty bị xóa */
    protected array $managedFiles = [
        'logo_url'        => 'public',
        'cover_image_url' => 'public',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($company) {
            if (empty($company->slug)) {
                $base = Str::slug($company->ten_cong_ty) ?: 'cong-ty';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $company->slug = $slug;
            }
        });
    }

    public function getLogoFullUrlAttribute(): string
    {
        return $this->resolveManagedFileUrl('logo_url', 'images/default-company.png', 'public');
    }

    public function getCoverFullUrlAttribute(): ?string
    {
        return $this->resolveManagedFileUrl('cover_image_url', null, 'public');
    }

    public function employers(): HasMany
    {
        return $this->hasMany(Employer::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(Job::class);
    }

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }
}