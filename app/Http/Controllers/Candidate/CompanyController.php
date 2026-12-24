<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Company;
use App\Models\CompanyReview;
use App\Models\Industry;
use App\Models\Province;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CompanyController extends Controller
{
    /**
     * Danh sách công ty (tìm kiếm, lọc ngành nghề / tỉnh thành)
     */
    public function index(Request $request)
    {
        $keyword    = trim((string) $request->query('q', ''));
        $industryId = $request->integer('industry_id') ?: null;
        $provinceId = $request->integer('province_id') ?: null;
        $sort       = (string) $request->query('sort', 'followers'); // followers | jobs | newest

        $query = Company::query()
            ->where('trang_thai', 'da_duyet')
            ->with(['industry:id,ten_nganh', 'province:id,ten_tinh'])
            ->withCount([
                'jobs as active_jobs_count' => fn ($q) => $q->where('trang_thai', 'dang_tuyen')
                    ->where(fn ($sub) => $sub->whereNull('han_nop_ho_so')->orWhereDate('han_nop_ho_so', '>=', today())),
                'approvedReviews',
            ])
            ->withAvg('approvedReviews', 'diem_danh_gia');

        if ($keyword !== '') {
            $query->where('ten_cong_ty', 'like', "%{$keyword}%");
        }
        if ($industryId) {
            $query->where('industry_id', $industryId);
        }
        if ($provinceId) {
            $query->where('province_id', $provinceId);
        }

        match ($sort) {
            'jobs'   => $query->orderByDesc('active_jobs_count')->orderByDesc('so_nguoi_theo_doi'),
            'newest' => $query->latest('created_at'),
            default  => $query->orderByDesc('so_nguoi_theo_doi')->orderByDesc('active_jobs_count'),
        };

        $companies = $query->paginate(12)->withQueryString();

        $followedIds = [];
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user && $user->role === 'candidate' && $user->candidate) {
            $followedIds = DB::table('followed_companies')
                ->where('candidate_id', $user->candidate->id)
                ->whereIn('company_id', $companies->pluck('id'))
                ->pluck('company_id')
                ->all();
        }

        $industries = Industry::orderBy('ten_nganh')->get(['id', 'ten_nganh']);
        $provinces  = Province::orderBy('ten_tinh')->get(['id', 'ten_tinh']);

        return view('candidate.companies.index', compact(
            'companies',
            'followedIds',
            'industries',
            'provinces',
            'keyword',
            'industryId',
            'provinceId',
            'sort'
        ));
    }

    /**
     * Trang chi tiết công ty (Giới thiệu + Việc làm đang tuyển + Đánh giá)
     */
    public function show(string $slug)
    {
        $company = Company::where('slug', $slug)
            ->where('trang_thai', 'da_duyet')
            ->with(['industry:id,ten_nganh', 'province:id,ten_tinh', 'district:id,ten_quan_huyen'])
            ->withCount('approvedReviews')
            ->withAvg('approvedReviews', 'diem_danh_gia')
            ->firstOrFail();

        // Việc làm đang tuyển của công ty
        $activeJobs = $company->jobs()
            ->where('trang_thai', 'dang_tuyen')
            ->where(fn ($q) => $q->whereNull('han_nop_ho_so')->orWhereDate('han_nop_ho_so', '>=', today()))
            ->with(['locations.province:id,ten_tinh'])
            ->latest('created_at')
            ->paginate(8, ['*'], 'jobs_page')
            ->withQueryString();

        // Đánh giá đã được Admin duyệt
        $reviews = $company->approvedReviews()
            ->with(['candidate:id,user_id,ho_ten', 'candidate.user:id,avatar_url'])
            ->latest('created_at')
            ->paginate(6, ['*'], 'reviews_page')
            ->withQueryString();

        $isFollowing  = false;
        $savedJobIds  = [];
        $myReview     = null;

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        if ($user && $user->role === 'candidate' && $user->candidate) {
            $candidateId = $user->candidate->id;

            $isFollowing = DB::table('followed_companies')
                ->where('candidate_id', $candidateId)
                ->where('company_id', $company->id)
                ->exists();

            $savedJobIds = DB::table('saved_jobs')
                ->where('candidate_id', $candidateId)
                ->whereIn('job_id', $activeJobs->pluck('id'))
                ->pluck('job_id')
                ->all();

            $myReview = CompanyReview::where('company_id', $company->id)
                ->where('candidate_id', $candidateId)
                ->first();
        }

        return view('candidate.companies.show', compact(
            'company',
            'activeJobs',
            'reviews',
            'isFollowing',
            'savedJobIds',
            'myReview'
        ));
    }

    /**
     * Theo dõi / Bỏ theo dõi công ty (hỗ trợ AJAX JSON + đồng bộ so_nguoi_theo_doi)
     */
    public function toggleFollow(Request $request, Company $company)
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if (! $user || $user->role !== 'candidate') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Chỉ tài khoản Người tìm việc mới có thể theo dõi công ty.'], 403);
            }
            return back()->with('warning', 'Chỉ tài khoản Người tìm việc mới có thể theo dõi công ty.');
        }

        $candidate = Candidate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ho_ten'              => explode('@', $user->email)[0],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]
        );

        $result = DB::transaction(function () use ($candidate, $company) {
            $exists = DB::table('followed_companies')
                ->where('candidate_id', $candidate->id)
                ->where('company_id', $company->id)
                ->exists();

            if ($exists) {
                DB::table('followed_companies')
                    ->where('candidate_id', $candidate->id)
                    ->where('company_id', $company->id)
                    ->delete();
                $following = false;
            } else {
                DB::table('followed_companies')->insert([
                    'candidate_id' => $candidate->id,
                    'company_id'   => $company->id,
                    'created_at'   => now(),
                ]);
                $following = true;
            }

            // Tính lại chính xác số người theo dõi để tránh lệch số liệu
            $followersCount = DB::table('followed_companies')
                ->where('company_id', $company->id)
                ->count();

            $company->update(['so_nguoi_theo_doi' => $followersCount]);

            return [
                'following'       => $following,
                'followers_count' => $followersCount,
            ];
        });

        $message = $result['following']
            ? "Đã theo dõi {$company->ten_cong_ty}."
            : "Đã bỏ theo dõi {$company->ten_cong_ty}.";

        if ($request->expectsJson()) {
            $totalFollowed = DB::table('followed_companies')
                ->where('candidate_id', $candidate->id)
                ->count();

            return response()->json([
                'following'       => $result['following'],
                'company_id'      => $company->id,
                'followers_count' => $result['followers_count'],
                'total_followed'  => $totalFollowed,
                'message'         => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Gửi đánh giá công ty (mỗi ứng viên chỉ được đánh giá 1 lần / công ty)
     */
    public function storeReview(Request $request, Company $company)
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if (! $user || $user->role !== 'candidate') {
            return back()->with('warning', 'Chỉ tài khoản Người tìm việc mới có thể đánh giá công ty.');
        }

        $candidate = Candidate::firstOrCreate(
            ['user_id' => $user->id],
            [
                'ho_ten'              => explode('@', $user->email)[0],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]
        );

        $alreadyReviewed = CompanyReview::where('company_id', $company->id)
            ->where('candidate_id', $candidate->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()->with('warning', 'Bạn đã gửi đánh giá cho công ty này trước đó rồi.');
        }

        $validated = $request->validate([
            'diem_danh_gia' => ['required', 'integer', 'min:1', 'max:5'],
            'tieu_de'       => ['nullable', 'string', 'max:255'],
            'noi_dung'      => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'diem_danh_gia.required' => 'Vui lòng chọn số sao đánh giá.',
            'noi_dung.required'      => 'Vui lòng nhập nội dung đánh giá.',
            'noi_dung.min'           => 'Nội dung đánh giá tối thiểu 10 ký tự.',
        ]);

        CompanyReview::create([
            'company_id'    => $company->id,
            'candidate_id'  => $candidate->id,
            'diem_danh_gia' => $validated['diem_danh_gia'],
            'tieu_de'       => trim((string) ($validated['tieu_de'] ?? '')) ?: null,
            'noi_dung'      => trim($validated['noi_dung']),
            'trang_thai'    => 'cho_duyet',
        ]);

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá! Đánh giá của bạn đang chờ quản trị viên phê duyệt.');
    }

    /**
     * Trang danh sách công ty ứng viên đang theo dõi
     */
    public function followedCompanies(Request $request)
    {
        /** @var \App\Models\User|null $user */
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

        $companies = $candidate->followedCompanies()
            ->where('trang_thai', 'da_duyet')
            ->with(['industry:id,ten_nganh', 'province:id,ten_tinh'])
            ->withCount([
                'jobs as active_jobs_count' => fn ($q) => $q->where('trang_thai', 'dang_tuyen')
                    ->where(fn ($sub) => $sub->whereNull('han_nop_ho_so')->orWhereDate('han_nop_ho_so', '>=', today())),
            ])
            ->paginate(12)
            ->withQueryString();

        $totalFollowed = $candidate->followedCompanies()->where('trang_thai', 'da_duyet')->count();

        return view('candidate.followed-companies.index', compact('companies', 'totalFollowed'));
    }

    /**
     * Thu hồi (xóa) đánh giá của chính ứng viên
     */
    public function destroyReview(Request $request, Company $company, CompanyReview $review)
    {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if (! $user || $user->role !== 'candidate' || ! $user->candidate) {
            return back()->with('warning', 'Chỉ tài khoản Người tìm việc mới có thể thực hiện thao tác này.');
        }

        // Kiểm tra chặt quyền sở hữu và đúng công ty
        if ($review->candidate_id !== $user->candidate->id || $review->company_id !== $company->id) {
            abort(403, 'Bạn không có quyền thu hồi đánh giá này.');
        }

        // if ($review->trang_thai === 'da_duyet') { return back()->with('warning', 'Đánh giá đã được duyệt không thể thu hồi.'); }

        $review->delete();

        return redirect()
            ->to(route('candidate.companies.show', $company->slug) . '#company-reviews')
            ->with('success', 'Đã thu hồi đánh giá của bạn.');
    }
}