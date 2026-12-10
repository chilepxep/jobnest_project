<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'ma_goi'               => 'TRIAL_15D',
                'ten_goi'              => 'Gói Trải Nghiệm Nhanh',
                'loai'                 => 'goi_dich_vu',
                'gia'                  => 290000,
                'so_ngay_hieu_luc'     => 15,
                'so_luot'              => 3,
                'so_tin_xem_cv_day_du' => 2,
                'so_tin_uu_tien'       => 1,
                'so_tin_hot'           => 1,
                'hien_thi_noi_bat'     => false,
                'mo_ta'                => 'Phù hợp doanh nghiệp mới cần tuyển gấp 1-3 vị trí và trải nghiệm đầy đủ tính năng mở khóa CV, đẩy tin.',
                'dang_ban'             => true,
            ],
            [
                'ma_goi'               => 'POST_BASIC_5',
                'ten_goi'              => 'Gói Đăng Tin Cơ Bản',
                'loai'                 => 'dang_tin',
                'gia'                  => 490000,
                'so_ngay_hieu_luc'     => 30,
                'so_luot'              => 5,
                'so_tin_xem_cv_day_du' => 0,
                'so_tin_uu_tien'       => 0,
                'so_tin_hot'           => 0,
                'hien_thi_noi_bat'     => false,
                'mo_ta'                => 'Tăng thêm 5 lượt đăng tin tuyển dụng tiêu chuẩn, sử dụng linh hoạt trong 30 ngày.',
                'dang_ban'             => true,
            ],
            [
                'ma_goi'               => 'CV_UNLOCK_10',
                'ten_goi'              => 'Gói Mở Khóa Full CV',
                'loai'                 => 'xem_cv',
                'gia'                  => 690000,
                'so_ngay_hieu_luc'     => 60,
                'so_luot'              => 10,
                'so_tin_xem_cv_day_du' => null,
                'so_tin_uu_tien'       => 0,
                'so_tin_hot'           => 0,
                'hien_thi_noi_bat'     => false,
                'mo_ta'                => 'Mở khóa quyền xem toàn bộ SĐT, Email, tải CV gốc và gửi email hàng loạt cho 10 tin tuyển dụng.',
                'dang_ban'             => true,
            ],
            [
                'ma_goi'               => 'COMBO_PRO_60D',
                'ten_goi'              => 'Gói Tuyển Dụng Pro',
                'loai'                 => 'goi_dich_vu',
                'gia'                  => 1990000,
                'so_ngay_hieu_luc'     => 60,
                'so_luot'              => 15,
                'so_tin_xem_cv_day_du' => 10,
                'so_tin_uu_tien'       => 5,
                'so_tin_hot'           => 2,
                'hien_thi_noi_bat'     => true,
                'mo_ta'                => 'Lựa chọn tối ưu cho doanh nghiệp vừa và nhỏ: tặng kèm tin Ưu tiên, tin Hot và làm nổi bật tiêu đề.',
                'dang_ban'             => true,
            ],
            [
                'ma_goi'               => 'COMBO_ENTERPRISE',
                'ten_goi'              => 'Gói Doanh Nghiệp Enterprise',
                'loai'                 => 'goi_dich_vu',
                'gia'                  => 5490000,
                'so_ngay_hieu_luc'     => 180,
                'so_luot'              => 50,
                'so_tin_xem_cv_day_du' => 50,
                'so_tin_uu_tien'       => 20,
                'so_tin_hot'           => 10,
                'hien_thi_noi_bat'     => true,
                'mo_ta'                => 'Giải pháp tuyển dụng quy mô lớn trong 6 tháng, hỗ trợ xuất hóa đơn VAT và chuyên viên CSKH riêng.',
                'dang_ban'             => true,
            ],
        ];

        foreach ($packages as $data) {
            Package::updateOrCreate(
                ['ma_goi' => $data['ma_goi']],
                $data
            );
        }
    }
}