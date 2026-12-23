<?php

namespace App\Support;

use App\Models\Candidate;

class CvTemplateRegistry
{
    public const TEMPLATES = [
        'modern' => [
            'key'           => 'modern',
            'name'          => 'Hiện đại (Ấn tượng)',
            'tagline'       => '2 cột cân đối, sidebar màu đậm nổi bật cá tính',
            'tags'          => ['ATS', 'Hiện đại', 'Chuyên nghiệp'],
            'default_color' => '#4a3531',
            'swatches'      => ['#4a3531', '#696cff', '#0f766e', '#1e3a8a', '#b91c1c'],
        ],
        'classic' => [
            'key'           => 'classic',
            'name'          => 'Tiêu chuẩn (ATS)',
            'tagline'       => '1 cột truyền thống, tối ưu đọc máy lọc hồ sơ',
            'tags'          => ['ATS', 'Đơn giản', 'Tiêu chuẩn'],
            'default_color' => '#1e293b',
            'swatches'      => ['#1e293b', '#1d4ed8', '#0f766e', '#991b1b', '#696cff'],
        ],
        'minimal' => [
            'key'           => 'minimal',
            'name'          => 'Tinh gọn (Ít kinh nghiệm)',
            'tagline'       => 'Bố cục thoáng sáng, phù hợp Fresher & Thực tập',
            'tags'          => ['ATS', 'Đơn giản', 'Chuyên nghiệp'],
            'default_color' => '#0f766e',
            'swatches'      => ['#0f766e', '#696cff', '#2563eb', '#d97706', '#475569'],
        ],
        'creative' => [
            'key'           => 'creative',
            'name'          => 'Sáng tạo (Banner)',
            'tagline'       => 'Banner màu toàn chiều ngang phía trên, thân 2 cột',
            'tags'          => ['Hiện đại', 'Sáng tạo', 'Nổi bật'],
            'default_color' => '#696cff',
            'swatches'      => ['#696cff', '#0284c7', '#059669', '#ea580c', '#7c3aed'],
        ],
        'timeline' => [
            'key'           => 'timeline',
            'name'          => 'Quản lý (Timeline)',
            'tagline'       => 'Trục thời gian chấm tròn rõ ràng từng chặng sự nghiệp',
            'tags'          => ['Senior', 'Quản lý', 'Chuyên nghiệp'],
            'default_color' => '#7c3aed',
            'swatches'      => ['#7c3aed', '#1e3a8a', '#0f766e', '#dc2626', '#334155'],
        ],
        'organic' => [
            'key'           => 'organic',
            'name'          => 'Sáng tạo (Nghệ thuật)',
            'tagline'       => 'Góc bo cong chấm bi tinh tế, bố cục 2 cột thoáng sáng',
            'tags'          => ['ATS', 'Ấn tượng', 'Hiện đại'],
            'default_color' => '#a67449',
            'swatches'      => ['#a67449', '#d97b8f', '#5f7d6e', '#5b7c99', '#696cff'],
        ],
    ];

    public const COLORS = [
        '#696cff' => 'Tím JobNest',
        '#2563eb' => 'Xanh dương',
        '#0f766e' => 'Xanh cổ vịt',
        '#16a34a' => 'Xanh lá',
        '#d97706' => 'Cam hổ phách',
        '#dc2626' => 'Đỏ đậm',
        '#7c3aed' => 'Tím đậm',
        '#1f2937' => 'Xám than',
    ];

    public const FONTS = [
        'Inter'           => ['label' => 'Inter (Hiện đại)', 'css' => "'Inter', sans-serif"],
        'Be Vietnam Pro'  => ['label' => 'Be Vietnam Pro (Sắc nét)', 'css' => "'Be Vietnam Pro', sans-serif"],
        'Roboto'          => ['label' => 'Roboto (Phổ thông)', 'css' => "'Roboto', sans-serif"],
        'Open Sans'       => ['label' => 'Open Sans (Thân thiện)', 'css' => "'Open Sans', sans-serif"],
        'Merriweather'    => ['label' => 'Merriweather (Cổ điển)', 'css' => "'Merriweather', serif"],
    ];

    public const DEFAULT_SECTION_ORDER = [
        'summary',
        'experience',
        'education',
        'projects',
        'skills',
        'certificates',
        'activities',
    ];

    public const LABELS = [
        'vi' => [
            'contact'      => 'Thông tin liên hệ',
            'summary'      => 'Mục tiêu nghề nghiệp',
            'experience'   => 'Kinh nghiệm làm việc',
            'education'    => 'Học vấn',
            'projects'     => 'Dự án nổi bật',
            'skills'       => 'Kỹ năng chuyên môn',
            'certificates' => 'Chứng chỉ',
            'activities'   => 'Hoạt động & Giải thưởng',
            'present'      => 'Hiện tại',
            'role_prefix'  => 'Vai trò',
            'tech_prefix'  => 'Công nghệ',
            'skill_levels' => [
                'co_ban'     => 'Cơ bản',
                'trung_binh' => 'Trung bình',
                'thanh_thao' => 'Thành thạo',
                'chuyen_gia' => 'Chuyên gia',
            ],
        ],
        'en' => [
            'contact'      => 'Contact Information',
            'summary'      => 'Career Objective',
            'experience'   => 'Work Experience',
            'education'    => 'Education',
            'projects'     => 'Featured Projects',
            'skills'       => 'Skills',
            'certificates' => 'Certifications',
            'activities'   => 'Activities & Awards',
            'present'      => 'Present',
            'role_prefix'  => 'Role',
            'tech_prefix'  => 'Tech stack',
            'skill_levels' => [
                'co_ban'     => 'Basic',
                'trung_binh' => 'Intermediate',
                'thanh_thao' => 'Proficient',
                'chuyen_gia' => 'Expert',
            ],
        ],
    ];

    public static function defaultSettings(string $template = 'modern', string $lang = 'vi'): array
    {
        $template = array_key_exists($template, self::TEMPLATES) ? $template : 'modern';
        $lang = array_key_exists($lang, self::LABELS) ? $lang : 'vi';

        return [
            'template'      => $template,
            'lang'          => $lang,
            'color'         => self::TEMPLATES[$template]['default_color'],
            'font'          => 'Be Vietnam Pro',
            'font_size'     => 13,
            'line_height'   => 1.55,
            'show_avatar'   => true,
            'show_icons'    => true,
            'section_order' => self::DEFAULT_SECTION_ORDER,
            'sections'      => [
                'summary'      => true,
                'experience'   => true,
                'education'    => true,
                'projects'     => true,
                'skills'       => true,
                'certificates' => false,
                'activities'   => false,
            ],
        ];
    }

    /**
     * Khởi tạo dữ liệu CV mặc định, tự động đổ thông tin từ Hồ sơ cá nhân của ứng viên.
     */
    public static function buildFromCandidate(Candidate $candidate, string $template = 'modern', string $lang = 'vi'): array
    {
        $candidate->loadMissing(['user', 'province', 'district', 'experiences', 'educations', 'skills']);

        $addressParts = array_filter([
            $candidate->dia_chi_chi_tiet,
            $candidate->district?->ten_quan_huyen,
            $candidate->province?->ten_tinh,
        ]);

        $presentLabel = self::LABELS[$lang]['present'] ?? 'Hiện tại';

        $experiences = $candidate->experiences->map(function ($exp) use ($presentLabel) {
            $from = $exp->tu_thang?->format('m/Y') ?? '';
            $to = $exp->dang_lam_viec ? $presentLabel : ($exp->den_thang?->format('m/Y') ?? '');

            return [
                'position' => (string) $exp->vi_tri_cong_viec,
                'company'  => (string) $exp->ten_cong_ty,
                'period'   => trim($from . ($from || $to ? ' - ' : '') . $to),
                'desc'     => (string) ($exp->mo_ta_cong_viec ?? ''),
            ];
        })->values()->all();

        $educations = $candidate->educations->map(function ($edu) use ($presentLabel) {
            $from = (string) ($edu->tu_nam ?? '');
            $to = $edu->dang_hoc ? $presentLabel : (string) ($edu->den_nam ?? '');

            return [
                'school' => (string) $edu->ten_truong,
                'major'  => (string) ($edu->chuyen_nganh ?? ''),
                'degree' => (string) ($edu->bang_cap ?? ''),
                'period' => trim($from . ($from || $to ? ' - ' : '') . $to),
                'desc'   => (string) ($edu->mo_ta ?? ''),
            ];
        })->values()->all();

        $skills = $candidate->skills->map(function ($skill) {
            return [
                'name'  => (string) $skill->ten_ky_nang,
                'level' => (string) ($skill->pivot->muc_do ?? 'trung_binh'),
            ];
        })->values()->all();

        return [
            'settings' => self::defaultSettings($template, $lang),
            'personal' => [
                'full_name' => (string) $candidate->ho_ten,
                'job_title' => $lang === 'en' ? 'Software Developer' : 'Vị trí ứng tuyển',
                'email'     => (string) ($candidate->user?->email ?? ''),
                'phone'     => (string) ($candidate->user?->phone ?? ''),
                'dob'       => $candidate->ngay_sinh?->format('d/m/Y') ?? '',
                'address'   => implode(', ', $addressParts),
                'website'   => '',
                'avatar'    => $candidate->user?->avatar_url ? $candidate->user->avatar_full_url : '',
            ],
            'summary'      => (string) ($candidate->muc_tieu_nghe_nghiep ?? ''),
            'experiences'  => $experiences,
            'educations'   => $educations,
            'projects'     => [],
            'skills'       => $skills,
            'certificates' => [],
            'activities'   => [],
        ];
    }

    /**
     * Chuẩn hóa dữ liệu JSON lưu trong DB để luôn đủ khóa, tránh lỗi khi render.
     */
    public static function normalizePayload(?array $raw): array
    {
        $raw = is_array($raw) ? $raw : [];
        $rawSettings = is_array($raw['settings'] ?? null) ? $raw['settings'] : [];

        $template = (string) ($rawSettings['template'] ?? 'modern');
        $lang = (string) ($rawSettings['lang'] ?? 'vi');
        $defaults = self::defaultSettings($template, $lang);

        $settings = array_merge($defaults, $rawSettings);
        $settings['template'] = array_key_exists($settings['template'], self::TEMPLATES) ? $settings['template'] : 'modern';
        $settings['lang'] = array_key_exists($settings['lang'], self::LABELS) ? $settings['lang'] : 'vi';
        $settings['font'] = array_key_exists($settings['font'], self::FONTS) ? $settings['font'] : 'Be Vietnam Pro';
        $settings['font_size'] = max(11, min(16, (int) ($settings['font_size'] ?? 13)));
        $settings['line_height'] = max(1.2, min(2.0, (float) ($settings['line_height'] ?? 1.55)));
        $settings['show_avatar'] = (bool) ($settings['show_avatar'] ?? true);
        $settings['show_icons'] = (bool) ($settings['show_icons'] ?? true);

        // Bảo toàn đủ danh sách mục trong section_order
        $order = is_array($settings['section_order'] ?? null) ? $settings['section_order'] : [];
        $order = array_values(array_intersect($order, self::DEFAULT_SECTION_ORDER));
        foreach (self::DEFAULT_SECTION_ORDER as $sec) {
            if (! in_array($sec, $order, true)) {
                $order[] = $sec;
            }
        }
        $settings['section_order'] = $order;

        $sections = array_merge($defaults['sections'], is_array($settings['sections'] ?? null) ? $settings['sections'] : []);
        foreach ($sections as $k => $v) {
            $sections[$k] = (bool) $v;
        }
        $settings['sections'] = $sections;

        $personalDefaults = [
            'full_name' => '',
            'job_title' => '',
            'email'     => '',
            'phone'     => '',
            'dob'       => '',
            'address'   => '',
            'website'   => '',
            'avatar'    => '',
        ];

        return [
            'settings'     => $settings,
            'personal'     => array_merge($personalDefaults, is_array($raw['personal'] ?? null) ? $raw['personal'] : []),
            'summary'      => (string) ($raw['summary'] ?? ''),
            'experiences'  => array_values(is_array($raw['experiences'] ?? null) ? $raw['experiences'] : []),
            'educations'   => array_values(is_array($raw['educations'] ?? null) ? $raw['educations'] : []),
            'projects'     => array_values(is_array($raw['projects'] ?? null) ? $raw['projects'] : []),
            'skills'       => array_values(is_array($raw['skills'] ?? null) ? $raw['skills'] : []),
            'certificates' => array_values(is_array($raw['certificates'] ?? null) ? $raw['certificates'] : []),
            'activities'   => array_values(is_array($raw['activities'] ?? null) ? $raw['activities'] : []),
        ];
    }

    /**
     * Dữ liệu mẫu thực tế (song ngữ VI/EN) phục vụ hiển thị trực quan tại Thư viện mẫu.
     */
    public static function sampleData(string $lang = 'vi'): array
    {
        if ($lang === 'en') {
            return [
                'personal' => [
                    'full_name' => 'Nguyen Minh Anh',
                    'job_title' => 'Full-Stack Web Developer',
                    'email'     => 'minhanh.dev@jobnest.vn',
                    'phone'     => '0912 345 678',
                    'dob'       => '15/08/1999',
                    'address'   => 'District 1, Ho Chi Minh City',
                    'website'   => 'github.com/minhanh-dev',
                    'avatar'    => '',
                ],
                'summary' => 'Full-stack developer with 3+ years of experience building scalable web applications using Laravel, Vue.js, and MySQL. Passionate about clean architecture, performance optimization, and delivering seamless user experiences.',
                'experiences' => [
                    [
                        'position' => 'Senior PHP / Laravel Developer',
                        'company'  => 'TechViet Solutions JSC',
                        'period'   => '03/2024 - Present',
                        'desc'     => "- Architected and maintained an e-commerce platform serving 50,000+ monthly active users.\n- Reduced API response latency by 42% through Redis caching and query indexing.\n- Mentored 3 junior developers and led weekly code reviews.",
                    ],
                    [
                        'position' => 'Backend Web Developer',
                        'company'  => 'CloudSoft Studio',
                        'period'   => '06/2022 - 02/2024',
                        'desc'     => "- Built RESTful APIs and role-based access control for SaaS HR management products.\n- Integrated VNPay and MoMo payment gateways with automated reconciliation.",
                    ],
                ],
                'educations' => [
                    [
                        'school' => 'University of Information Technology (UIT)',
                        'major'  => 'Software Engineering',
                        'degree' => 'Bachelor - GPA 3.55/4.0',
                        'period' => '2018 - 2022',
                        'desc'   => 'Academic Excellence Scholarship (2020, 2021).',
                    ],
                ],
                'projects' => [
                    [
                        'name'   => 'JobNest Recruitment Portal',
                        'role'   => 'Lead Developer',
                        'period' => '2025 - 2026',
                        'tech'   => 'Laravel 12, MySQL, Bootstrap 5, Redis',
                        'desc'   => 'Developed a full recruitment system with dual CV management, real-time notifications, and candidate search.',
                    ],
                ],
                'skills' => [
                    ['name' => 'PHP / Laravel', 'level' => 'chuyen_gia'],
                    ['name' => 'MySQL / Redis', 'level' => 'thanh_thao'],
                    ['name' => 'JavaScript / Vue', 'level' => 'thanh_thao'],
                    ['name' => 'Docker / Git', 'level' => 'trung_binh'],
                ],
                'certificates' => [
                    ['name' => 'TOEIC 820 (Listening & Reading)', 'org' => 'IIG Vietnam', 'year' => '2024'],
                ],
                'activities' => [
                    ['title' => 'Top 3 Best Employee of the Year', 'period' => '2025', 'desc' => 'Recognized for delivering core platform upgrades ahead of schedule.'],
                ],
            ];
        }

        return [
            'personal' => [
                'full_name' => 'Nguyễn Minh Anh',
                'job_title' => 'Lập trình viên PHP / Laravel',
                'email'     => 'minhanh.dev@jobnest.vn',
                'phone'     => '0912 345 678',
                'dob'       => '15/08/1999',
                'address'   => 'Quận 1, TP. Hồ Chí Minh',
                'website'   => 'github.com/minhanh-dev',
                'avatar'    => '',
            ],
            'summary' => 'Lập trình viên Full-stack với hơn 3 năm kinh nghiệm xây dựng hệ thống web quy mô lớn bằng PHP/Laravel, JavaScript và MySQL. Tư duy giải quyết vấn đề tốt, chú trọng tối ưu hiệu năng và trải nghiệm người dùng.',
            'experiences' => [
                [
                    'position' => 'Lập trình viên PHP / Laravel',
                    'company'  => 'Công ty CP Giải pháp Công nghệ TechViet',
                    'period'   => '03/2024 - Hiện tại',
                    'desc'     => "- Phát triển và vận hành hệ thống thương mại điện tử phục vụ hơn 50.000 người dùng/tháng.\n- Tối ưu truy vấn MySQL và triển khai Redis Cache giúp giảm 42% thời gian phản hồi API.\n- Hướng dẫn 3 lập trình viên Junior và tham gia review code hàng tuần.",
                ],
                [
                    'position' => 'Backend Web Developer',
                    'company'  => 'CloudSoft Studio',
                    'period'   => '06/2022 - 02/2024',
                    'desc'     => "- Xây dựng RESTful API và hệ thống phân quyền RBAC cho phần mềm quản trị nhân sự.\n- Tích hợp cổng thanh toán VNPay, MoMo và đối soát giao dịch tự động.",
                ],
            ],
            'educations' => [
                [
                    'school' => 'Đại học Công nghệ Thông tin (ĐHQG TP.HCM)',
                    'major'  => 'Kỹ thuật phần mềm',
                    'degree' => 'Cử nhân - Khá Giỏi (GPA 3.55/4.0)',
                    'period' => '2018 - 2022',
                    'desc'   => 'Học bổng khuyến khích học tập 4 học kỳ liên tiếp.',
                ],
            ],
            'projects' => [
                [
                    'name'   => 'Cổng tuyển dụng việc làm JobNest',
                    'role'   => 'Full-stack Developer',
                    'period' => '2025 - 2026',
                    'tech'   => 'Laravel, MySQL, Bootstrap 5, Redis',
                    'desc'   => 'Thiết kế CSDL, phân hệ ứng viên, trình tạo CV online đa mẫu và luồng ứng tuyển thời gian thực.',
                ],
            ],
            'skills' => [
                ['name' => 'PHP / Laravel', 'level' => 'chuyen_gia'],
                ['name' => 'MySQL / Redis', 'level' => 'thanh_thao'],
                ['name' => 'JavaScript / Bootstrap', 'level' => 'thanh_thao'],
                ['name' => 'Git / Docker', 'level' => 'trung_binh'],
            ],
            'certificates' => [
                ['name' => 'Chứng chỉ tiếng Anh TOEIC 820', 'org' => 'IIG Việt Nam', 'year' => '2024'],
            ],
            'activities' => [
                ['title' => 'Nhân viên xuất sắc năm 2025', 'period' => '2025', 'desc' => 'Đạt 120% KPI dự án nâng cấp hệ thống lõi vượt tiến độ.'],
            ],
        ];
    }
}