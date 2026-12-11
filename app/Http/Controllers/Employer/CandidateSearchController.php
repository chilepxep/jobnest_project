<?php
namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\CvView;
use App\Models\Employer;
use App\Models\Industry;
use App\Models\Province;
use App\Models\Skill;
use App\Services\Packages\PackageQuotaService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CandidateSearchController extends Controller {
    public function __construct(
        private readonly PackageQuotaService $quotaService,
    ) {}

    public function index(Request $request)
    {
        $employer = $this->employer();
        $company  = $employer->company;

        $filters = [
            'q'           => trim((string) $request->query('q', '')),
            'province_id' => $request->query('province_id'),
            'industry_id' => $request->query('industry_id'),
            'skill_ids'   => array_filter((array) $request->query('skill_ids', [])),
            'education'   => $request->query('education'),
            'min_exp'     => $request->query('min_exp'),
        ];

        $query = Candidate::query()
            // Chỉ hiển thị ứng viên đang tìm việc hoặc sẵn sàng phỏng vấn (ẩn 'khong_tim_viec')
            ->where(function ($q) {
                $q->whereNull('trang_thai_tim_viec')
                  ->orWhere('trang_thai_tim_viec', '!=', 'khong_tim_viec');
            })
            ->with([
                'province:id,ten_tinh',
                'district:id,ten_quan_huyen',
                'skills:id,ten_ky_nang',
                'user:id,avatar_url', // Không nạp email & phone ở query danh sách
            ]);

        // 1. Lọc từ khóa theo đúng cột thực tế
        if ($filters['q'] !== '') {
            $kw = $filters['q'];
            $query->where(function ($q) use ($kw) {
                $q->where('ho_ten', 'like', "%{$kw}%")
                  ->orWhere('muc_tieu_nghe_nghiep', 'like', "%{$kw}%");
            });
        }

        // 2. Lọc khu vực
        if (filled($filters['province_id'])) {
            $query->where('province_id', (int) $filters['province_id']);
        }

        // 3. Lọc ngành nghề qua các tin tuyển dụng ứng viên đã từng ứng tuyển
        if (filled($filters['industry_id'])) {
            $industryId = (int) $filters['industry_id'];
            $query->whereHas('industries', fn ($q) => $q->where('industries.id', $industryId));
        }

        // 4. Lọc kỹ năng (khớp ít nhất 1 kỹ năng đã chọn)
        if (!empty($filters['skill_ids'])) {
            $skillIds = array_map('intval', $filters['skill_ids']);
            $query->whereHas('skills', fn ($q) => $q->whereIn('skills.id', $skillIds));
        }

        // 5. Lọc trình độ học vấn trực tiếp trên cột trinh_do_hoc_van
        if (filled($filters['education'])) {
            $query->where('trinh_do_hoc_van', $filters['education']);
        }

        // 6. Lọc số năm kinh nghiệm tối thiểu
        if (filled($filters['min_exp'])) {
            $query->where('so_nam_kinh_nghiem', '>=', (float) $filters['min_exp']);
        }

        $candidates = $query
            ->latest('updated_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        // Đồng bộ quyền xem: cả mở khóa lẻ (cv_views) lẫn nộp vào tin đã mở Full CV
        $candidateIds = $candidates->pluck('id')->all();
        $unlockedIds  = $this->quotaService->getUnlockedCandidateMap($company, $candidateIds);

        if (!empty($unlockedIds)) {
            $candidates->getCollection()
                ->filter(fn ($c) => isset($unlockedIds[$c->id]))
                ->load('user:id,email,phone,avatar_url');
        }

        $quotaSummary = $this->quotaService->getSummary($company);
        $provinces    = Province::orderBy('ten_tinh')->get(['id', 'ten_tinh']);
        $industries   = Industry::all();
        $skills       = Skill::all();

        return view('employer.candidates.index', compact(
            'candidates',
            'unlockedIds',
            'quotaSummary',
            'filters',
            'provinces',
            'industries',
            'skills'
        ));
    }

    public function show(Candidate $candidate)
    {
        $employer =$this->employer();
        $company  =$employer->company;

        $isUnlocked =$this->quotaService->canCompanyViewCandidate($company, (int)$candidate->id);

        $relations = [
            'province:id,ten_tinh',
            'district:id,ten_quan_huyen',
            'industries',
            'skills',
            'experiences',
            'educations',
            $isUnlocked ? 'user:id,email,phone,avatar_url' : 'user:id,avatar_url',
        ];

        if ($isUnlocked) {$relations[] = 'cvs';
        }

        $candidate->load($relations)->loadCount('cvs');

        $quotaSummary = $this->quotaService->getSummary($company);

        return view('employer.candidates.show', compact(
            'candidate',
            'isUnlocked',
            'quotaSummary'
        ));
    }

    public function unlock(Candidate $candidate)
    {
        $employer = $this->employer();
        $company  = $employer->company;

        if ($this->quotaService->canCompanyViewCandidate($company, (int) $candidate->id)) {
            return back()->with('success', 'Công ty đã có quyền xem thông tin liên hệ của ứng viên này rồi.');
        }

        try {
            $this->quotaService->unlockCandidateCv(
                company: $company,
                employer: $employer,
                candidateId: (int) $candidate->id,
                cvId: null, // Mở khóa toàn bộ liên hệ & CV của ứng viên
                jobId: null // Tìm kiếm chủ động, không gắn với tin tuyển dụng cụ thể
            );
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Đã mở khóa thông tin liên hệ của ứng viên thành công!');
    }



    private function employer(): Employer
    {
        $employer = Auth::user()?->employer;
        abort_if(!$employer, 403, 'Tài khoản của bạn chưa được liên kết với công ty nào.');

        return $employer;
    }


}