@extends('layouts.candidate')

@section('title', 'Xác thực địa chỉ Email')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 text-center">
                    <span
                        class="d-inline-flex align-items-center justify-content-center rounded-4 bg-brand-soft text-brand mx-auto mb-3"
                        style="width: 60px; height: 60px;">
                        <i class="bx bx-mail-send fs-1"></i>
                    </span>

                    <h3 class="fw-bold mb-2">Kiểm tra hộp thư của bạn</h3>
                    <p class="text-muted small mb-4">
                        Chúng tôi đã gửi đường dẫn xác thực đến địa chỉ
                        <strong class="text-dark">{{ auth()->user()->email }}</strong>.
                        Vui lòng bấm vào liên kết trong email để kích hoạt đầy đủ tính năng ứng tuyển và quản lý CV.
                    </p>

                    @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success border-0 rounded-3 small text-start">
                        <i class="bx bx-check-circle me-1"></i>
                        Đã gửi lại đường dẫn xác thực mới! Vui lòng kiểm tra cả hộp thư đến và mục Spam.
                    </div>
                    @elseif (session('status') === 'email-changed-and-sent')
                    <div class="alert alert-success border-0 rounded-3 small text-start">
                        <i class="bx bx-check-circle me-1"></i>
                        Đã cập nhật email thành <strong>{{ auth()->user()->email }}</strong> và gửi lại link xác thực
                        mới.
                    </div>
                    @endif

                    {{-- Gửi lại email xác thực --}}
                    <form method="POST" action="{{ route('verification.send') }}" class="d-grid mb-3">
                        @csrf
                        <button type="submit" class="btn btn-brand py-2 rounded-3">
                            <i class="bx bx-refresh me-1"></i>Gửi lại email xác thực
                        </button>
                    </form>

                    {{-- Đổi email nếu nhập sai --}}
                    <div class="text-start border-top pt-3 mt-2">
                        <a class="small fw-semibold text-brand text-decoration-none d-inline-flex align-items-center gap-1"
                            data-bs-toggle="collapse" href="#changeEmailBox" role="button"
                            aria-expanded="{{ $errors->has('email') ? 'true' : 'false' }}">
                            <i class="bx bx-edit-alt"></i>Nhập nhầm email? Đổi địa chỉ email
                        </a>

                        <div class="collapse mt-3 {{ $errors->has('email') ? 'show' : '' }}" id="changeEmailBox">
                            <form method="POST" action="{{ route('candidate.verification.change-email') }}">
                                @csrf
                                <div class="input-group">
                                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                                        class="form-control rounded-start-3 @error('email') is-invalid @enderror"
                                        placeholder="Nhập email mới" required>
                                    <button type="submit" class="btn btn-outline-primary rounded-end-3">
                                        Cập nhật & gửi lại
                                    </button>
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- Đăng xuất --}}
                    <div class="mt-4 pt-2 border-top">
                        <form method="POST"
                            action="{{ \Illuminate\Support\Facades\Route::has('candidate.logout') ? route('candidate.logout') : route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none">
                                <i class="bx bx-log-out me-1"></i>Đăng xuất tài khoản này
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection