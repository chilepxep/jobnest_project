<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Employer;
use App\Models\Job;
use App\Services\CandidateContact\CandidateContactService;
use App\Services\CandidateContact\EmailTemplateRegistry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CandidateContactController extends Controller
{
    public function __construct(
        private readonly CandidateContactService $contactService,
        private readonly EmailTemplateRegistry $templateRegistry,
    ) {}

    public function index(Request $request)
    {
        Gate::authorize('viewAny', Application::class);
        $employer = $this->employer();

        // Ưu tiên tin Full CV lên đầu danh sách lọc
        $companyJobs = Job::where('company_id', $employer->company_id)
            ->orderByDesc('quyen_xem_cv_day_du')
            ->orderByDesc('created_at')
            ->get(['id', 'tieu_de', 'quyen_xem_cv_day_du']);

        $companyJobIds = $companyJobs->pluck('id')->all();
        $validStatuses = array_keys(Application::STATUSES);

        $query = Application::query()
            ->whereIn('job_id', $companyJobIds)
            ->with([
                'job:id,company_id,tieu_de,quyen_xem_cv_day_du',
                'candidate:id,user_id,ho_ten,so_nam_kinh_nghiem,province_id',
                'candidate.user:id,avatar_url',
                'candidate.province:id,ten_tinh',
            ])
            ->latest('ngay_ung_tuyen');

        if ($request->filled('job_id') && in_array((int) $request->job_id, $companyJobIds, true)) {
            $query->where('job_id', (int) $request->job_id);
        }

        if ($request->filled('trang_thai') && in_array($request->trang_thai, $validStatuses, true)) {
            $query->where('trang_thai', $request->trang_thai);
        }

        if ($request->filled('q')) {
            $kw = '%' . trim((string) $request->q) . '%';
            $query->whereHas('candidate', fn ($q) => $q->where('ho_ten', 'like', $kw));
        }

        $applications = $query->paginate(15)->withQueryString();

        // Xác định ứng viên đang được chọn để liên hệ (từ ?application_id=... hoặc người đầu tiên trong danh sách)
        $selectedApp = null;
        if ($request->filled('application_id')) {
            $selectedApp = Application::whereIn('job_id', $companyJobIds)
                ->find((int) $request->application_id);
        }
        if (!$selectedApp) {
            $selectedApp = $applications->first();
        }

        $canViewFull    = false;
        $emailTemplates = [];

        if ($selectedApp) {
            $selectedApp->loadMissing(['job.company', 'candidate.province', 'candidate.district']);
            $canViewFull = $selectedApp->canViewFullContact();

            if ($canViewFull) {
                $selectedApp->loadMissing('candidate.user:id,email,phone,avatar_url');
                $emailTemplates = $this->templateRegistry->forApplication($selectedApp, $employer);
            } else {
                $selectedApp->loadMissing('candidate.user:id,avatar_url');
            }
        }

        return view('employer.applications.contact', compact(
            'companyJobs',
            'applications',
            'selectedApp',
            'canViewFull',
            'emailTemplates'
        ));
    }

    public function sendEmail(Request $request, Application $application)
    {
        $application->loadMissing('job');
        Gate::authorize('manage', $application);

        $data = $request->validate([
            'template_key'  => 'required|in:' . implode(',', $this->templateRegistry->keys()),
            'subject'       => ['required', 'string', 'max:200', 'not_regex:/\[Nhập[^\]]*\]/iu'],
            'body'          => 'required|string|max:20000',
            'target_status' => 'nullable|in:' . implode(',', array_keys(Application::STATUSES)),
            'attachments'   => 'nullable|array|max:5',
            'attachments.*' => 'file|max:5120|mimes:pdf,doc,docx,xls,xlsx,zip,rar,png,jpg,jpeg',
        ], [
            'subject.not_regex'    => 'Bạn vẫn còn nội dung gợi ý "[Nhập ...]" chưa điền trong tiêu đề email.',
            'attachments.max'      => 'Chỉ được đính kèm tối đa 5 tệp mỗi lần gửi.',
            'attachments.*.max'    => 'Mỗi tệp đính kèm không được vượt quá 5MB.',
            'attachments.*.mimes'  => 'Định dạng tệp hỗ trợ: PDF, Word, Excel, ZIP, RAR, PNG, JPG.',
        ]);

        $employer = $this->employer();

        try {
            $this->contactService->send(
                application: $application,
                employer: $employer,
                templateKey: $data['template_key'],
                subject: $data['subject'],
                rawBodyHtml: $data['body'],
                targetStatus: $data['target_status'] ?? null,
                uploadedFiles: (array) $request->file('attachments', []),
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Không thể gửi email lúc này, vui lòng thử lại.');
        }

        return redirect()
            ->route('employer.applications.contact.index', array_merge(
                request()->only(['job_id', 'trang_thai', 'q', 'page']),
                ['application_id' => $application->id]
            ))
            ->with('success', 'Đã đưa email vào hàng đợi gửi tới ứng viên!');
    }

    private function employer(): Employer
    {
        $employer = Auth::user()?->employer;
        abort_if(!$employer, 403, 'Tài khoản chưa liên kết với công ty.');

        return $employer;
    }
}