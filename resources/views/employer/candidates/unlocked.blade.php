@extends('layouts.contentNavbarLayout')

@section('title', 'Ứng viên đã mở liên hệ')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Ứng viên đã mở liên hệ</h4>
            <p class="text-muted mb-0">
                Tổng cộng <strong class="text-primary">{{ number_format($totalUnlocked) }}</strong> hồ sơ đã mở khóa của
                công ty (xem lại không tốn thêm lượt).
            </p>
        </div>

        <form method="GET" action="{{ route('employer.candidates.unlocked') }}" class="d-flex gap-2">
            <div class="input-group">
                <span class="input-group-text"><i class="bx bx-search"></i></span>
                <input type="text" name="q" value="{{ $keyword }}" class="form-control"
                    placeholder="Tìm tên, SĐT, email, vị trí...">
            </div>
            <button type="submit" class="btn btn-primary text-nowrap">Tìm kiếm</button>
            @if ($keyword !== '')
            <a href="{{ route('employer.candidates.unlocked') }}" class="btn btn-outline-secondary">Xóa lọc</a>
            @endif
        </form>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ứng viên</th>
                        <th>Thông tin liên hệ</th>
                        <th>Ngày mở khóa</th>
                        <th class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($candidates as $candidate)
                    @php
                    $fullName = $candidate->ho_ten ?: ('Ứng viên #' . $candidate->id);
                    $phone = $candidate->user?->phone;
                    $email = $candidate->user?->email;
                    $avatarUrl = $candidate->user?->avatar_full_url;
                    $statusText = \App\Models\Candidate::JOB_SEARCH_STATUSES[$candidate->trang_thai_tim_viec] ?? null;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar avatar-sm">
                                    @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $fullName }}"
                                        class="rounded-circle object-fit-cover">
                                    @else
                                    <span class="avatar-initial rounded-circle bg-label-primary fw-bold">
                                        {{ mb_strtoupper(mb_substr($fullName, 0, 1)) }}
                                    </span>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('employer.candidates.show', $candidate->id) }}"
                                        class="fw-semibold text-heading text-decoration-none">
                                        {{ $fullName }}
                                    </a>
                                    <div class="small text-muted">
                                        @if (!is_null($candidate->so_nam_kinh_nghiem))
                                        {{ rtrim(rtrim(number_format($candidate->so_nam_kinh_nghiem, 1), '0'), '.') }}
                                        năm kinh nghiệm
                                        @endif
                                        @if ($statusText)
                                        {{ !is_null($candidate->so_nam_kinh_nghiem) ? ' · ' : '' }}{{ $statusText }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td>
                            <div class="d-flex flex-column gap-1 small">
                                @if ($phone)
                                <a href="tel:{{ $phone }}" class="text-body text-decoration-none">
                                    <i class="bx bx-phone text-primary me-1"></i>{{ $phone }}
                                </a>
                                @else
                                <span class="text-muted"><i class="bx bx-phone me-1"></i>Chưa cập nhật SĐT</span>
                                @endif

                                @if ($email)
                                <a href="mailto:{{ $email }}" class="text-body text-decoration-none">
                                    <i class="bx bx-envelope text-primary me-1"></i>{{ $email }}
                                </a>
                                @endif
                            </div>
                        </td>

                        <td>
                            <span class="badge bg-label-success">
                                <i class="bx bx-lock-open-alt me-1"></i>
                                {{ \Carbon\Carbon::parse($candidate->unlocked_at)->format('d/m/Y H:i') }}
                            </span>
                        </td>

                        <td class="text-end">
                            <a href="{{ route('employer.candidates.show', $candidate->id) }}"
                                class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-show me-1"></i>Xem hồ sơ & CV
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bx bx-folder-open fs-2 d-block mb-2"></i>
                            @if ($keyword !== '')
                            Không tìm thấy ứng viên nào khớp với từ khóa "<strong>{{ $keyword }}</strong>".
                            @else
                            Công ty chưa mở khóa liên hệ ứng viên nào.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($candidates->hasPages())
        <div class="card-footer d-flex justify-content-end">
            {{ $candidates->links() }}
        </div>
        @endif
    </div>
</div>
@endsection