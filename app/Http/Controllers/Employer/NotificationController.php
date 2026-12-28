<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Trang danh sách thông báo của Nhà tuyển dụng
     */
    public function index(Request $request)
    {
        $userId = Auth::id();
        $filter = (string) $request->query('filter', 'all'); // all | unread
        $type   = (string) $request->query('loai', '');

        $query = Notification::where('user_id', $userId)
            ->latest('created_at');

        if ($filter === 'unread') {
            $query->unread();
        }

        if ($type !== '' && array_key_exists($type, Notification::TYPES)) {
            $query->where('loai', $type);
        }

        $notifications = $query->paginate(15)->withQueryString();
        $unreadCount   = Notification::where('user_id', $userId)->unread()->count();

        return view('employer.notifications.index', compact(
            'notifications',
            'unreadCount',
            'filter',
            'type'
        ));
    }

    /**
     * Mở thông báo: tự động đánh dấu đã đọc rồi chuyển hướng tới lien_ket
     */
    public function open(Notification $notification)
    {
        abort_if($notification->user_id !== Auth::id(), 403);

        if (! $notification->da_doc) {
            $notification->update(['da_doc' => true]);
        }

        $link = trim((string) $notification->lien_ket);
        if ($link !== '' && (str_starts_with($link, '/') || str_starts_with($link, url('/')))) {
            return redirect()->to($link);
        }

        return redirect()->route('employer.notifications.index');
    }

    /**
     * Đánh dấu 1 thông báo là đã đọc
     */
    public function markAsRead(Request $request, Notification $notification)
    {
        abort_if($notification->user_id !== Auth::id(), 403);

        if (! $notification->da_doc) {
            $notification->update(['da_doc' => true]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok'           => true,
                'unread_count' => Notification::where('user_id', Auth::id())->unread()->count(),
            ]);
        }

        return back()->with('success', 'Đã đánh dấu đã đọc.');
    }

    /**
     * Đánh dấu tất cả thông báo là đã đọc
     */
    public function markAllAsRead(Request $request)
    {
        Notification::where('user_id', Auth::id())
            ->unread()
            ->update(['da_doc' => true]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'unread_count' => 0]);
        }

        return back()->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    /**
     * Xóa 1 thông báo
     */
    public function destroy(Notification $notification)
    {
        abort_if($notification->user_id !== Auth::id(), 403);

        $notification->delete();

        return back()->with('success', 'Đã xóa thông báo.');
    }
}