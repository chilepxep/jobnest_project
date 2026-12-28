{{-- Tham số truyền vào: $targetType ('job'|'company'), $targetId, $targetTitle --}}
@php
$modalId = 'reportModal-' . $targetType . '-' . $targetId;
$reasons = \App\Models\Report::REASONS[$targetType] ?? \App\Models\Report::REASONS['job'];
@endphp

<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="bx bx-flag text-danger me-1"></i>
                    Báo cáo {{ $targetType === 'job' ? 'tin tuyển dụng' : 'công ty' }} vi phạm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>

            <form method="POST" action="{{ route('candidate.reports.store') }}">
                @csrf
                <input type="hidden" name="target_type" value="{{ $targetType }}">
                <input type="hidden" name="target_id" value="{{ $targetId }}">

                <div class="modal-body">
                    <div class="small text-muted bg-surface rounded-3 p-2 px-3 mb-3">
                        Đối tượng báo cáo: <strong class="text-dark">{{ $targetTitle }}</strong>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">
                            Lý do báo cáo <span class="text-danger">*</span>
                        </label>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($reasons as $idx => $reason)
                            <label class="form-check border rounded-3 px-3 py-2 mb-0 small" style="cursor: pointer;">
                                <input class="form-check-input me-2" type="radio" name="ly_do" value="{{ $reason }}"
                                    @checked(old('ly_do')===$reason || ($idx===0 && !old('ly_do'))) required>
                                <span>{{ $reason }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label small fw-semibold">Mô tả chi tiết (không bắt buộc)</label>
                        <textarea name="mo_ta" rows="3" maxlength="2000" class="form-control form-control-sm rounded-3"
                            placeholder="Cung cấp thêm thông tin, bằng chứng hoặc thời điểm phát hiện vi phạm...">{{ old('mo_ta') }}</textarea>
                    </div>
                </div>

                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3"
                        data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-sm btn-danger rounded-pill px-4 fw-semibold">
                        <i class="bx bx-send me-1"></i>Gửi báo cáo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>