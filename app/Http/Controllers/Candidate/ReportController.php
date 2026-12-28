<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Job;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Ánh xạ loại đối tượng gửi từ form sang Model class cho morphTo().
     * (Nếu AppServiceProvider có dùng Relation::morphMap(['job' => Job::class, ...]),
     * bạn chỉ cần đổi giá trị bên phải thành alias tương ứng.)
     */
    private const TYPE_MAP = [
        'job'     => Job::class,
        'company' => Company::class,
    ];

    /**
     * Trang "Báo cáo của tôi"
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $status = (string) $request->query('trang_thai', '');

        $query = Report::where('user_id', $user->id)
            ->with('reportable')
            ->latest('created_at');

        if ($status !== '' && array_key_exists($status, Report::STATUS_LABELS)) {
            $query->where('trang_thai', $status);
        }

        $reports = $query->paginate(10)->withQueryString();

        return view('candidate.reports.index', [
            'reports'       => $reports,
            'currentStatus' => $status,
            'statusLabels'  => Report::STATUS_LABELS,
            'statusBadges'  => Report::STATUS_BADGES,
        ]);
    }

    /**
     * Gửi báo cáo vi phạm cho Tin tuyển dụng hoặc Công ty
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'target_type' => ['required', 'in:job,company'],
            'target_id'   => ['required', 'integer', 'min:1'],
            'ly_do'       => ['required', 'string', 'max:255'],
            'mo_ta'       => ['nullable', 'string', 'max:2000'],
        ], [
            'ly_do.required' => 'Vui lòng chọn lý do báo cáo.',
            'mo_ta.max'      => 'Mô tả chi tiết không được vượt quá 2000 ký tự.',
        ]);

        $modelClass = self::TYPE_MAP[$validated['target_type']];

        // Kiểm tra đối tượng bị báo cáo có tồn tại không
        $target = $modelClass::find($validated['target_id']);
        if (! $target) {
            return back()->with('error', 'Đối tượng bạn muốn báo cáo không tồn tại.');
        }

        // Chặn spam: không cho gửi trùng nếu đã có báo cáo đang chờ xử lý cho cùng đối tượng
        $hasPending = Report::where('user_id', $user->id)
            ->where('reportable_type', $modelClass)
            ->where('reportable_id', $target->id)
            ->where('trang_thai', 'cho_xu_ly')
            ->exists();

        if ($hasPending) {
            return back()->with('warning', 'Bạn đã gửi báo cáo cho nội dung này và đang chờ quản trị viên xử lý.');
        }

        Report::create([
            'user_id'         => $user->id,
            'reportable_type' => $modelClass,
            'reportable_id'   => $target->id,
            'ly_do'           => trim($validated['ly_do']),
            'mo_ta'           => trim((string) ($validated['mo_ta'] ?? '')) ?: null,
            'trang_thai'      => 'cho_xu_ly',
        ]);

        return back()->with('success', 'Cảm ơn bạn đã báo cáo! Quản trị viên sẽ kiểm tra và phản hồi sớm nhất.');
    }

    /**
     * Thu hồi (xóa) báo cáo vi phạm khi Admin chưa xử lý
     */
    public function destroy(Report $report)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($report->user_id !== $user->id) {
            abort(403, 'Bạn không có quyền thu hồi báo cáo này.');
        }

        if ($report->trang_thai !== 'cho_xu_ly') {
            return back()->with('warning', 'Báo cáo đã được quản trị viên xử lý nên không thể thu hồi.');
        }

        $report->delete();

        return back()->with('success', 'Đã thu hồi báo cáo của bạn.');
    }
}