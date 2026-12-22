@extends('layouts.candidate')

@section('title', 'Đăng nhập Ứng viên')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5">
                    <div class="text-center mb-4">
                        <span
                            class="d-inline-flex align-items-center justify-content-center rounded-4 bg-brand-soft text-brand mb-3"
                            style="width: 54px; height: 54px;">
                            <i class="bx bx-user-check fs-2"></i>
                        </span>
                        <h3 class="fw-bold mb-1">Chào mừng trở lại</h3>
                        <p class="text-muted small mb-0">
                            Đăng nhập tài khoản Người tìm việc để tìm việc, tạo CV và theo dõi ứng tuyển.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('candidate.login.submit') }}" novalidate>
                        @csrf

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small">
                                Email <span class="text-danger">*</span>
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="form-control rounded-3 @error('email') is-invalid @enderror"
                                placeholder="email@example.com" required autofocus>
                            @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Mật khẩu --}}
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small">
                                Mật khẩu <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" id="password" name="password"
                                    class="form-control rounded-start-3 @error('password') is-invalid @enderror"
                                    placeholder="Nhập mật khẩu" required>
                                <button class="btn btn-outline-secondary rounded-end-3 toggle-pwd" type="button"
                                    data-target="password" tabindex="-1">
                                    <i class="bx bx-hide"></i>
                                </button>
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Ghi nhớ đăng nhập --}}
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1"
                                    {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-muted" for="remember">
                                    Ghi nhớ đăng nhập
                                </label>
                            </div>
                            <a href="{{ route('candidate.password.request') }}"
                                class="small text-brand fw-semibold text-decoration-none">
                                Quên mật khẩu?
                            </a>
                        </div>

                        <button type="submit" class="btn btn-brand w-100 py-2 rounded-3">
                            <i class="bx bx-log-in me-1"></i>Đăng nhập
                        </button>
                    </form>

                    <div class="text-center small text-muted mt-4">
                        Chưa có tài khoản ứng viên?
                        <a href="{{ route('candidate.register') }}" class="text-brand fw-semibold text-decoration-none">
                            Đăng ký ngay
                        </a>
                    </div>

                    <div class="text-center small text-muted mt-2">
                        Bạn là doanh nghiệp?
                        <a href="{{ route('login') }}" class="text-decoration-none">
                            Đăng nhập Nhà tuyển dụng
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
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
@endpush