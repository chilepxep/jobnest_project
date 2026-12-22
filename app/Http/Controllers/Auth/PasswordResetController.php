<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
   /**
     * Tự động xác định cấu hình theo cổng Employer hoặc Candidate dựa trên tên route.
     */
    private function resolvePortal(Request $request): array
    {
        if ($request->routeIs('employer.*')) {
            return [
                'role'         => 'employer',
                'role_label'   => 'Nhà tuyển dụng',
                'login_route'  => 'login',
                'email_route'  => 'employer.password.email',
                'update_route' => 'employer.password.update',
                'forgot_view'  => 'auth.employer-forgot-password',
                'reset_view'   => 'auth.employer-reset-password',
            ];
        }

        return [
            'role'         => 'candidate',
            'role_label'   => 'Người tìm việc',
            'login_route'  => 'candidate.login',
            'email_route'  => 'candidate.password.email',
            'update_route' => 'candidate.password.update',
            'forgot_view'  => 'candidate.auth.forgot-password',
            'reset_view'   => 'candidate.auth.reset-password',
        ];
    }

    public function showLinkRequestForm(Request $request)
    {
        $portal = $this->resolvePortal($request);

        return view($portal['forgot_view'], compact('portal'));
    }

    public function sendResetLinkEmail(Request $request)
    {
        $portal = $this->resolvePortal($request);

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email.',
            'email.email'    => 'Địa chỉ email không đúng định dạng.',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || $user->role !== $portal['role']) {
            return back()
                ->withErrors(['email' => "Không tìm thấy tài khoản {$portal['role_label']} với email này."])
                ->onlyInput('email');
        }

        if ($user->status !== 'active') {
            return back()
                ->withErrors(['email' => 'Tài khoản này đang bị khóa hoặc ngừng hoạt động.'])
                ->onlyInput('email');
        }

        $status = Password::sendResetLink(['email' => $validated['email']]);

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Đã gửi đường dẫn đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư (kể cả mục Spam).');
        }

        return back()
            ->withErrors(['email' => 'Không thể gửi email lúc này. Vui lòng thử lại sau ít phút.'])
            ->onlyInput('email');
    }

    public function showResetForm(Request $request, string $token)
    {
        $portal = $this->resolvePortal($request);

        return view($portal['reset_view'], [
            'portal' => $portal,
            'token'  => $token,
            'email'  => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request)
    {
        $portal = $this->resolvePortal($request);

        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'token'    => ['required', 'string'],
            'email'    => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ], [
            'email.required'     => 'Vui lòng nhập địa chỉ email.',
            'email.email'        => 'Địa chỉ email không đúng định dạng.',
            'password.required'  => 'Vui lòng nhập mật khẩu mới.',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min'       => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
        ]);

        $credentials = [
            'email'                 => $validated['email'],
            'password'              => $validated['password'],
            'password_confirmation' => $request->input('password_confirmation'),
            'token'                 => $validated['token'],
            'role'                  => $portal['role'],
        ];

        $status = Password::reset($credentials, function (User $user, string $password) {
            $user->forceFill([
                'password_hash'  => $password,
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        });

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route($portal['login_route'])
                ->with('success', 'Đặt lại mật khẩu thành công! Bạn có thể đăng nhập bằng mật khẩu mới.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Đường dẫn đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.']);
    }
}