<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Employer;
use App\Services\Storage\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class ProfileController extends Controller
{
    public function __construct(
        private readonly FileStorageService $fileStorage,
    ) {}

    private function authUser(): User
    {
        /** @var User $user */
        $user = Auth::user();

        return $user;
    }

    public function edit()
    {
        $user     = $this->authUser();
        $employer = Employer::with('company:id,ten_cong_ty')
            ->where('user_id', $user->id)
            ->firstOrFail();

        $avatarUrl = $this->fileStorage->url($user->avatar_url);

        return view('employer.profile.edit', compact('user', 'employer', 'avatarUrl'));
    }

    public function update(Request $request)
    {
        $user     = $this->authUser();
        $employer = Employer::where('user_id', $user->id)->firstOrFail();

        $validated = $request->validate([
            'ho_ten'  => ['required', 'string', 'max:150'],
            'chuc_vu' => ['nullable', 'string', 'max:100'],
            'phone'   => [
                'nullable',
                'string',
                'max:20',
                'regex:/^(0|\+84)[0-9]{8,11}$/',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'avatar'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'ho_ten.required' => 'Vui lòng nhập họ và tên.',
            'phone.regex'     => 'Số điện thoại không đúng định dạng Việt Nam.',
            'phone.unique'    => 'Số điện thoại này đã được sử dụng bởi tài khoản khác.',
            'avatar.image'    => 'Tệp tải lên phải là hình ảnh.',
            'avatar.mimes'    => 'Chỉ hỗ trợ ảnh định dạng JPG, JPEG, PNG hoặc WEBP.',
            'avatar.max'      => 'Dung lượng ảnh đại diện tối đa 2MB.',
        ]);

        $newAvatarPath = null;

        try {
            DB::transaction(function () use ($request, $user, $employer, $validated, &$newAvatarPath) {
                $userData = [
                    'phone' => $validated['phone'] ?: null,
                ];

                if ($request->hasFile('avatar')) {
                    $newAvatarPath = $this->fileStorage->replace(
                        newFile: $request->file('avatar'),
                        oldPath: $user->avatar_url,
                        directory: 'avatars',
                        disk: 'public',
                    );
                    $userData['avatar_url'] = $newAvatarPath;
                }
                $user->update($userData);

                $employer->update([
                    'ho_ten'  => $validated['ho_ten'],
                    'chuc_vu' => $validated['chuc_vu'] ?: null,
                ]);
            });
        } catch (\Throwable $e) {
            if ($newAvatarPath) {
                $this->fileStorage->delete($newAvatarPath, 'public');
            }
            throw $e;
        }

        return back()->with('success', 'Đã cập nhật thông tin cá nhân thành công!');
    }

    public function removeAvatar()
    {
        $user      = $this->authUser();
        $oldAvatar = $user->avatar_url;

        if ($oldAvatar) {
            $user->update(['avatar_url' => null]);
            $this->fileStorage->delete($oldAvatar, 'public');
        }

        return back()->with('success', 'Đã gỡ ảnh đại diện.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'current_password'],
            'new_password'     => [
                'required',
                'string',
                'confirmed',
                'different:current_password',
                Password::min(8)->letters()->numbers(),
            ],
        ], [
            'current_password.required'         => 'Vui lòng nhập mật khẩu hiện tại.',
            'current_password.current_password' => 'Mật khẩu hiện tại không chính xác.',
            'new_password.required'             => 'Vui lòng nhập mật khẩu mới.',
            'new_password.confirmed'            => 'Xác nhận mật khẩu mới không khớp.',
            'new_password.different'            => 'Mật khẩu mới không được trùng với mật khẩu hiện tại.',
            'new_password.min'                  => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
        ]);

        $this->authUser()->update([
            'password_hash' => $validated['new_password'],
        ]);

        return back()
            ->with('active_tab', 'password')
            ->with('success', 'Đổi mật khẩu thành công!');
    }
}