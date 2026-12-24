<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\District;
use App\Models\Industry;
use App\Models\Job;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Application;
use App\Models\Candidate;


class JobController extends Controller
{
    public const WORK_TYPES = [
        'toan_thoi_gian' => 'Toàn thời gian',
        'ban_thoi_gian'  => 'Bán thời gian',
        'thuc_tap'       => 'Thực tập',
        'tu_do'          => 'Tự do (Freelance)',
        'tu_xa'          => 'Làm từ xa (Remote)',
    ];

    public const LEVELS = [
        'thuc_tap_sinh' => 'Thực tập sinh',
        'nhan_vien'     => 'Nhân viên',
        'truong_nhom'   => 'Trưởng nhóm',
        'quan_ly'       => 'Quản lý',
        'truong_phong'  => 'Trưởng phòng',
        'giam_doc'      => 'Giám đốc',
    ];

    public const EXPERIENCE_RANGES = [
        '0'   => 'Không yêu cầu kinh nghiệm',
        '1'   => 'Dưới 1 năm',
        '1_3' => '1 - 3 năm',
        '3_5' => '3 - 5 năm',
        '5+'  => 'Trên 5 năm',
    ];

    public const COMPANY_SIZES = [
        'duoi_25'   => 'Dưới 25 nhân sự',
        '25_99'     => '25 - 99 nhân sự',
        '100_499'   => '100 - 499 nhân sự',
        '500_999'   => '500 - 999 nhân sự',
        'tren_1000' => 'Trên 1.000 nhân sự',
    ];

    /**
     * Danh sách & bộ lọc tìm kiếm việc làm
     */
    public function index(Request $request)
    {
        $today = now()->toDateString();

        $keyword    = trim((string) $request->input('q', ''));
        $industryId = $request->integer('industry_id') ?: null;
        $provinceId = $request->integer('province_id') ?: null;
        $districtId = $request->integer('district_id') ?: null;
        $workType   = $request->input('loai_hinh_lam_viec');
        $level      = $request->input('cap_bac');
        $expRange   = $request->input('exp');
        $salaryMin  = $request->filled('salary_min') ? max(0, (int) $request->input('salary_min')) : null;
        $sort       = $request->input('sort', 'relevant');

        $query = Job::query()
            ->with([
                'company:id,ten_cong_ty,slug,logo_url,trang_thai',
                'locations.province:id,ten_tinh',
                'locations.district:id,ten_quan_huyen',
                'skills:id,ten_ky_nang',
            ])
            ->where('trang_thai', 'dang_tuyen')
            ->whereDate('han_nop_ho_so', '>=', $today)
            ->whereHas('company', fn ($q) => $q->where('trang_thai', 'da_duyet'));

        // 1. Lọc từ khóa (tận dụng FULLTEXT ft_job_search + fallback LIKE theo công ty & kỹ năng)
        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                if (mb_strlen($keyword) >= 3) {
                    $q->whereRaw('MATCH(tieu_de, mo_ta_cong_viec) AGAINST(? IN NATURAL LANGUAGE MODE)', [$keyword])
                      ->orWhere('tieu_de', 'like', "%{$keyword}%");
                } else {
                    $q->where('tieu_de', 'like', "%{$keyword}%")
                      ->orWhere('mo_ta_cong_viec', 'like', "%{$keyword}%");
                }

                $q->orWhereHas('company', fn ($c) => $c->where('ten_cong_ty', 'like', "%{$keyword}%"))
                  ->orWhereHas('skills', fn ($s) => $s->where('ten_ky_nang', 'like', "%{$keyword}%"));
            });
        }

        // 2. Ngành nghề
        if ($industryId) {
            $query->whereHas('industries', fn ($q) => $q->where('industries.id', $industryId));
        }

        // 3. Địa điểm (tận dụng index idx_joblocations_filter)
        if ($provinceId) {
            $query->whereHas('locations', function ($q) use ($provinceId, $districtId) {
                $q->where('province_id', $provinceId);
                if ($districtId) {
                    $q->where('district_id', $districtId);
                }
            });
        }

        // 4. Hình thức làm việc & Cấp bậc
        if ($workType && array_key_exists($workType, self::WORK_TYPES)) {
            $query->where('loai_hinh_lam_viec', $workType);
        }
        if ($level && array_key_exists($level, self::LEVELS)) {
            $query->where('cap_bac', $level);
        }

        // 5. Kinh nghiệm tối thiểu
        if ($expRange) {
            match ($expRange) {
                '0'   => $query->where(fn ($q) => $q->whereNull('kinh_nghiem_toi_thieu')->orWhere('kinh_nghiem_toi_thieu', 0)),
                '1'   => $query->where('kinh_nghiem_toi_thieu', '<=', 1),
                '1_3' => $query->whereBetween('kinh_nghiem_toi_thieu', [1, 3]),
                '3_5' => $query->whereBetween('kinh_nghiem_toi_thieu', [3, 5]),
                '5+'  => $query->where('kinh_nghiem_toi_thieu', '>=', 5),
                default => null,
            };
        }

        // 6. Mức lương tối thiểu (người dùng nhập theo triệu VNĐ)
        if ($salaryMin !== null && $salaryMin > 0) {
            $minVnd = $salaryMin * 1_000_000;
            $query->where('luong_thoa_thuan', 0)
                ->where(function ($q) use ($minVnd) {
                    $q->where('luong_toi_da', '>=', $minVnd)
                      ->orWhere('luong_toi_thieu', '>=', $minVnd);
                });
        }

        // 7. Sắp xếp
        match ($sort) {
            'newest' => $query->orderByRaw('COALESCE(ngay_dang, created_at) DESC'),
            'salary_desc' => $query
                ->orderBy('luong_thoa_thuan', 'asc')
                ->orderByRaw('COALESCE(luong_toi_da, luong_toi_thieu, 0) DESC'),
            'urgent' => $query
                ->orderByRaw('CASE WHEN urgent_until IS NOT NULL AND urgent_until >= NOW() THEN 1 ELSE 0 END DESC')
                ->orderBy('han_nop_ho_so', 'asc'),
            default => $query
                ->orderByRaw('CASE WHEN hot_until IS NOT NULL AND hot_until >= NOW() THEN 1 ELSE 0 END DESC')
                ->orderByDesc('pushed_at')
                ->orderByDesc('created_at'),
        };

        $jobs = $query->paginate(12)->withQueryString();

        // Dữ liệu bộ lọc
        $provinces  = Province::orderBy('ten_tinh')->get(['id', 'ten_tinh']);
        $districts  = $provinceId
            ? District::where('province_id', $provinceId)->orderBy('ten_quan_huyen')->get(['id', 'ten_quan_huyen'])
            : collect();
        $industries = Industry::orderBy('ten_nganh')->get(['id', 'ten_nganh']);

        // Đánh dấu tin đã lưu
        $savedJobIds = [];
        if (Auth::check() && Auth::user()->role === 'candidate' && Auth::user()->candidate) {
            $savedJobIds = DB::table('saved_jobs')
                ->where('candidate_id', Auth::user()->candidate->id)
                ->pluck('job_id')
                ->all();
        }

        return view('candidate.jobs.index', [
            'jobs'             => $jobs,
            'provinces'        => $provinces,
            'districts'        => $districts,
            'industries'       => $industries,
            'savedJobIds'      => $savedJobIds,
            'workTypes'        => self::WORK_TYPES,
            'levels'           => self::LEVELS,
            'experienceRanges' => self::EXPERIENCE_RANGES,
            'filters'          => compact(
                'keyword', 'industryId', 'provinceId', 'districtId',
                'workType', 'level', 'expRange', 'salaryMin', 'sort'
            ),
        ]);
    }

    /**
     * Chi tiết tin tuyển dụng
     */
    public function show(Request $request, string $slug)
    {
        $job = Job::query()
            ->with([
                'company.industry:id,ten_nganh',
                'company.province:id,ten_tinh',
                'locations.province:id,ten_tinh',
                'locations.district:id,ten_quan_huyen',
                'industries:id,ten_nganh',
                'skills:id,ten_ky_nang',
            ])
            ->where('slug', $slug)
            ->whereIn('trang_thai', ['dang_tuyen', 'het_han'])
            ->whereHas('company', fn ($q) => $q->where('trang_thai', 'da_duyet'))
            ->firstOrFail();

        // Tăng lượt xem chống spam F5 bằng session
        $viewedIds = $request->session()->get('viewed_job_ids', []);
        if (! in_array($job->id, $viewedIds, true)) {
            $job->increment('luot_xem');
            $viewedIds[] = $job->id;
            $request->session()->put('viewed_job_ids', array_slice($viewedIds, -50));
        }

        $isExpired = $job->trang_thai !== 'dang_tuyen'
            || \Carbon\Carbon::parse($job->han_nop_ho_so)->endOfDay()->isPast();

        // Trạng thái lưu tin & ứng tuyển của ứng viên hiện tại
        $isSaved = false;
        $application = null;

        if (Auth::check() && Auth::user()->role === 'candidate' && Auth::user()->candidate) {
            $candidateId = Auth::user()->candidate->id;

            $isSaved = DB::table('saved_jobs')
                ->where('candidate_id', $candidateId)
                ->where('job_id', $job->id)
                ->exists();

            $application = DB::table('applications')
                ->where('candidate_id', $candidateId)
                ->where('job_id', $job->id)
                ->select('id', 'trang_thai', 'ngay_ung_tuyen')
                ->first();
        }

        // Việc làm liên quan (cùng ngành hoặc cùng công ty)
        $industryIds = $job->industries->pluck('id')->all();
        $today = now()->toDateString();

        $relatedJobs = Job::query()
            ->with([
                'company:id,ten_cong_ty,slug,logo_url',
                'locations.province:id,ten_tinh',
            ])
            ->where('id', '!=', $job->id)
            ->where('trang_thai', 'dang_tuyen')
            ->whereDate('han_nop_ho_so', '>=', $today)
            ->whereHas('company', fn ($q) => $q->where('trang_thai', 'da_duyet'))
            ->where(function ($q) use ($job, $industryIds) {
                $q->where('company_id', $job->company_id);
                if (! empty($industryIds)) {
                    $q->orWhereHas('industries', fn ($iq) => $iq->whereIn('industries.id', $industryIds));
                }
            })
            ->orderByDesc('pushed_at')
            ->orderByDesc('created_at')
            ->take(4)
            ->get();

        $completion = null;
        $candidateCvs = collect();
        $existingApplication = null;

        /** @var \App\Models\User|null $user */
            $user = Auth::user();

        if ($user && $user->role === 'candidate') {
            $candidate = Candidate::where('user_id', $user->id)
                ->with('user')
                ->withCount(['industries', 'skills', 'cvs', 'experiences', 'educations'])
                ->first();

            if ($candidate) {
                $completion = $candidate->profileCompletion();
                $candidateCvs = $candidate->cvs()
                    ->orderByDesc('is_default')
                    ->orderByDesc('updated_at')
                    ->get(['id', 'ten_cv', 'loai', 'is_default', 'updated_at']);

                $existingApplication = Application::where('job_id', $job->id)
                    ->where('candidate_id', $candidate->id)
                    ->with('cv:id,ten_cv')
                    ->first();
            }
        }

        return view('candidate.jobs.show', [
            'job'          => $job,
            'isExpired'    => $isExpired,
            'isSaved'      => $isSaved,
            'application'  => $application,
            'relatedJobs'  => $relatedJobs,
            'completion'          => $completion,
            'candidateCvs'        => $candidateCvs,
            'existingApplication' => $existingApplication,
            'workTypes'    => self::WORK_TYPES,
            'levels'       => self::LEVELS,
            'companySizes' => self::COMPANY_SIZES,
        ]);
    }


    /**
     * Lưu / Bỏ lưu việc làm (hỗ trợ cả AJAX JSON lẫn form submit thường)
     */
    public function toggleSave(Request $request, Job $job)
    {
        $user = $request->user();

        if (! $user || $user->role !== 'candidate' || ! $user->candidate) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Chỉ tài khoản Người tìm việc mới có thể lưu việc làm.',
                ], 403);
            }

            return back()->with('warning', 'Chỉ tài khoản Người tìm việc mới có thể lưu việc làm.');
        }

        $candidateId = $user->candidate->id;

        $exists = DB::table('saved_jobs')
            ->where('candidate_id', $candidateId)
            ->where('job_id', $job->id)
            ->exists();

        if ($exists) {
            DB::table('saved_jobs')
                ->where('candidate_id', $candidateId)
                ->where('job_id', $job->id)
                ->delete();

            $saved   = false;
            $message = 'Đã bỏ lưu việc làm.';
        } else {
            DB::table('saved_jobs')->insert([
                'candidate_id' => $candidateId,
                'job_id'       => $job->id,
                'created_at'   => now(),
            ]);

            $saved   = true;
            $message = 'Đã lưu việc làm vào danh sách của bạn.';
        }

        if ($request->expectsJson()) {
            $totalSaved = DB::table('saved_jobs')
                ->where('candidate_id', $candidateId)
                ->count();

            return response()->json([
                'saved'       => $saved,
                'job_id'      => $job->id,
                'message'     => $message,
                'total_saved' => $totalSaved,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Trang danh sách việc làm đã lưu của ứng viên
     */
    public function savedJobs(Request $request)
    {
        $user = $request->user();

        if (! $user || $user->role !== 'candidate') {
            abort(403, 'Chỉ tài khoản Người tìm việc mới có quyền truy cập.');
        }

        $candidate = Candidate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ho_ten'              => explode('@', $user->email)[0],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]
        );

        $filter = (string) $request->query('filter', 'all'); // all | active | expired
        $sort   = (string) $request->query('sort', 'newest'); // newest | deadline

        $query = $candidate->savedJobs()
            ->with(['company', 'locations.province']);

        if ($filter === 'active') {
            $query->where('trang_thai', 'dang_tuyen')
                ->where(function ($q) {
                    $q->whereNull('han_nop_ho_so')
                        ->orWhereDate('han_nop_ho_so', '>=', today());
                });
        } elseif ($filter === 'expired') {
            $query->where(function ($q) {
                $q->where('trang_thai', '!=', 'dang_tuyen')
                    ->orWhereDate('han_nop_ho_so', '<', today());
            });
        }

        if ($sort === 'deadline') {
            $query->reorder()
                ->orderByRaw('CASE WHEN han_nop_ho_so IS NULL THEN 1 ELSE 0 END')
                ->orderBy('han_nop_ho_so', 'asc');
        }

        $savedJobs = $query->paginate(10)->withQueryString();

        // Đánh dấu những tin ứng viên đã nộp đơn để hiển thị badge
        $appliedJobIds = Application::where('candidate_id', $candidate->id)
            ->whereIn('job_id', $savedJobs->pluck('id'))
            ->pluck('job_id')
            ->all();

        $totalSaved = $candidate->savedJobs()->count();

        return view('candidate.saved-jobs.index', compact(
            'savedJobs',
            'appliedJobIds',
            'totalSaved',
            'filter',
            'sort'
        ));
    }
}