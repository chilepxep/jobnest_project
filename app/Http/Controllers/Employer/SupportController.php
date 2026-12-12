<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Employer;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SupportController extends Controller
{
    private const CATEGORIES = [
        'package'   => 'Gói dịch vụ & Thanh toán',
        'job'       => 'Đăng tin & Duyệt tin',
        'cv'        => 'Tìm kiếm & Mở khóa CV',
        'account'   => 'Tài khoản & Công ty',
        'technical' => 'Báo lỗi kỹ thuật',
        'other'     => 'Vấn đề khác',
    ];

    public function index()
    {
        $user = Auth::user();
        $employer = Employer::with('company:id,ten_cong_ty')
            ->where('user_id', $user->id)
            ->firstOrFail();

        // Lấy lịch sử yêu cầu hỗ trợ của công ty từ bảng reports
        $myTickets = Report::query()
            ->where('reportable_type', Company::class)
            ->where('reportable_id', $employer->company_id)
            ->latest('created_at')
            ->limit(10)
            ->get();

        $categories = self::CATEGORIES;

        return view('employer.support.index', compact('user', 'employer', 'myTickets', 'categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $employer = Employer::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'category' => ['required', 'in:' . implode(',', array_keys(self::CATEGORIES))],
            'priority' => ['required', 'in:normal,urgent'],
            'subject'  => ['required', 'string', 'max:180'],
            'message'  => ['required', 'string', 'min:15', 'max:2000'],
        ], [
            'subject.required' => 'Vui lòng nhập tiêu đề yêu cầu.',
            'message.required' => 'Vui lòng mô tả chi tiết vấn đề bạn gặp phải.',
            'message.min'      => 'Mô tả chi tiết cần ít nhất 15 ký tự để đội ngũ hỗ trợ xử lý nhanh hơn.',
        ]);

        $prefix = ($validated['priority'] === 'urgent' ? '[Gấp] ' : '')
            . '[' . self::CATEGORIES[$validated['category']] . '] ';

        Report::create([
            'user_id'         => $user->id,
            'reportable_type' => Company::class,
            'reportable_id'   => $employer->company_id,
            'ly_do'           => Str::limit($prefix . trim($validated['subject']), 255, ''),
            'mo_ta'           => trim($validated['message']),
            'trang_thai'      => 'cho_xu_ly',
        ]);

        return back()->with('success', 'Đã gửi yêu cầu hỗ trợ thành công! Đội ngũ CSKH sẽ phản hồi trong thời gian sớm nhất.');
    }
}