<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\Industry;
use App\Models\Job;
use App\Models\Province;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // Scope dùng chung cho tin hợp lệ đang tuyển
        $activeJobsQuery = Job::query()
            ->where('trang_thai', 'dang_tuyen')
            ->whereDate('han_nop_ho_so', '>=', $today)
            ->whereHas('company', fn ($q) => $q->where('trang_thai', 'da_duyet'));

        // 1. Chỉ số thống kê thật trên thanh Hero
        $stats = [
            'active_jobs' => (clone $activeJobsQuery)->count(),
            'companies'   => Company::where('trang_thai', 'da_duyet')->count(),
            'industries'  => Industry::count(),
            'candidates'  => Candidate::count(),
        ];

        // 2. Dữ liệu cho thanh tìm kiếm nhanh
        $provinces  = Province::orderBy('ten_tinh')->get(['id', 'ten_tinh']);
        $industries = Industry::orderBy('ten_nganh')->get(['id', 'ten_nganh', 'parent_id']);

        // 3. Tin tuyển dụng nổi bật (ưu tiên hot_until còn hạn -> pushed_at -> created_at)
        $featuredJobs = (clone $activeJobsQuery)
            ->with([
                'company:id,ten_cong_ty,slug,logo_url,trang_thai',
                'locations.province:id,ten_tinh',
            ])
            ->orderByRaw('CASE WHEN hot_until IS NOT NULL AND hot_until >= NOW() THEN 1 ELSE 0 END DESC')
            ->orderByDesc('pushed_at')
            ->orderByDesc('created_at')
            ->take(9)
            ->get();

        // 4. Công ty hàng đầu đang tuyển
        $featuredCompanies = Company::query()
            ->with('industry:id,ten_nganh')
            ->withCount([
                'jobs as active_jobs_count' => fn ($q) => $q
                    ->where('trang_thai', 'dang_tuyen')
                    ->whereDate('han_nop_ho_so', '>=', $today),
            ])
            ->where('trang_thai', 'da_duyet')
            ->orderByDesc('so_nguoi_theo_doi')
            ->orderByDesc('active_jobs_count')
            ->take(8)
            ->get();

        // 5. Danh sách job_id đã lưu nếu người dùng đang đăng nhập bằng tài khoản ứng viên
        $savedJobIds = [];
        if (Auth::check() && Auth::user()->role === 'candidate' && Auth::user()->candidate) {
            $savedJobIds = DB::table('saved_jobs')
                ->where('candidate_id', Auth::user()->candidate->id)
                ->pluck('job_id')
                ->all();
        }

        return view('candidate.home', compact(
            'stats',
            'provinces',
            'industries',
            'featuredJobs',
            'featuredCompanies',
            'savedJobIds'
        ));
    }
}