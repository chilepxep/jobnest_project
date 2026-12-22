<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
    <div class="text-center mb-4">
        <span class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3"
            style="width: 54px; height: 54px; background: rgba(105, 108, 255, 0.1); color: #696cff;">
            <i class="bx bx-lock-open-alt fs-2"></i>
        </span>
        <h3 class="fw-bold mb-1">Quên mật khẩu?</h3>
        <p class="text-muted small mb-0">
            Nhập email tài khoản <strong>{{ $portal['role_label'] }}</strong>, chúng tôi sẽ gửi đường dẫn để tạo mật
            khẩu mới.
        </p>
    </div>

    @if (session('status'))
    <div class="alert alert-success border-0 rounded-3 small">
        <i class="bx bx-check-circle me-1"></i>{{ session('status') }}
    </div>
    @endif

    <form method="POST" action="{{ route($portal['email_route']) }}" novalidate>
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label fw-semibold small">
                Email đăng ký <span class="text-danger">*</span>
            </label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="form-control rounded-3 @error('email') is-invalid @enderror" placeholder="email@example.com"
                required autofocus>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn w-100 py-2 rounded-3 text-white fw-semibold"
            style="background-color: #696cff;">
            <i class="bx bx-mail-send me-1"></i>Gửi đường dẫn đặt lại mật khẩu
        </button>
    </form>

    <div class="text-center small text-muted mt-4">
        <a href="{{ route($portal['login_route']) }}" class="fw-semibold text-decoration-none" style="color: #696cff;">
            <i class="bx bx-arrow-back me-1"></i>Quay lại đăng nhập {{ $portal['role_label'] }}
        </a>
    </div>
</div>