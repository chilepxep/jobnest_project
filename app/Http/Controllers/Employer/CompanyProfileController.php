<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\District;
use App\Models\Industry;
use App\Models\Province;
use App\Services\Storage\FileStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CompanyProfileController extends Controller {
    public function __construct(
        private readonly FileStorageService $fileStorage,
    )
    {}

    public function edit()
    {
        $company = $this->company();
        Gate::authorize('update', $company);

        $industries = Industry::orderBy('ten_nganh')->get(['id', 'ten_nganh']);
        $provinces  = Province::orderBy('ten_tinh')->get(['id', 'ten_tinh']);
        $districts  = $company->province_id
            ? District::where('province_id', $company->province_id)->orderBy('ten_quan_huyen')->get(['id', 'ten_quan_huyen'])
            : collect();

        return view('employer.company.edit', compact('company', 'industries', 'provinces', 'districts'));
    }

    public function update(Request $request)
    {
        $company = $this->company();
        Gate::authorize('update', $company);

// Chuẩn hóa bỏ khoảng trắng/dấu chấm ở SĐT và khoảng trắng ở MST trước khi validate
        $normalizedHotline = $request->filled('hotline')
            ? preg_replace('/[\s.\-]+/', '', trim((string) $request->input('hotline')))
            : null;
        $normalizedTaxCode = $request->filled('ma_so_thue')
            ? trim((string) $request->input('ma_so_thue'))
            : null;

        $request->merge([
            'hotline'    => $normalizedHotline,
            'ma_so_thue' => $normalizedTaxCode,
        ]);

        $data = $request->validate([
            'ten_cong_ty'      => 'required|string|min:2|max:255',
            'ma_so_thue'       => [
                'nullable',
                'string',
                'regex:/^\d{10}(-\d{3})?$/',
                Rule::unique('companies', 'ma_so_thue')->ignore($company->id),
            ],
            'industry_id'      => 'nullable|integer|exists:industries,id',
            'quy_mo'           => ['nullable', Rule::in(array_keys(Company::SCALES))],
            'website'          => [
                'nullable',
                'url:http,https',
                'max:255',
                'regex:/^https?:\/\/([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}(\/.*)?$/i',
            ],
            'email_lien_he'    => [
                'nullable',
                'email:rfc',
                'max:255',
                'regex:/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/',
            ],
            'hotline' => [
                'nullable',
                'string',
                'regex:/^((0|\+84)[1-9]\d{8,9}|(1800|1900)\d{4,6})$/',
            ],
            'province_id'      => 'nullable|integer|exists:provinces,id',
            'district_id'      => 'nullable|integer|exists:districts,id',
            'dia_chi_chi_tiet' => 'nullable|string|max:255',
            'mo_ta'            => 'nullable|string|max:30000',
            'logo'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'remove_logo'      => 'nullable|boolean',
            'remove_cover'     => 'nullable|boolean',
        ], [
            'ten_cong_ty.required' => 'Vui lòng nhập tên công ty.',
            'ma_so_thue.regex'     => 'Mã số thuế phải gồm 10 chữ số (hoặc 13 ký tự dạng 0123456789-001).',
            'ma_so_thue.unique'    => 'Mã số thuế này đã được đăng ký bởi một doanh nghiệp khác.',
            'website.url'          => 'Website phải bắt đầu bằng http:// hoặc https://.',
            'website.regex'        => 'Tên miền website không hợp lệ (VD: https://congty.vn).',
            'email_lien_he.email'  => 'Địa chỉ email tuyển dụng không đúng định dạng.',
            'email_lien_he.regex'  => 'Email tuyển dụng phải có tên miền đầy đủ (VD: hr@congty.vn).',
            'hotline.regex'        => 'Số điện thoại/Hotline không hợp lệ (VD: 0912345678, 02812345678 hoặc 19001234).',
            'logo.max'             => 'Logo công ty không được vượt quá 2MB.',
            'cover_image.max'      => 'Ảnh bìa công ty không được vượt quá 4MB.',
        ]);
        
        // Kiểm tra quận/huyện thuộc đúng tỉnh/thành
        if (!empty($data['district_id'])) {
            $validDistrict = !empty($data['province_id'])
                && District::where('id', $data['district_id'])
                    ->where('province_id', $data['province_id'])
                    ->exists();

            if (!$validDistrict) {
                return back()->withInput()->withErrors([
                    'district_id' => 'Quận/huyện không thuộc tỉnh/thành đã chọn.',
                ]);
            }
        }

        try {
            DB::transaction(function () use ($request, $company, $data) {
                $logoPath  = $company->logo_url;
                $coverPath = $company->cover_image_url;

                // 1. Xử lý Logo qua FileStorageService
                if ($request->hasFile('logo')) {
                    $logoPath = $this->fileStorage->replace(
                        $request->file('logo'),
                        $company->logo_url,
                        'companies/logos',
                        'public'
                    );
                } elseif ($request->boolean('remove_logo') && $logoPath) {
                    $old = $logoPath;
                    $logoPath = null;
                    DB::afterCommit(fn () => $this->fileStorage->delete($old, 'public'));
                }

                // 2. Xử lý Ảnh bìa qua FileStorageService
                if ($request->hasFile('cover_image')) {
                    $coverPath = $this->fileStorage->replace(
                        $request->file('cover_image'),
                        $company->cover_image_url,
                        'companies/covers',
                        'public'
                    );
                } elseif ($request->boolean('remove_cover') && $coverPath) {
                    $old = $coverPath;
                    $coverPath = null;
                    DB::afterCommit(fn () => $this->fileStorage->delete($old, 'public'));
                }

                // Nếu công ty từng bị từ chối và HR cập nhật lại hồ sơ -> tự gửi duyệt lại
                $nextStatus = $company->trang_thai === 'tu_choi' ? 'cho_duyet' : $company->trang_thai;

                $company->update([
                    'ten_cong_ty'      => trim($data['ten_cong_ty']),
                    'ma_so_thue'       => $data['ma_so_thue'] ?? null,
                    'industry_id'      => $data['industry_id'] ?? null,
                    'quy_mo'           => $data['quy_mo'] ?? null,
                    'website'          => $data['website'] ?? null,
                    'email_lien_he'    => $data['email_lien_he'] ?? null,
                    'hotline'          => $data['hotline'] ?? null,
                    'province_id'      => $data['province_id'] ?? null,
                    'district_id'      => !empty($data['province_id']) ? ($data['district_id'] ?? null) : null,
                    'dia_chi_chi_tiet' => $data['dia_chi_chi_tiet'] ?? null,
                    'mo_ta'            => $this->sanitizeHtml($data['mo_ta'] ?? null),
                    'logo_url'         => $logoPath,
                    'cover_image_url'  => $coverPath,
                    'trang_thai'       => $nextStatus,
                    'ly_do_tu_choi'    => $nextStatus === 'cho_duyet' ? null : $company->ly_do_tu_choi,
                ]);
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->with('error', 'Không thể cập nhật hồ sơ công ty lúc này, vui lòng thử lại.');
        }

        return redirect()->route('employer.company.edit')
            ->with('success', 'Đã cập nhật hồ sơ công ty thành công!');
    }

    private function company(): Company
    {
        $company = Auth::user()?->employer?->company;
        abort_if(!$company, 403, 'Tài khoản của bạn chưa được liên kết với công ty nào.');

        return $company;
    }

    private function sanitizeHtml(?string $html): ?string
    {
        if ($html === null || $html === '') {
            return $html;
        }

        if (function_exists('clean')) {
            return clean($html);
        }

        $allowed = '<p><br><strong><b><em><i><u><s><span><ul><ol><li><a><h2><h3><h4><blockquote>';
        $clean   = strip_tags($html, $allowed);
        $clean   = preg_replace('/\s+on[a-z]+\s*=\s*(["\']).*?\1/iu', '', $clean) ?? $clean;
        $clean   = preg_replace('/href\s*=\s*(["\'])\s*javascript:.*?\1/iu', 'href="#"', $clean) ?? $clean;

        return $clean;
    }
}