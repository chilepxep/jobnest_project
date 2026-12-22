@extends('layouts.candidate')

@section('title', 'Đăng ký tài khoản Ứng viên')

@section('content')
@php
$loginUrl = \Illuminate\Support\Facades\Route::has('candidate.login')
? route('candidate.login')
: '#';
@endphp

<style>
.candidate-register {
    background: linear-gradient(135deg, #f5faf3 0%, #f8fafc 55%, #fffaf1 100%);
    min-height: 85vh;
    display: flex;
    align-items: center;
}

.register-card {
    border: 1px solid rgba(93, 187, 63, .10);
    border-radius: 24px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 15px 45px rgba(15, 40, 20, .08);
}

.register-heading-icon {
    width: 68px;
    height: 68px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    background: rgba(93, 187, 63, .12);
    color: #4ca832;
}

.register-heading-icon i {
    font-size: 34px;
}

.register-title {
    color: #172b19;
    letter-spacing: -.5px;
}

.register-subtitle {
    color: #788579;
    line-height: 1.6;
}

.register-form .form-label {
    color: #344638;
    font-size: 13px;
    margin-bottom: 8px;
}

.register-form .form-control {
    min-height: 47px;
    border: 1px solid #e3e9e2;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 14px;
    transition: all .2s ease;
}

.register-form .form-control::placeholder {
    color: #aab3aa;
}

.register-form .form-control:focus {
    border-color: #5dbb3f;
    box-shadow: 0 0 0 3px rgba(93, 187, 63, .12);
}

.register-form .input-group .form-control {
    border-radius: 10px 0 0 10px !important;
}

.register-form .input-group .toggle-pwd {
    min-width: 48px;
    border: 1px solid #e3e9e2;
    border-left: 0;
    border-radius: 0 10px 10px 0 !important;
    color: #829082;
    background: #fff;
}

.register-form .toggle-pwd:hover {
    color: #4ca832;
    background: #f5faf3;
}

.btn-register {
    min-height: 49px;
    border: none;
    border-radius: 11px;
    background: #5dbb3f;
    color: #fff;
    font-weight: 600;
    font-size: 15px;
    transition: all .25s ease;
    box-shadow: 0 5px 14px rgba(93, 187, 63, .22);
}

.btn-register:hover {
    background: #4ca832;
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(93, 187, 63, .28);
}

.register-divider {
    border-top: 1px solid #edf0ed;
}

.register-link {
    color: #4ca832;
    font-weight: 600;
    text-decoration: none;
}

.register-link:hover {
    color: #32851e;
    text-decoration: underline;
}

.register-footer-text {
    font-size: 13px;
    color: #788579;
}

@media (max-width: 575.98px) {
    .candidate-register {
        padding: 25px 0 !important;
    }

    .register-card {
        border-radius: 18px;
    }

    .register-card-body {
        padding: 25px 20px !important;
    }

    .register-title {
        font-size: 22px;
    }
}
</style>

<section class="candidate-register py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">

                <div class="register-card">
                    <div class="register-card-body p-4 p-md-5">

                        {{-- Tiêu đề --}}
                        <div class="text-center mb-4">
                            <div class="register-heading-icon mb-3">
                                <i class="bx bx-user-plus"></i>
                            </div>

                            <h3 class="register-title fw-bold mb-2">
                                Tạo tài khoản ứng viên
                            </h3>

                            <p class="register-subtitle small mb-0">
                                Khám phá cơ hội nghề nghiệp, tạo CV chuyên nghiệp
                                và ứng tuyển công việc phù hợp ngay hôm nay.
                            </p>
                        </div>

                        {{-- Form đăng ký --}}
                        <form method="POST" action="{{ route('candidate.register.submit') }}" class="register-form"
                            novalidate>
                            @csrf

                            {{-- Họ và tên --}}
                            <div class="mb-3">
                                <label for="ho_ten" class="form-label fw-semibold">
                                    Họ và tên <span class="text-danger">*</span>
                                </label>

                                <input type="text" id="ho_ten" name="ho_ten" value="{{ old('ho_ten') }}"
                                    class="form-control @error('ho_ten') is-invalid @enderror"
                                    placeholder="Ví dụ: Nguyễn Văn A" autocomplete="name" required autofocus>

                                @error('ho_ten')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Email và số điện thoại --}}
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold">
                                        Email <span class="text-danger">*</span>
                                    </label>

                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="email@example.com" autocomplete="email" required>

                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label fw-semibold">
                                        Số điện thoại
                                        <span class="text-muted fw-normal">(Tùy chọn)</span>
                                    </label>

                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="09xxxxxxxx" autocomplete="tel">

                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Mật khẩu --}}
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold">
                                        Mật khẩu <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <input type="password" id="password" name="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Tối thiểu 8 ký tự" autocomplete="new-password" required>

                                        <button class="btn toggle-pwd" type="button" data-target="password"
                                            aria-label="Hiện mật khẩu">
                                            <i class="bx bx-hide"></i>
                                        </button>
                                    </div>

                                    @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Xác nhận mật khẩu --}}
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold">
                                        Xác nhận mật khẩu <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <input type="password" id="password_confirmation" name="password_confirmation"
                                            class="form-control" placeholder="Nhập lại mật khẩu"
                                            autocomplete="new-password" required>

                                        <button class="btn toggle-pwd" type="button" data-target="password_confirmation"
                                            aria-label="Hiện mật khẩu">
                                            <i class="bx bx-hide"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Nút đăng ký --}}
                            <button type="submit" class="btn btn-register w-100">
                                <i class="bx bx-check-circle me-1"></i>
                                Tạo tài khoản ngay
                                <i class="bx bx-right-arrow-alt ms-1"></i>
                            </button>
                        </form>

                        {{-- Đăng nhập --}}
                        <div class="text-center register-footer-text mt-4">
                            Đã có tài khoản ứng viên?
                            <a href="{{ $loginUrl }}" class="register-link">
                                Đăng nhập ngay
                            </a>
                        </div>

                        <div class="register-divider my-3"></div>

                        {{-- Đăng ký nhà tuyển dụng --}}
                        <div class="text-center register-footer-text">
                            Bạn là doanh nghiệp?
                            <a href="{{ route('employer.register.step1') }}" class="register-link">
                                Đăng ký Nhà tuyển dụng
                            </a>
                        </div>

                    </div>
                </div>

                <p class="text-center text-muted small mt-3 mb-0">
                    <i class="bx bx-shield-quarter me-1"></i>
                    Thông tin của bạn được bảo mật an toàn.
                </p>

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

        if (!input || !icon) return;

        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';

        icon.classList.toggle('bx-hide', !isHidden);
        icon.classList.toggle('bx-show', isHidden);

        this.setAttribute(
            'aria-label',
            isHidden ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'
        );
    });
});
</script>
@endpush