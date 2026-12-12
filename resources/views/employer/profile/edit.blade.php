@extends('layouts.contentNavbarLayout')

@section('title', 'Thông tin cá nhân')

@section('content')
@php
$showPasswordTab = $errors->passwordUpdate->any() || session('active_tab') === 'password';
$initials = mb_strtoupper(mb_substr($employer->ho_ten ?? 'HR', 0, 1));
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Cài đặt tài khoản</h4>
        <p class="text-muted small mb-0">Quản lý thông tin cá nhân, ảnh đại diện và bảo mật mật khẩu của bạn.</p>
    </div>

    {{-- Thanh chuyển Tab --}}
    <ul class="nav nav-pills flex-column flex-sm-row gap-2 mb-4" role="tablist">
        <li class="nav-item">
            <button type="button" class="nav-link {{ !$showPasswordTab ? 'active' : '' }}" data-bs-toggle="tab"
                data-bs-target="#tab-profile" role="tab">
                <i class="bx bx-user me-1"></i> Thông tin cá nhân
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link {{ $showPasswordTab ? 'active' : '' }}" data-bs-toggle="tab"
                data-bs-target="#tab-password" role="tab">
                <i class="bx bx-lock-alt me-1"></i> Đổi mật khẩu
            </button>
        </li>
    </ul>

    <div class="tab-content p-0 bg-transparent shadow-none">
        {{-- TAB 1: THÔNG TIN CÁ NHÂN & AVATAR --}}
        <div class="tab-pane fade {{ !$showPasswordTab ? 'show active' : '' }}" id="tab-profile" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('employer.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Khối ảnh đại diện --}}
                        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-4 pb-4 mb-4 border-bottom">
                            <div class="position-relative flex-shrink-0">
                                <img id="avatarPreviewImg" src="{{ $avatarUrl ?? '' }}" alt="{{ $employer->ho_ten }}"
                                    class="rounded-circle object-fit-cover border {{ $avatarUrl ? '' : 'd-none' }}"
                                    style="width: 96px; height: 96px;">

                                <div id="avatarFallback"
                                    class="rounded-circle bg-label-primary d-flex align-items-center justify-content-center fw-bold fs-2 {{ $avatarUrl ? 'd-none' : '' }}"
                                    style="width: 96px; height: 96px;">
                                    {{ $initials }}
                                </div>
                            </div>

                            <div>
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <label for="avatarInput" class="btn btn-primary btn-sm mb-0 cursor-pointer">
                                        <i class="bx bx-upload me-1"></i> Tải ảnh mới
                                        <input type="file" id="avatarInput" name="avatar" class="d-none"
                                            accept="image/jpeg,image/png,image/webp">
                                    </label>

                                    @if ($avatarUrl)
                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                        onclick="if(confirm('Gỡ ảnh đại diện hiện tại?')) document.getElementById('removeAvatarForm').submit();">
                                        <i class="bx bx-trash me-1"></i> Gỡ ảnh
                                    </button>
                                    @endif
                                </div>

                                <div class="small text-muted">
                                    Hỗ trợ JPG, PNG, WEBP. Dung lượng tối đa 2MB.
                                </div>
                                @error('avatar')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Form thông tin --}}
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Họ và tên <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="ho_ten" value="{{ old('ho_ten', $employer->ho_ten) }}"
                                    class="form-control @error('ho_ten') is-invalid @enderror" required>
                                @error('ho_ten')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Chức vụ</label>
                                <input type="text" name="chuc_vu" value="{{ old('chuc_vu', $employer->chuc_vu) }}"
                                    class="form-control @error('chuc_vu') is-invalid @enderror"
                                    placeholder="Ví dụ: Trưởng phòng nhân sự, Chuyên viên tuyển dụng...">
                                @error('chuc_vu')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Số điện thoại</label>
                                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                                    class="form-control @error('phone') is-invalid @enderror" placeholder="09xxxxxxxx">
                                @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    Email đăng nhập
                                    @if ($user->email_verified_at)
                                    <span class="badge bg-label-success ms-1">Đã xác thực</span>
                                    @endif
                                </label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly
                                    disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Công ty trực thuộc</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $employer->company?->ten_cong_ty ?? 'Chưa liên kết' }}" readonly disabled>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Vai trò trong công ty</label>
                                <input type="text" class="form-control bg-light"
                                    value="{{ $employer->la_quan_tri_cong_ty ? 'Quản trị công ty' : 'Nhân viên tuyển dụng' }}"
                                    readonly disabled>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bx bx-save me-1"></i> Lưu thay đổi
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">Hủy thay đổi</button>
                        </div>
                    </form>

                    {{-- Form ẩn xử lý gỡ avatar (không lồng form trong form) --}}
                    @if ($avatarUrl)
                    <form id="removeAvatarForm" method="POST" action="{{ route('employer.profile.avatar.destroy') }}"
                        class="d-none">
                        @csrf
                        @method('DELETE')
                    </form>
                    @endif
                </div>
            </div>
        </div>

        {{-- TAB 2: ĐỔI MẬT KHẨU --}}
        <div class="tab-pane fade {{ $showPasswordTab ? 'show active' : '' }}" id="tab-password" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('employer.profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mật khẩu hiện tại <span
                                        class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" name="current_password"
                                        class="form-control @if($errors->passwordUpdate->has('current_password')) is-invalid @endif"
                                        placeholder="Nhập mật khẩu đang dùng" required>
                                    <span class="input-group-text cursor-pointer toggle-password">
                                        <i class="bx bx-hide"></i>
                                    </span>
                                </div>
                                @if ($errors->passwordUpdate->has('current_password'))
                                <div class="text-danger small mt-1">
                                    {{ $errors->passwordUpdate->first('current_password') }}</div>
                                @endif
                            </div>

                            <div class="w-100 d-none d-md-block"></div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mật khẩu mới <span
                                        class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" name="new_password"
                                        class="form-control @if($errors->passwordUpdate->has('new_password')) is-invalid @endif"
                                        placeholder="Tối thiểu 8 ký tự, gồm chữ và số" required>
                                    <span class="input-group-text cursor-pointer toggle-password">
                                        <i class="bx bx-hide"></i>
                                    </span>
                                </div>
                                @if ($errors->passwordUpdate->has('new_password'))
                                <div class="text-danger small mt-1">{{ $errors->passwordUpdate->first('new_password') }}
                                </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nhập lại mật khẩu mới <span
                                        class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="password" name="new_password_confirmation" class="form-control"
                                        placeholder="Nhập lại đúng mật khẩu mới" required>
                                    <span class="input-group-text cursor-pointer toggle-password">
                                        <i class="bx bx-hide"></i>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-secondary small mt-4 mb-4">
                            <div class="fw-semibold mb-1">Yêu cầu mật khẩu mới:</div>
                            <ul class="mb-0 ps-3">
                                <li>Độ dài tối thiểu 8 ký tự.</li>
                                <li>Chứa ít nhất 1 chữ cái và 1 chữ số.</li>
                                <li>Không được trùng với mật khẩu hiện tại.</li>
                            </ul>
                        </div>

                        <button type="submit" class="btn btn-primary fw-semibold">
                            <i class="bx bx-key me-1"></i> Cập nhật mật khẩu
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // 1. Xem trước ảnh đại diện ngay khi chọn file
    const avatarInput = document.getElementById('avatarInput');
    const previewImg = document.getElementById('avatarPreviewImg');
    const fallbackEl = document.getElementById('avatarFallback');

    if (avatarInput) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files?. [0];
            if (!file) return;

            previewImg.src = URL.createObjectURL(file);
            previewImg.classList.remove('d-none');
            if (fallbackEl) fallbackEl.classList.add('d-none');
        });
    }

    // 2. Bật/tắt hiện mật khẩu
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('bx-hide', !isPassword);
            icon.classList.toggle('bx-show', isPassword);
        });
    });
});
</script>
@endsection