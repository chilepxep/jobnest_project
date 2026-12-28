@extends('layouts.candidate')

@section('title', 'Thông báo của tôi')

@section('content')
<section class="py-4 bg-surface">
    <div class="container" style="max-width: 880px;">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h4 fw-bold mb-1">
                    Thông báo
                    @if ($unreadCount > 0)
                    <span class="badge bg-danger rounded-pill fs-6 ms-1">{{ $unreadCount }} chưa đọc</span>
                    @endif
                </h1>
                <p class="small text-muted mb-0">Cập nhật trạng thái hồ sơ ứng tuyển, việc làm mới phù hợp và thông báo
                    từ hệ thống.</p>
            </div>

            @if ($unreadCount > 0)
            <form method="POST" action="{{ route('candidate.notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="bx bx-check-double me-1"></i>Đánh dấu tất cả đã đọc
                </button>
            </form>
            @endif
        </div>

        {{-- Bộ lọc Tất cả / Chưa đọc --}}
        <div class="d-flex gap-2 mb-3">
            <a href="{{ route('candidate.notifications.index', ['filter' => 'all']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $filter === 'all' ? 'btn-brand' : 'btn-white border text-muted' }}">
                Tất cả
            </a>
            <a href="{{ route('candidate.notifications.index', ['filter' => 'unread']) }}"
                class="btn btn-sm rounded-pill px-3 {{ $filter === 'unread' ? 'btn-brand' : 'btn-white border text-muted' }}">
                Chưa đọc ({{ $unreadCount }})
            </a>
        </div>

        <div class="bg-white border rounded-4 overflow-hidden">
            @forelse ($notifications as $noti)
            @php $meta = $noti->type_meta; @endphp
            <div
                class="p-3 p-md-4 border-bottom d-flex justify-content-between align-items-start gap-3 {{ $noti->da_doc ? '' : 'bg-primary bg-opacity-10' }}">
                <a href="{{ route('candidate.notifications.open', $noti->id) }}"
                    class="d-flex align-items-start gap-3 flex-grow-1 text-decoration-none" style="min-width: 0;">
                    <span
                        class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $meta['bg'] }}"
                        style="width: 44px; height: 44px;">
                        <i class="bx {{ $meta['icon'] }} fs-4"></i>
                    </span>

                    <div class="flex-grow-1" style="min-width: 0;">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <span class="badge rounded-pill {{ $meta['bg'] }}" style="font-size: 0.72rem;">
                                {{ $meta['label'] }}
                            </span>
                            <span class="small text-muted">
                                {{ $noti->created_at?->format('d/m/Y H:i') }}
                                ({{ $noti->created_at?->diffForHumans() }})
                            </span>
                            @if (! $noti->da_doc)
                            <span class="badge bg-primary rounded-pill" style="font-size: 0.68rem;">Mới</span>
                            @endif
                        </div>

                        <div class="{{ $noti->da_doc ? 'fw-semibold text-dark' : 'fw-bold text-dark' }} mb-1">
                            {{ $noti->tieu_de }}
                        </div>

                        @if ($noti->noi_dung)
                        <div class="small text-secondary" style="white-space: pre-line;">{{ $noti->noi_dung }}</div>
                        @endif
                    </div>
                </a>

                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                    @if (! $noti->da_doc)
                    <form method="POST" action="{{ route('candidate.notifications.read', $noti->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-light border rounded-circle"
                            title="Đánh dấu đã đọc">
                            <i class="bx bx-check text-primary"></i>
                        </button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('candidate.notifications.destroy', $noti->id) }}"
                        onsubmit="return confirm('Xóa thông báo này?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-light border rounded-circle" title="Xóa thông báo">
                            <i class="bx bx-trash text-danger"></i>
                        </button>
                    </form>
                </div>
            </div>
            @empty
            <div class="p-5 text-center">
                <i class="bx bx-bell-off fs-1 text-muted d-block mb-2 opacity-50"></i>
                <h6 class="fw-bold mb-1">Chưa có thông báo nào</h6>
                <p class="small text-muted mb-0">
                    {{ $filter === 'unread' ? 'Bạn đã đọc hết tất cả thông báo.' : 'Các cập nhật về hồ sơ ứng tuyển và việc làm phù hợp sẽ hiển thị tại đây.' }}
                </p>
            </div>
            @endforelse
        </div>

        @if ($notifications->hasPages())
        <div class="mt-4">{{ $notifications->links() }}</div>
        @endif
    </div>
</section>
@endsection