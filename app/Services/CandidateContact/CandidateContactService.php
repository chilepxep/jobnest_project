<?php

namespace App\Services\CandidateContact;

use App\Mail\CandidateContactMail;
use App\Models\Application;
use App\Models\Employer;
use App\Services\CandidateContact\DTO\ContactEmailDTO;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CandidateContactService
{
    /**
     * @param UploadedFile[] $uploadedFiles
     */
    public function send(
        Application $application,
        Employer $employer,
        string $templateKey,
        string $subject,
        string $rawBodyHtml,
        ?string $targetStatus = null,
        array $uploadedFiles = []
    ): void {
        $application->loadMissing(['job', 'candidate.user:id,email', 'job.company']);
        $employer->loadMissing(['user:id,email', 'company']);

        if (!$application->canViewFullContact()) {
            throw ValidationException::withMessages([
                'contact' => 'Tin tuyển dụng này đang bị khóa thông tin liên hệ. Vui lòng nâng cấp gói để gửi email cho ứng viên.',
            ]);
        }

        $candidateEmail = $application->candidate?->user?->email;
        if (!$candidateEmail) {
            throw ValidationException::withMessages([
                'contact' => 'Ứng viên chưa cập nhật địa chỉ email hợp lệ.',
            ]);
        }

        $cleanHtml = $this->sanitizeHtml($rawBodyHtml);
        if (trim(strip_tags($cleanHtml)) === '') {
            throw ValidationException::withMessages([
                'body' => 'Nội dung email không được để trống.',
            ]);
        }

        // Chặn nếu HR vẫn để sót cụm [Nhập ...] sau khi loại bỏ thẻ HTML
        if (preg_match('/\[Nhập[^\]]*\]/iu', strip_tags($cleanHtml)) === 1) {
            throw ValidationException::withMessages([
                'body' => 'Bạn vẫn còn nội dung gợi ý màu đỏ "[Nhập ...]" chưa điền trong nội dung email.',
            ]);
        }

        $storedAttachments = $this->storeAttachments($uploadedFiles);

        $replyToEmail = $employer->user?->email
            ?: ($employer->company?->email_lien_he ?: config('mail.from.address'));

        $dto = new ContactEmailDTO(
            templateKey: $templateKey,
            subject: trim($subject),
            bodyHtml: $cleanHtml,
            candidateName: $application->candidate?->ho_ten ?? 'Ứng viên',
            candidateEmail: $candidateEmail,
            jobTitle: $application->job?->tieu_de ?? '',
            companyName: $employer->company?->ten_cong_ty ?? config('app.name'),
            replyToEmail: $replyToEmail,
            replyToName: $employer->ho_ten ?: ($employer->company?->ten_cong_ty ?? 'Nhà tuyển dụng'),
            targetStatus: $targetStatus,
            attachments: $storedAttachments,
        );

        DB::transaction(function () use ($application, $employer, $dto, $targetStatus) {
            $oldStatus = $application->trang_thai;
            $newStatus = $oldStatus;

            if ($targetStatus && $targetStatus !== $oldStatus && array_key_exists($targetStatus, Application::STATUSES)) {
                $affected = Application::whereKey($application->id)
                    ->where('trang_thai', $oldStatus)
                    ->update(['trang_thai' => $targetStatus]);

                if ($affected === 1) {
                    $newStatus = $targetStatus;
                }
            }

            $attachSuffix = count($dto->attachments) > 0 ? ' (kèm ' . count($dto->attachments) . ' tệp)' : '';
            $historyNote  = Str::limit("Đã gửi email: {$dto->subject}{$attachSuffix}", 255, '');

            DB::table('application_status_history')->insert([
                'application_id' => $application->id,
                'trang_thai_cu'  => $oldStatus,
                'trang_thai_moi' => $newStatus,
                'employer_id'    => $employer->id,
                'ghi_chu'        => $historyNote,
                'created_at'     => now(),
            ]);

            if ($application->candidate?->user_id) {
                DB::table('notifications')->insert([
                    'user_id'    => $application->candidate->user_id,
                    'loai'       => 'ho_so_cap_nhat',
                    'tieu_de'    => 'Nhà tuyển dụng đã gửi email cho bạn',
                    'noi_dung'   => "{$dto->companyName} vừa gửi email \"{$dto->subject}\" cho vị trí \"{$dto->jobTitle}\". Vui lòng kiểm tra hộp thư.",
                    'lien_ket'   => null,
                    'da_doc'     => 0,
                    'created_at' => now(),
                ]);
            }

            DB::afterCommit(function () use ($dto) {
                Mail::to($dto->candidateEmail, $dto->candidateName)
                    ->queue(new CandidateContactMail($dto));
            });
        });
    }

    /** @param UploadedFile[] $files */
    private function storeAttachments(array $files): array
    {
        if ($files === []) {
            return [];
        }

        $batchDir = 'temp_mail_attachments/' . now()->format('Ymd') . '/' . Str::uuid();
        $result   = [];

        foreach ($files as $file) {
            if (!$file instanceof UploadedFile || !$file->isValid()) {
                continue;
            }
            $storedPath = $file->store($batchDir, 'local');
            if ($storedPath !== false) {
                $result[] = [
                    'disk' => 'local',
                    'path' => $storedPath,
                    'name' => $file->getClientOriginalName(),
                    'mime' => $file->getClientMimeType() ?: 'application/octet-stream',
                ];
            }
        }

        return $result;
    }

    /** Làm sạch HTML từ TinyMCE, giữ định dạng & màu sắc an toàn, loại bỏ XSS. */
    private function sanitizeHtml(string $html): string
    {
        if (function_exists('clean')) {
            return clean($html);
        }

        $allowedTags = '<p><br><strong><b><em><i><u><s><span><ul><ol><li><a><h1><h2><h3><h4><blockquote>';
        $stripped    = strip_tags($html, $allowedTags);

        // Loại bỏ thuộc tính sự kiện on* và giao thức javascript:
        $stripped = preg_replace('/\s+on[a-z]+\s*=\s*(["\']).*?\1/iu', '', $stripped) ?? $stripped;
        $stripped = preg_replace('/href\s*=\s*(["\'])\s*javascript:.*?\1/iu', 'href="#"', $stripped) ?? $stripped;

        return $stripped;
    }
}