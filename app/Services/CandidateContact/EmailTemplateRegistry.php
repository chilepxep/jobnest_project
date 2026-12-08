<?php

namespace App\Services\CandidateContact;

use App\Models\Application;
use App\Models\Employer;

class EmailTemplateRegistry
{
    private const TEMPLATE_KEYS = [
        'test_invite',
        'interview_round_1',
        'round_1_result_and_round_2',
        'job_offer',
        'rejection',
        'custom',
    ];

    /** @return string[] */
    public function keys(): array
    {
        return self::TEMPLATE_KEYS;
    }

    public function forApplication(Application $application, Employer $employer): array
    {
        $candidateName = e($application->candidate?->ho_ten ?? 'Ứng viên');
        $jobTitleRaw   = $application->job?->tieu_de ?? 'vị trí ứng tuyển';
        $jobTitle      = e($jobTitleRaw);
        $companyRaw    = $employer->company?->ten_cong_ty ?? config('app.name');
        $companyName   = e($companyRaw);
        $hrName        = e($employer->ho_ten ?? 'Bộ phận Tuyển dụng');

        $ph = fn (string $text): string => '<span style="color: #dc2626; font-weight: bold;">[' . e($text) . ']</span>';

        return [
            'test_invite' => [
                'label'          => '1. Thư mời làm bài kiểm tra (Test)',
                'suggest_status' => 'phu_hop',
                'subject'        => "[{$companyRaw}] Thư mời thực hiện bài kiểm tra năng lực - {$jobTitleRaw}",
                'body'           => "<p>Chào <strong>{$candidateName}</strong>,</p>"
                    . "<p>Cảm ơn bạn đã ứng tuyển vị trí <strong>{$jobTitle}</strong> tại <strong>{$companyName}</strong>. Trước buổi phỏng vấn trực tiếp, chúng tôi mời bạn thực hiện bài kiểm tra năng lực ngắn:</p>"
                    . "<ul>"
                    . "<li><strong>Link / Nội dung bài test:</strong> {$ph('Nhập đường dẫn hoặc xem file đính kèm')}</li>"
                    . "<li><strong>Thời hạn hoàn thành:</strong> {$ph('Nhập ngày & giờ hạn chót')}</li>"
                    . "</ul>"
                    . "<p>Sau khi hoàn thành, bạn vui lòng phản hồi lại email này để bộ phận tuyển dụng ghi nhận.</p>"
                    . "<p>Trân trọng,<br><strong>{$hrName}</strong> - {$companyName}</p>",
            ],
            'interview_round_1' => [
                'label'          => '2. Thư mời phỏng vấn (Vòng 1)',
                'suggest_status' => 'moi_phong_van',
                'subject'        => "[{$companyRaw}] Thư mời phỏng vấn Vòng 1 vị trí {$jobTitleRaw}",
                'body'           => "<p>Chào <strong>{$candidateName}</strong>,</p>"
                    . "<p>Chúc mừng hồ sơ của bạn đã vượt qua vòng sàng lọc cho vị trí <strong>{$jobTitle}</strong> tại <strong>{$companyName}</strong>. Chúng tôi trân trọng mời bạn tham gia buổi phỏng vấn Vòng 1:</p>"
                    . "<ul>"
                    . "<li><strong>Thời gian:</strong> {$ph('Nhập ngày & giờ phỏng vấn')}</li>"
                    . "<li><strong>Hình thức / Địa điểm:</strong> {$ph('Nhập link Google Meet hoặc địa chỉ văn phòng')}</li>"
                    . "<li><strong>Người liên hệ:</strong> {$hrName}</li>"
                    . "</ul>"
                    . "<p>Vui lòng phản hồi email này để xác nhận tham dự.</p>"
                    . "<p>Trân trọng,<br><strong>{$hrName}</strong> - {$companyName}</p>",
            ],
            'round_1_result_and_round_2' => [
                'label'          => '3. Thông báo kết quả Vòng 1 & Mời Vòng 2',
                'suggest_status' => null,
                'subject'        => "[{$companyRaw}] Kết quả phỏng vấn Vòng 1 & Lịch mời Vòng 2 - {$jobTitleRaw}",
                'body'           => "<p>Chào <strong>{$candidateName}</strong>,</p>"
                    . "<p>Chúc mừng bạn đã hoàn thành tốt buổi phỏng vấn Vòng 1 cho vị trí <strong>{$jobTitle}</strong> tại <strong>{$companyName}</strong>.</p>"
                    . "<p>Chúng tôi trân trọng mời bạn tham gia buổi phỏng vấn Vòng 2 (trao đổi chuyên sâu cùng Quản lý bộ phận):</p>"
                    . "<ul>"
                    . "<li><strong>Thời gian:</strong> {$ph('Nhập ngày & giờ Vòng 2')}</li>"
                    . "<li><strong>Hình thức / Địa điểm:</strong> {$ph('Nhập hình thức Online / Trực tiếp')}</li>"
                    . "</ul>"
                    . "<p>Rất mong nhận được phản hồi xác nhận từ bạn.</p>"
                    . "<p>Trân trọng,<br><strong>{$hrName}</strong> - {$companyName}</p>",
            ],
            'job_offer' => [
                'label'          => '4. Thư chúc mừng & Mời nhận việc (Offer)',
                'suggest_status' => 'da_tuyen',
                'subject'        => "[{$companyRaw}] Chúc mừng & Thư mời nhận việc vị trí {$jobTitleRaw}",
                'body'           => "<p>Chào <strong>{$candidateName}</strong>,</p>"
                    . "<p>Chúc mừng bạn đã xuất sắc vượt qua các vòng tuyển chọn cho vị trí <strong>{$jobTitle}</strong> tại <strong>{$companyName}</strong>.</p>"
                    . "<p>Chúng tôi trân trọng gửi lời mời nhận việc với thông tin dự kiến (chi tiết đính kèm):</p>"
                    . "<ul>"
                    . "<li><strong>Ngày nhận việc:</strong> {$ph('Nhập ngày bắt đầu đi làm')}</li>"
                    . "<li><strong>Mức lương & phúc lợi:</strong> {$ph('Nhập mức lương hoặc xem thư Offer đính kèm')}</li>"
                    . "</ul>"
                    . "<p>Vui lòng phản hồi xác nhận trước ngày {$ph('Nhập hạn phản hồi')}. Hẹn gặp bạn tại {$companyName}!</p>"
                    . "<p>Trân trọng,<br><strong>{$hrName}</strong> - {$companyName}</p>",
            ],
            'rejection' => [
                'label'          => '5. Thư cảm ơn (Thông báo chưa phù hợp)',
                'suggest_status' => 'tu_choi',
                'subject'        => "[{$companyRaw}] Kết quả ứng tuyển vị trí {$jobTitleRaw}",
                'body'           => "<p>Chào <strong>{$candidateName}</strong>,</p>"
                    . "<p>Cảm ơn bạn đã dành thời gian tham gia quy trình ứng tuyển vị trí <strong>{$jobTitle}</strong> tại <strong>{$companyName}</strong>. Rất tiếc ở thời điểm hiện tại hồ sơ của bạn chưa hoàn toàn phù hợp với tiêu chí của chúng tôi.</p>"
                    . "<p>Chúng tôi xin phép lưu thông tin của bạn cho các cơ hội phù hợp hơn trong tương lai. Chúc bạn nhiều sức khỏe và thành công!</p>"
                    . "<p>Trân trọng,<br><strong>{$hrName}</strong> - {$companyName}</p>",
            ],
            'custom' => [
                'label'          => '6. Soạn nội dung tùy chỉnh',
                'suggest_status' => null,
                'subject'        => "[{$companyRaw}] Thông báo từ bộ phận tuyển dụng - {$jobTitleRaw}",
                'body'           => "<p>Chào <strong>{$candidateName}</strong>,</p><p></p>",
            ],
        ];
    }
}