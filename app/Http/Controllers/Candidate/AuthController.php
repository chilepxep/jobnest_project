<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Illuminate\Auth\Events\Registered;

class AuthController extends Controller
{
    public function showRegister() {
        return view('candidate.auth.register');
    }

    public function register(Request $request)
    {
        // Chuẩn hóa dữ liệu trước khi validate
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
            'phone' => trim((string) $request->input('phone')) ?: null,
            'ho_ten' => trim((string) $request->input('ho_ten')),
        ]);

        $validated = $request->validate([
            'ho_ten'   => ['required', 'string', 'max:150'],
            'email'    => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone'    => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,15}$/', 'unique:users,phone'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'ho_ten.required'    => 'Vui lòng nhập họ và tên.',
            'ho_ten.max'         => 'Họ và tên tối đa 150 ký tự.',
            'email.required'     => 'Vui lòng nhập địa chỉ email.',
            'email.email'        => 'Địa chỉ email không đúng định dạng.',
            'email.unique'       => 'Email này đã được đăng ký tài khoản.',
            'phone.regex'        => 'Số điện thoại không đúng định dạng.',
            'phone.unique'       => 'Số điện thoại này đã được sử dụng.',
            'password.required'  => 'Vui lòng nhập mật khẩu.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min'       => 'Mật khẩu phải có ít nhất 8 ký tự.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'email'         => $validated['email'],
                'phone'         => $validated['phone'],
                'password_hash' => $validated['password'],
                'role'          => 'candidate',
                'status'        => 'active',
                'last_login_at' => now(),
            ]);

            // Gán Spatie role nếu bảng roles đã có sẵn vai trò 'candidate'
            if (Role::where('name', 'candidate')->where('guard_name', 'web')->exists()) {
                $user->assignRole('candidate');
            }

            Candidate::create([
                'user_id'             => $user->id,
                'ho_ten'              => $validated['ho_ten'],
                'trang_thai_tim_viec' => 'dang_tim_viec',
            ]);

            return $user;
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
    ->route('verification.notice')
    ->with('success', 'Đăng ký thành công! Vui lòng kiểm tra hộp thư để xác thực email.');
    }

    public function changeEmail(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route('candidate.home');
        }

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email,' . $user->id],
        ], [
            'email.required' => 'Vui lòng nhập email mới.',
            'email.email'    => 'Email không đúng định dạng.',
            'email.unique'   => 'Email này đã được sử dụng bởi tài khoản khác.',
        ]);

        $user->forceFill([
            'email'             => $validated['email'],
            'email_verified_at' => null,
        ])->save();

        $user->sendEmailVerificationNotification();

        return back()->with('status', 'email-changed-and-sent');
    }

    public function showLogin()
    {
        return view('candidate.auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Vui lòng nhập địa chỉ email.',
            'email.email'       => 'Địa chỉ email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'email'    => $credentials['email'],
            'password' => $credentials['password'],
        ], $remember)) {
            return back()
                ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác.'])
                ->onlyInput('email');
        }
        /** @var User $user */
        $user = Auth::user();

        // Chặn đăng nhập nhầm cổng (ví dụ dùng tài khoản Employer/Admin đăng nhập cổng Ứng viên)
        if ($user->role !== 'candidate') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Tài khoản này không thuộc vai trò Người tìm việc.'])
                ->onlyInput('email');
        }

        // Chặn tài khoản đang bị khóa hoặc ngừng hoạt động
        if ($user->status !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['email' => 'Tài khoản của bạn hiện đang bị khóa hoặc chưa được kích hoạt.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        
        if (! $user->hasVerifiedEmail()) {
            return redirect()
                ->route('verification.notice')
                ->with('warning', 'Vui lòng xác thực địa chỉ email để hoàn tất đăng nhập.');
        }

        return redirect()
            ->intended(route('candidate.home'))
            ->with('success', 'Đăng nhập thành công!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('candidate.home')
            ->with('success', 'Bạn đã đăng xuất thành công.');
    }
}