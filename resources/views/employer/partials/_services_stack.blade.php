@php
$employerBrand = $employerBrand ?? config('jobnest.employer_brand_name', 'Tuyendungso1');

// Tự động nhận ảnh nếu bạn đặt vào public/images/employer/services/service-1.png (.jpg/.webp)
$serviceImg = function (int $index) {
foreach (['png', 'jpg', 'jpeg', 'webp'] as $ext) {
$rel = "images/employer/services/service-{$index}.{$ext}";
if (file_exists(public_path($rel))) {
return asset($rel);
}
}
return null;
};
@endphp

<style>
/* ==================== 4. STICKY STACKING SERVICES ==================== */
#services {
    background: #f8fafc;
    overflow-x: clip;
    /* Bắt buộc dùng clip thay vì hidden để position: sticky hoạt động */
}

.svc-stack-wrapper {
    position: relative;
    max-width: 1120px;
    margin: 0 auto;
    padding-bottom: 2rem;
}

.svc-stack-item {
    position: sticky;
    top: calc(92px + var(--stack-index, 0) * 18px);
    z-index: calc(10 + var(--stack-index, 0));
    margin-bottom: 3.25rem;
    transform-origin: center top;
    will-change: transform, filter, opacity;
    transition: box-shadow 0.25s ease;
}

.svc-stack-item:last-child {
    margin-bottom: 0;
}

.svc-stack-card {
    border-radius: 1.5rem;
    overflow: hidden;
    background: #ffffff;
    border: 1px solid rgba(15, 23, 42, 0.08);
    box-shadow: 0 22px 50px rgba(15, 23, 42, 0.09);
}

/* Cột trái: Nội dung tính năng */
.svc-card-left {
    padding: 2.5rem 2.25rem;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.svc-theme-emerald .svc-card-left {
    background: linear-gradient(145deg, #ffffff 0%, #f0fdf4 65%, #dcfce7 100%);
}

.svc-theme-brand .svc-card-left {
    background: linear-gradient(145deg, #ffffff 0%, #f5f3ff 65%, #e0e7ff 100%);
}

.svc-theme-slate .svc-card-left {
    background: linear-gradient(145deg, #ffffff 0%, #f8fafc 65%, #e2e8f0 100%);
}

.svc-theme-teal .svc-card-left {
    background: linear-gradient(145deg, #ffffff 0%, #f0fdfa 65%, #ccfbf1 100%);
}

.svc-card-title {
    font-size: clamp(1.3rem, 2vw, 1.65rem);
    font-weight: 800;
    color: #1e293b;
    line-height: 1.3;
    margin-bottom: 1.25rem;
}

.svc-check-list {
    list-style: none;
    padding: 0;
    margin: 0 0 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.svc-check-list li {
    display: flex;
    align-items: flex-start;
    gap: 0.75rem;
}

.svc-check-dot {
    width: 22px;
    height: 22px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #ffffff;
    font-size: 0.85rem;
    flex-shrink: 0;
    margin-top: 2px;
}

.svc-theme-emerald .svc-check-dot {
    background: #10b981;
}

.svc-theme-brand .svc-check-dot {
    background: var(--brand);
}

.svc-theme-slate .svc-check-dot {
    background: #1e293b;
}

.svc-theme-teal .svc-check-dot {
    background: #0f766e;
}

.svc-bullet-head {
    font-size: 0.92rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.15rem;
}

.svc-bullet-desc {
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.55;
    margin-bottom: 0;
}

/* Cột phải: Khung minh họa / Hình ảnh */
.svc-card-right {
    padding: 2rem;
    height: 100%;
    min-height: 390px;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.svc-theme-emerald .svc-card-right {
    background: linear-gradient(135deg, #10b981 0%, #34d399 55%, #a7f3d0 100%);
}

.svc-theme-brand .svc-card-right {
    background: linear-gradient(135deg, #4338ca 0%, #696cff 55%, #a5b4fc 100%);
}

.svc-theme-slate .svc-card-right {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 58%, #475569 100%);
}

.svc-theme-teal .svc-card-right {
    background: linear-gradient(135deg, #065f46 0%, #0f766e 55%, #2dd4bf 100%);
}

/* Khung cửa sổ mô phỏng giao diện (UI Window) giống ảnh mẫu */
.svc-window-frame {
    width: 100%;
    max-width: 450px;
    background: rgba(15, 23, 42, 0.88);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 1.1rem;
    padding: 1rem 1.15rem 1.2rem;
    color: #ffffff;
    box-shadow: 0 20px 45px rgba(15, 23, 42, 0.28);
    backdrop-filter: blur(8px);
}

.svc-window-dots {
    display: flex;
    justify-content: flex-end;
    gap: 6px;
    margin-bottom: 0.9rem;
}

.svc-window-dots span {
    width: 9px;
    height: 9px;
    border-radius: 50%;
}

.svc-preview-img {
    width: 100%;
    max-height: 330px;
    object-fit: cover;
    border-radius: 1rem;
    box-shadow: 0 18px 40px rgba(15, 23, 42, 0.25);
}

.svc-mini-row {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 0.75rem;
    padding: 0.7rem 0.85rem;
}

/* Mobile & Tablet: Tắt sticky để tránh chật màn hình nhỏ */
@media (max-width: 991.98px) {
    .svc-stack-item {
        position: relative;
        top: auto !important;
        margin-bottom: 1.75rem;
        transform: none !important;
        filter: none !important;
        opacity: 1 !important;
    }

    .svc-card-left {
        padding: 1.75rem 1.5rem;
    }

    .svc-card-right {
        min-height: 290px;
        padding: 1.5rem;
    }
}
</style>

<section id="services" class="py-5">
    <div class="container py-2">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;">
            <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold"
                style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                <i class="bx bx-layer me-1"></i>Giới thiệu dịch vụ
            </span>
            <h2 class="fw-bold mb-2" style="color: #1e293b;">
                Bộ công cụ tuyển dụng toàn diện trên <span class="text-brand">{{ $employerBrand }}</span>
            </h2>
            <p class="text-muted mb-0">
                Cuộn xuống để khám phá từng tính năng cốt lõi giúp doanh nghiệp đăng tin hiệu quả, săn đúng nhân tài và
                quản lý hồ sơ tập trung.
            </p>
        </div>

        <div class="svc-stack-wrapper" id="svcStackWrapper">

            {{-- ==================== THẺ 1: ĐĂNG TIN & ĐẨY TIN ƯU TIÊN (XANH NGỌC) ==================== --}}
            <div class="svc-stack-item" style="--stack-index: 0;">
                <div class="svc-stack-card svc-theme-emerald">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-6">
                            <div class="svc-card-left">
                                <span class="badge rounded-pill align-self-start px-3 py-1 mb-3 fw-semibold"
                                    style="background: rgba(16, 185, 129, 0.14); color: #059669;">
                                    01 · Đăng tin & Hiển thị nổi bật
                                </span>
                                <h3 class="svc-card-title">Đăng tin tuyển dụng & Đẩy tin Top đầu</h3>
                                <ul class="svc-check-list">
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Phân loại chuẩn xác theo ngành nghề & địa điểm
                                            </div>
                                            <p class="svc-bullet-desc">Thiết lập rõ mức lương, kinh nghiệm, kỹ năng và
                                                địa điểm làm việc để tin đăng tiếp cận đúng nhóm ứng viên mục tiêu.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Gắn nhãn HOT, Tuyển Gấp & Highlight nổi bật
                                            </div>
                                            <p class="svc-bullet-desc">Tạo huy hiệu thu hút ánh nhìn ngay trên trang chủ
                                                và trang tìm kiếm, tăng mạnh tỷ lệ nhấp và nộp hồ sơ.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Chủ động đẩy tin ưu tiên khi cần tuyển gấp
                                            </div>
                                            <p class="svc-bullet-desc">Làm mới vị trí hiển thị chỉ bằng một cú click
                                                giúp tin tuyển dụng luôn nằm ở đầu danh sách tìm kiếm.</p>
                                        </div>
                                    </li>
                                </ul>
                                <div>
                                    <a href="#pricing" class="btn rounded-pill px-4 py-2 fw-semibold text-white"
                                        style="background: #10b981;">
                                        Xem gói đăng tin <i class="bx bx-right-arrow-alt ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="svc-card-right">
                                @if ($img1 = $serviceImg(1))
                                <img src="{{ $img1 }}" alt="Đăng tin tuyển dụng" class="svc-preview-img">
                                @else
                                <div class="svc-window-frame">
                                    <div class="svc-window-dots">
                                        <span style="background: #fbbf24;"></span>
                                        <span style="background: #10b981;"></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge bg-danger rounded-pill px-2">HOT</span>
                                        <span class="badge rounded-pill px-2"
                                            style="background: rgba(16, 185, 129, 0.2); color: #6ee7b7;">
                                            <i class="bx bx-trending-up me-1"></i>Đang đẩy Top #1
                                        </span>
                                    </div>
                                    <div class="fw-bold fs-6 mb-1">Senior Laravel / Backend Developer</div>
                                    <div class="small text-white-50 mb-3">TP. Hồ Chí Minh · 25 – 40 triệu · Full-time
                                    </div>

                                    <div class="d-flex flex-column gap-2">
                                        <div
                                            class="svc-mini-row d-flex justify-content-between align-items-center small">
                                            <span class="text-white-50"><i class="bx bx-show text-info me-1"></i>Lượt
                                                xem tin</span>
                                            <span class="fw-bold text-white">1,420 lượt</span>
                                        </div>
                                        <div
                                            class="svc-mini-row d-flex justify-content-between align-items-center small">
                                            <span class="text-white-50"><i class="bx bx-user-check me-1"
                                                    style="color: #34d399;"></i>Hồ sơ ứng tuyển mới</span>
                                            <span class="fw-bold" style="color: #34d399;">+38 ứng viên</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== THẺ 2: TÌM KIẾM & MỞ KHÓA CV (TÍM CHỦ ĐẠO) ==================== --}}
            <div class="svc-stack-item" style="--stack-index: 1;">
                <div class="svc-stack-card svc-theme-brand">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-6">
                            <div class="svc-card-left">
                                <span
                                    class="badge rounded-pill align-self-start px-3 py-1 mb-3 fw-semibold bg-brand-soft text-brand">
                                    02 · Săn nhân tài chủ động
                                </span>
                                <h3 class="svc-card-title">Tìm kiếm ứng viên & Mở khóa CV linh hoạt</h3>
                                <ul class="svc-check-list">
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Bộ lọc đa tiêu chí chính xác đến từng kỹ năng
                                            </div>
                                            <p class="svc-bullet-desc">Khoanh vùng ứng viên tiềm năng theo ngành nghề,
                                                khu vực, số năm kinh nghiệm và mức lương kỳ vọng trong vài giây.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Mở khóa lẻ từng hồ sơ hoặc Full CV theo tin
                                            </div>
                                            <p class="svc-bullet-desc">Xem trước tóm tắt năng lực chuyên môn và chỉ dùng
                                                lượt mở khóa cho những ứng viên thực sự phù hợp.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Lưu trữ đồng bộ cho cả đội ngũ HR công ty</div>
                                            <p class="svc-bullet-desc">Xem lại số điện thoại, email và tải file CV PDF
                                                không giới hạn sau khi mở khóa mà không tốn thêm lượt.</p>
                                        </div>
                                    </li>
                                </ul>
                                <div>
                                    <a href="#pricing" class="btn btn-brand rounded-pill px-4 py-2 fw-semibold">
                                        Xem gói xem CV <i class="bx bx-right-arrow-alt ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="svc-card-right">
                                @if ($img2 = $serviceImg(2))
                                <img src="{{ $img2 }}" alt="Tìm kiếm và mở khóa CV" class="svc-preview-img">
                                @else
                                <div class="svc-window-frame">
                                    <div class="svc-window-dots">
                                        <span style="background: #a5b4fc;"></span>
                                        <span style="background: #34d399;"></span>
                                    </div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="rounded-circle fw-bold d-inline-flex align-items-center justify-content-center"
                                                style="width: 40px; height: 40px; background: rgba(105, 108, 255, 0.3); color: #c7d2fe;">N</span>
                                            <div>
                                                <div class="fw-bold small">Nguyễn Minh Anh</div>
                                                <div class="text-white-50" style="font-size: 0.76rem;">4 năm kinh nghiệm
                                                    · Đang tìm việc</div>
                                            </div>
                                        </div>
                                        <span class="badge rounded-pill"
                                            style="background: rgba(16, 185, 129, 0.25); color: #6ee7b7;">
                                            <i class="bx bx-lock-open-alt me-1"></i>Đã mở khóa
                                        </span>
                                    </div>

                                    <div class="d-flex flex-wrap gap-1 mb-3">
                                        <span class="badge bg-white bg-opacity-10 text-white fw-normal">PHP /
                                            Laravel</span>
                                        <span class="badge bg-white bg-opacity-10 text-white fw-normal">MySQL</span>
                                        <span class="badge bg-white bg-opacity-10 text-white fw-normal">RESTful
                                            API</span>
                                        <span class="badge bg-white bg-opacity-10 text-white fw-normal">Docker</span>
                                    </div>

                                    <div class="svc-mini-row d-flex justify-content-between align-items-center small">
                                        <span class="text-white-50"><i class="bx bx-phone text-info me-1"></i>0908 456
                                            412</span>
                                        <span class="fw-semibold" style="color: #a5b4fc;">Tải CV PDF →</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== THẺ 3: QUẢN LÝ HỒ SƠ & THÔNG BÁO 2 CHIỀU (SLATE) ==================== --}}
            <div class="svc-stack-item" style="--stack-index: 2;">
                <div class="svc-stack-card svc-theme-slate">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-6">
                            <div class="svc-card-left">
                                <span class="badge rounded-pill align-self-start px-3 py-1 mb-3 fw-semibold"
                                    style="background: rgba(30, 41, 59, 0.1); color: #1e293b;">
                                    03 · Quy trình tuyển dụng minh bạch
                                </span>
                                <h3 class="svc-card-title">Quản lý hồ sơ ứng tuyển & Thông báo tức thì</h3>
                                <ul class="svc-check-list">
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Cập nhật trạng thái hồ sơ chuẩn quy trình HR
                                            </div>
                                            <p class="svc-bullet-desc">Chuyển trạng thái từ Chờ duyệt, Đang xem xét, Mời
                                                phỏng vấn đến Trúng tuyển kèm lịch sử thao tác rõ ràng.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Thông báo 2 chiều theo thời gian thực</div>
                                            <p class="svc-bullet-desc">HR nhận chuông báo ngay khi có ứng viên nộp đơn
                                                mới; ứng viên nhận cập nhật tức thì mỗi khi hồ sơ đổi trạng thái.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Chống xung đột dữ liệu khi nhiều HR cùng xử lý
                                            </div>
                                            <p class="svc-bullet-desc">Đảm bảo tính nhất quán tuyệt đối khi cả phòng
                                                nhân sự cùng sàng lọc hàng trăm hồ sơ trên cùng một chiến dịch.</p>
                                        </div>
                                    </li>
                                </ul>
                                <div>
                                    <a href="{{ $dashboardUrl ?? '#pricing' }}"
                                        class="btn rounded-pill px-4 py-2 fw-semibold text-white"
                                        style="background: #1e293b;">
                                        Trải nghiệm bảng điều khiển <i class="bx bx-right-arrow-alt ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="svc-card-right">
                                @if ($img3 = $serviceImg(3))
                                <img src="{{ $img3 }}" alt="Quản lý hồ sơ ứng tuyển" class="svc-preview-img">
                                @else
                                <div class="svc-window-frame">
                                    <div class="svc-window-dots">
                                        <span style="background: #94a3b8;"></span>
                                        <span style="background: #10b981;"></span>
                                    </div>
                                    <div class="small text-white-50 mb-2">Tiến độ sàng lọc hồ sơ</div>
                                    <div class="d-flex flex-column gap-2">
                                        <div
                                            class="svc-mini-row d-flex justify-content-between align-items-center small">
                                            <div>
                                                <div class="fw-semibold text-white">Trần Hoàng Nam</div>
                                                <div class="text-white-50" style="font-size: 0.74rem;">UI/UX Designer ·
                                                    Vừa nộp</div>
                                            </div>
                                            <span class="badge bg-warning text-dark">Chờ duyệt</span>
                                        </div>
                                        <div
                                            class="svc-mini-row d-flex justify-content-between align-items-center small">
                                            <div>
                                                <div class="fw-semibold text-white">Lê Thảo Vy</div>
                                                <div class="text-white-50" style="font-size: 0.74rem;">Digital Marketing
                                                    · 2 giờ trước</div>
                                            </div>
                                            <span class="badge" style="background: #696cff;">Mời phỏng vấn</span>
                                        </div>
                                        <div
                                            class="svc-mini-row d-flex justify-content-between align-items-center small">
                                            <div>
                                                <div class="fw-semibold text-white">Phạm Quốc Bảo</div>
                                                <div class="text-white-50" style="font-size: 0.74rem;">Backend Developer
                                                    · Hôm qua</div>
                                            </div>
                                            <span class="badge" style="background: #10b981;">Trúng tuyển</span>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==================== THẺ 4: QUẢN TRỊ GÓI DỊCH VỤ & THƯƠNG HIỆU CÔNG TY (TEAL) ==================== --}}
            <div class="svc-stack-item" style="--stack-index: 3;">
                <div class="svc-stack-card svc-theme-teal">
                    <div class="row g-0 align-items-stretch">
                        <div class="col-lg-6">
                            <div class="svc-card-left">
                                <span class="badge rounded-pill align-self-start px-3 py-1 mb-3 fw-semibold"
                                    style="background: rgba(15, 118, 110, 0.14); color: #0f766e;">
                                    04 · Tối ưu ngân sách & Thương hiệu
                                </span>
                                <h3 class="svc-card-title">Kiểm soát gói dịch vụ & Xây dựng thương hiệu tuyển dụng</h3>
                                <ul class="svc-check-list">
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Theo dõi minh bạch từng lượt sử dụng còn lại
                                            </div>
                                            <p class="svc-bullet-desc">Nắm rõ số lượt đăng tin, đẩy tin ưu tiên, tin HOT
                                                và lượt xem CV còn hiệu lực ngay trên trang quản trị.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Trang hồ sơ doanh nghiệp chuyên nghiệp</div>
                                            <p class="svc-bullet-desc">Tùy chỉnh logo, ảnh bìa, văn hóa công ty và tương
                                                tác tích cực với đánh giá thực tế từ ứng viên.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <span class="svc-check-dot"><i class="bx bx-check"></i></span>
                                        <div>
                                            <div class="svc-bullet-head">Kênh hỗ trợ doanh nghiệp phản hồi nhanh</div>
                                            <p class="svc-bullet-desc">Gửi phiếu yêu cầu trực tiếp trong hệ thống và
                                                nhận hỗ trợ kích hoạt gói, duyệt tin nhanh chóng.</p>
                                        </div>
                                    </li>
                                </ul>
                                <div>
                                    <a href="#support" class="btn rounded-pill px-4 py-2 fw-semibold text-white"
                                        style="background: #0f766e;">
                                        Liên hệ tư vấn gói <i class="bx bx-right-arrow-alt ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="svc-card-right">
                                @if ($img4 = $serviceImg(4))
                                <img src="{{ $img4 }}" alt="Quản trị gói dịch vụ" class="svc-preview-img">
                                @else
                                <div class="svc-window-frame">
                                    <div class="svc-window-dots">
                                        <span style="background: #2dd4bf;"></span>
                                        <span style="background: #a5b4fc;"></span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="fw-bold small">Gói Doanh Nghiệp Pro</span>
                                        <span class="badge rounded-pill"
                                            style="background: rgba(45, 212, 191, 0.2); color: #5eead4;">Đang hoạt
                                            động</span>
                                    </div>
                                    <div class="d-flex flex-column gap-3 small">
                                        <div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-white-50">Lượt đăng tin tuyển dụng</span>
                                                <span class="fw-bold">14 / 20</span>
                                            </div>
                                            <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                                                <div class="progress-bar" style="width: 70%; background: #2dd4bf;">
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-white-50">Lượt mở khóa xem CV</span>
                                                <span class="fw-bold">32 / 50</span>
                                            </div>
                                            <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                                                <div class="progress-bar" style="width: 64%; background: #818cf8;">
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span class="text-white-50">Lượt đẩy tin ưu tiên / HOT</span>
                                                <span class="fw-bold">8 / 10</span>
                                            </div>
                                            <div class="progress bg-white bg-opacity-10" style="height: 6px;">
                                                <div class="progress-bar" style="width: 80%; background: #34d399;">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
(function() {
    const items = Array.from(document.querySelectorAll('#svcStackWrapper .svc-stack-item'));
    if (!items.length) return;

    let ticking = false;

    function updateStackCards() {
        ticking = false;

        // Tắt hiệu ứng trên mobile/tablet để cuộn tự nhiên
        if (window.innerWidth < 992) {
            items.forEach((item) => {
                item.style.transform = '';
                item.style.filter = '';
                item.style.opacity = '';
            });
            return;
        }

        items.forEach((item, index) => {
            const nextItem = items[index + 1];
            if (!nextItem) {
                item.style.transform = 'scale(1)';
                item.style.filter = 'blur(0px)';
                item.style.opacity = '1';
                return;
            }

            const currentRect = item.getBoundingClientRect();
            const nextRect = nextItem.getBoundingClientRect();

            // Khi thẻ tiếp theo bắt đầu trượt lên chồng vào thẻ hiện tại
            const cardHeight = Math.max(currentRect.height, 1);
            const overlap = Math.max(0, currentRect.bottom - nextRect.top);
            const progress = Math.min(1, overlap / (cardHeight * 0.85));

            const scale = 1 - progress * 0.065; // Thu nhỏ mượt về 0.935
            const blur = progress * 3.5; // Làm mờ nhẹ giống ảnh mẫu
            const opacity = 1 - progress * 0.35; // Giảm độ sáng nhẹ để tôn thẻ phía trước

            item.style.transform = `scale(${scale.toFixed(4)})`;
            item.style.filter = blur > 0.1 ? `blur(${blur.toFixed(2)}px)` : 'none';
            item.style.opacity = opacity.toFixed(3);
        });
    }

    function requestUpdate() {
        if (!ticking) {
            ticking = true;
            window.requestAnimationFrame(updateStackCards);
        }
    }

    window.addEventListener('scroll', requestUpdate, {
        passive: true
    });
    window.addEventListener('resize', requestUpdate);
    window.addEventListener('load', updateStackCards);
    updateStackCards();
})();
</script>