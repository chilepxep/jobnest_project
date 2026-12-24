<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Application;

class Candidate extends Model
{
    public const GENDERS = [
    'nam'  => 'Nam',
    'nu'   => 'Nữ',
    'khac' => 'Khác',
];

public const SKILL_LEVELS = [
    'co_ban'     => 'Cơ bản',
    'trung_binh' => 'Trung bình',
    'thanh_thao' => 'Thành thạo',
    'chuyen_gia' => 'Chuyên gia',
];

    public const EDUCATION_LABELS = [
       'trung_hoc'   => 'Trung học',
        'trung_cap'   => 'Trung cấp',
        'cao_dang'    => 'Cao đẳng',
        'dai_hoc'     => 'Đại học',
        'sau_dai_hoc' => 'Sau đại học',
    ];

    public const JOB_SEARCH_STATUSES = [
        'dang_tim_viec'      => 'Đang tìm việc',
        'san_sang_phong_van' => 'Sẵn sàng phỏng vấn',
        'khong_tim_viec'     => 'Không tìm việc',
    ];

    protected $fillable = [
        'user_id',
        'ho_ten',
        'ngay_sinh',
        'gioi_tinh',
        'province_id',
        'district_id',
        'dia_chi_chi_tiet',
        'muc_tieu_nghe_nghiep',
        'so_nam_kinh_nghiem',
        'trinh_do_hoc_van',
        'muc_luong_mong_muon',
        'trang_thai_tim_viec',
    ];

    protected $casts = [
        'ngay_sinh'           => 'date',
        'so_nam_kinh_nghiem'  => 'float',
        'muc_luong_mong_muon' => 'integer',
    ];

    public function user(): BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

    public function province(): BelongsTo 
    {
        return $this->belongsTo(Province::class);
    }

    public function district(): BelongsTo 
    {
        return $this->belongsTo(District::class);
    }

    public function cvs(): HasMany 
    {
        return $this->hasMany(Cv::class);
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(CandidateExperience::class)
            ->orderByDesc('dang_lam_viec')
            ->orderByDesc('tu_thang');
    }

    public function educations(): HasMany 
    {
        return $this->hasMany(CandidateEducation::class)
        ->orderByDesc('dang_hoc')
        ->orderByDesc('tu_nam');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'candidate_skills')
        ->withPivot('muc_do');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'candidate_id');
    }

    public function industries(): BelongsToMany
    {
    return $this->belongsToMany(Industry::class, 'candidate_industries', 'candidate_id', 'industry_id');
    }

    public function followedCompanies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'followed_companies', 'candidate_id', 'company_id')
            ->withPivot('created_at')
            ->orderByPivot('created_at', 'desc');
    }

    public function companyReviews(): HasMany
    {
        return $this->hasMany(CompanyReview::class);
    }

    public function savedJobs(): BelongsToMany
        {
            return $this->belongsToMany(Job::class, 'saved_jobs', 'candidate_id', 'job_id')
                ->withPivot('created_at')
                ->orderByPivot('created_at', 'desc');
        }

    /**
 * Đánh giá mức độ hoàn thiện hồ sơ và điều kiện được phép ứng tuyển.
 */
public function profileCompletion(): array
{
    $user = $this->relationLoaded('user') ? $this->user : $this->user()->first();

    $industriesCount  = $this->industries_count  ?? $this->industries()->count();
    $skillsCount      = $this->skills_count      ?? $this->skills()->count();
    $cvsCount         = $this->cvs_count         ?? $this->cvs()->count();
    $experiencesCount = $this->experiences_count ?? $this->experiences()->count();
    $educationsCount  = $this->educations_count  ?? $this->educations()->count();

    // 1. Các hạng mục BẮT BUỘC để được nộp đơn ứng tuyển
    $requiredChecks = [
        'ho_ten'               => ['label' => 'Họ và tên', 'done' => filled($this->ho_ten)],
        'phone'                => ['label' => 'Số điện thoại liên hệ', 'done' => filled($user?->phone)],
        'ngay_sinh'            => ['label' => 'Ngày sinh', 'done' => ! is_null($this->ngay_sinh)],
        'gioi_tinh'            => ['label' => 'Giới tính', 'done' => filled($this->gioi_tinh)],
        'location'             => ['label' => 'Tỉnh/Thành & Quận/Huyện', 'done' => ! is_null($this->province_id) && ! is_null($this->district_id)],
        'trinh_do_hoc_van'     => ['label' => 'Trình độ học vấn', 'done' => filled($this->trinh_do_hoc_van)],
        'so_nam_kinh_nghiem'   => ['label' => 'Số năm kinh nghiệm', 'done' => ! is_null($this->so_nam_kinh_nghiem)],
        'muc_luong_mong_muon'  => ['label' => 'Mức lương mong muốn', 'done' => (int) $this->muc_luong_mong_muon > 0],
        'muc_tieu_nghe_nghiep' => ['label' => 'Mục tiêu nghề nghiệp', 'done' => filled($this->muc_tieu_nghe_nghiep)],
        'industries'           => ['label' => 'Ít nhất 1 ngành nghề quan tâm', 'done' => $industriesCount > 0],
        
        'cvs'                  => ['label' => 'Ít nhất 1 CV (tải lên hoặc tạo online)', 'done' => $cvsCount > 0],
    ];

    // 2. Các hạng mục KHUYẾN NGHỊ (tăng độ uy tín hồ sơ, không chặn ứng tuyển)
    $recommendedChecks = [
        'avatar'           => ['label' => 'Ảnh đại diện', 'done' => filled($user?->avatar_url)],
        'dia_chi_chi_tiet' => ['label' => 'Địa chỉ chi tiết', 'done' => filled($this->dia_chi_chi_tiet)],
        'skills'               => ['label' => 'Ít nhất 1 kỹ năng chuyên môn', 'done' => $skillsCount > 0],
        'experiences'      => ['label' => 'Kinh nghiệm làm việc', 'done' => $experiencesCount > 0],
        'educations'       => ['label' => 'Quá trình học vấn', 'done' => $educationsCount > 0],
    ];

    $allChecks = array_merge($requiredChecks, $recommendedChecks);
    $doneTotal = count(array_filter($allChecks, fn ($item) => $item['done']));
    $percent   = (int) round(($doneTotal / count($allChecks)) * 100);

    $missingRequired = array_values(array_map(
        fn ($item) => $item['label'],
        array_filter($requiredChecks, fn ($item) => ! $item['done'])
    ));

    $missingRecommended = array_values(array_map(
        fn ($item) => $item['label'],
        array_filter($recommendedChecks, fn ($item) => ! $item['done'])
    ));

    return [
        'percent'             => $percent,
        'can_apply'           => empty($missingRequired),
        'missing_required'    => $missingRequired,
        'missing_recommended' => $missingRecommended,
        'required_done'       => count($requiredChecks) - count($missingRequired),
        'required_total'      => count($requiredChecks),
    ];
}

}