@extends('layouts.contentNavbarLayout')

@section('title', 'Thông báo - Nhà tuyển dụng')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            Thông báo
            @if ($unreadCount > 0)
            <span class="badge bg-label-danger rounded-pill fs-6 ms-1">{{ $unreadCount }} chưa đọc</span>
            @endif
        </h4>
        <p class="text-muted mb-0">Theo dõi hồ sơ ứng tuyển mới, trạng thái duyệt tin và thông báo từ hệ thống.</p>
    </div>

    @if ($unreadCount > 0)
    <form method="POST" action="{{ route('employer.notifications.read-all') }}">
        @csrf
        <button type="submit" class="btn btn-outline-primary btn-sm">
            <i class="bx bx-check-double me-1"></i>Đánh dấu tất cả đã đọc
        </button>
    </form>
    @endif
</div>

<div class="card">
    {{-- Bộ lọc --}}
    <div class="card-header border-bottom py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('employer.notifications.index', array_filter(['filter' => 'all', 'loai' => $type])) }}"
                class="btn btn-sm {{ $filter === 'all' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Tất cả
            </a>
            <a href="{{ route('employer.notifications.index', array_filter(['filter' => 'unread', 'loai' => $type])) }}"
                class="btn btn-sm {{ $filter === 'unread' ? 'btn-primary' : 'btn-outline-secondary' }}">
                Chưa đọc ({{ $unreadCount }})
            </a>
        </div>

        <form method="GET" action="{{ route('employer.notifications.index') }}" class="d-flex align-items-center gap-2">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <select name="loai" class="form-select form-select-sm" style="min-width: 180px;"
                onchange="this.form.submit()">
                <option value="">Tất cả loại thông báo</option>
                @foreach (\App\Models\Notification::TYPES as $key => $meta)
                <option value="{{ $key }}" @selected($type===$key)>{{ $meta['label'] }}</option>
                @endforeach
            </select>
        </form>
    </div>

    {{-- Danh sách thông báo --}}
    <div class="list-group list-group-flush">
        @forelse ($notifications as $noti)
        @php $meta = $noti->type_meta; @endphp
        <div
            class="list-group-item p-3 p-md-4 d-flex justify-content-between align-items-start gap-3 {{ $noti->da_doc ? '' : 'bg-label-primary bg-opacity-10' }}">
            <a href="{{ route('employer.notifications.open', $noti->id) }}"
                class="d-flex align-items-start gap-3 flex-grow-1 text-decoration-none" style="min-width: 0;">
                <span
                    class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $meta['bg'] }}"
                    style="width: 44px; height: 44px;">
                    <i class="bx {{ $meta['icon'] }} fs-4"></i>
                </span>

                <div class="flex-grow-1" style="min-width: 0;">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                        <span class="badge {{ $meta['bg'] }}">{{ $meta['label'] }}</span>
                        <small class="text-muted">
                            {{ $noti->created_at?->format('d/m/Y H:i') }}
                            ({{ $noti->created_at?->diffForHumans() }})
                        </small>
                        @if (! $noti->da_doc)
                        <span class="badge bg-primary">Mới</span>
                        @endif
                    </div>

                    <h6 class="mb-1 text-heading {{ $noti->da_doc ? 'fw-medium' : 'fw-bold' }}">
                        {{ $noti->tieu_de }}
                    </h6>

                    @if ($noti->noi_dung)
                    <p class="mb-0 small text-body" style="white-space: pre-line;">{{ $noti->noi_dung }}</p>
                    @endif
                </div>
            </a>

            <div class="d-flex align-items-center gap-1 flex-shrink-0">
                @if (! $noti->da_doc)
                <form method="POST" action="{{ route('employer.notifications.read', $noti->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-icon btn-sm btn-outline-primary" title="Đánh dấu đã đọc">
                        <i class="bx bx-check"></i>
                    </button>
                </form>
                @endif

                <form method="POST" action="{{ route('employer.notifications.destroy', $noti->id) }}"
                    onsubmit="return confirm('Xóa thông báo này?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-icon btn-sm btn-outline-danger" title="Xóa thông báo">
                        <i class="bx bx-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="p-5 text-center">
            <i class="bx bx-bell-off fs-1 text-muted d-block mb-2 d-block mx-auto opacity-50"></i>
            <h6 class="fw-bold mb-1">Chưa có thông báo nào</h6>
            <p class="small text-muted mb-0">
                {{ $filter === 'unread' ? 'Bạn đã đọc hết tất cả thông báo.' : 'Thông báo về hồ sơ ứng viên mới và trạng thái duyệt tin sẽ xuất hiện tại đây.' }}
            </p>
        </div>
        @endforelse
    </div>

    @if ($notifications->hasPages())
    <div class="card-footer border-top">
        {{ $notifications->links() }}
    </div>
    @endif
</div>
@endsection