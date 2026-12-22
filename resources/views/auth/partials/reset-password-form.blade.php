<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
    <div class="text-center mb-4">
        <span class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3"
            style="width: 54px; height: 54px; background: rgba(105, 108, 255, 0.1); color: #696cff;">
            <i class="bx bx-key fs-2"></i>
        </span>
        <h3 class="fw-bold mb-1">Tạo mật khẩu mới</h3>
        <p class="text-muted small mb-0">
            Nhập mật khẩu mới cho tài khoản <strong>{{ $portal['role_label'] }}</strong> của bạn.
        </p>
    </div>

    <form method="POST" action="{{ route($portal['update_route']) }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                class="form-control rounded-3 @error('email') is-invalid @enderror" required readonly>
            @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">
                Mật khẩu mới <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="password" id="password" name="password"
                    class="form-control rounded-start-3 @error('password') is-invalid @enderror"
                    placeholder="Tối thiểu 8 ký tự" required autofocus>
                <button class="btn btn-outline-secondary rounded-end-3 toggle-pwd" type="button" data-target="password"
                    tabindex="-1">
                    <i class="bx bx-hide"></i>
                </button>
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">
                Nhập lại mật khẩu mới <span class="text-danger">*</span>
            </label>
            <div class="input-group">
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="form-control rounded-start-3" placeholder="Nhập lại mật khẩu mới" required>
                <button class="btn btn-outline-secondary rounded-end-3 toggle-pwd" type="button"
                    data-target="password_confirmation" tabindex="-1">
                    <i class="bx bx-hide"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn w-100 py-2 rounded-3 text-white fw-semibold"
            style="background-color: #696cff;">
            <i class="bx bx-check-shield me-1"></i>Cập nhật mật khẩu
        </button>
    </form>
</div>

<script>
document.querySelectorAll('.toggle-pwd').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = document.getElementById(this.dataset.target);
        const icon = this.querySelector('i');
        if (!input) return;
        const isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        icon.classList.toggle('bx-hide', !isHidden);
        icon.classList.toggle('bx-show', isHidden);
    });
});
</script>