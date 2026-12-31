@php
$brandName = config('jobnest.brand_name', 'JobNest');
$zaloPhone = '0834517229';
@endphp

<style>
/* Nút chat hỗ trợ nổi góc dưới phải */
.jn-support-fab {
    position: fixed;
    right: 24px;
    bottom: 24px;
    z-index: 1045;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    border: none;
    background: #00b14f;
    color: #ffffff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 8px 24px rgba(0, 177, 79, 0.38);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

.jn-support-fab:hover {
    background: #009a44;
    transform: translateY(-3px) scale(1.04);
    box-shadow: 0 12px 28px rgba(0, 177, 79, 0.48);
}

.jn-support-fab::before {
    content: '';
    position: absolute;
    inset: -4px;
    border-radius: 50%;
    border: 2px solid rgba(0, 177, 79, 0.35);
    animation: jnFabPulse 2.2s infinite ease-out;
    pointer-events: none;
}

@keyframes jnFabPulse {
    0% {
        transform: scale(0.95);
        opacity: 0.8;
    }

    70% {
        transform: scale(1.25);
        opacity: 0;
    }

    100% {
        transform: scale(1.25);
        opacity: 0;
    }
}

/* Thẻ chọn phương thức trong Modal */
.jn-support-option {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    padding: 1.75rem 1.25rem;
    border-radius: 1rem;
    border: 1.5px solid #e2e8f0;
    background: #ffffff;
    text-decoration: none;
    color: #1e293b;
    width: 100%;
    height: 100%;
    cursor: pointer;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease, background-color 0.18s ease;
}

.jn-support-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
}

.jn-support-option.option-feedback:hover,
.jn-support-option.option-feedback:focus-visible {
    border-color: #00b14f;
    background: #f0fdf4;
}

.jn-support-option.option-zalo:hover,
.jn-support-option.option-zalo:focus-visible {
    border-color: #0068ff;
    background: #eff6ff;
}

.jn-support-notice {
    border: 1px solid #00b14f;
    background: #f7fef9;
    border-radius: 0.9rem;
    padding: 0.85rem 1rem;
    color: #009a44;
    font-size: 0.875rem;
    line-height: 1.5;
}

/* Chọn mức độ hài lòng */
.jn-satisfaction-group {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 0.5rem;
}

.jn-satisfaction-item input {
    display: none;
}

.jn-satisfaction-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 4px;
    padding: 0.65rem 0.35rem;
    border: 1.5px solid #e2e8f0;
    border-radius: 0.75rem;
    background: #ffffff;
    cursor: pointer;
    text-align: center;
    transition: all 0.15s ease;
    height: 100%;
}

.jn-satisfaction-label .emoji {
    font-size: 1.45rem;
    line-height: 1;
    filter: grayscale(40%);
    transition: transform 0.15s ease, filter 0.15s ease;
}

.jn-satisfaction-label .text {
    font-size: 0.72rem;
    font-weight: 500;
    color: #64748b;
    line-height: 1.2;
}

.jn-satisfaction-item input:checked+.jn-satisfaction-label,
.jn-satisfaction-label:hover {
    border-color: #00b14f;
    background: #f0fdf4;
}

.jn-satisfaction-item input:checked+.jn-satisfaction-label .emoji {
    filter: grayscale(0%);
    transform: scale(1.15);
}

.jn-satisfaction-item input:checked+.jn-satisfaction-label .text {
    color: #009a44;
    font-weight: 700;
}

@media (max-width: 575.98px) {
    .jn-satisfaction-group {
        grid-template-columns: repeat(3, 1fr);
    }

    .jn-support-fab {
        right: 16px;
        bottom: 16px;
        width: 52px;
        height: 52px;
    }
}
</style>

{{-- Nút tròn nổi góc dưới phải --}}
<button type="button" class="jn-support-fab" data-bs-toggle="modal" data-bs-target="#jnSupportHubModal"
    title="Hỗ trợ & Góp ý {{ $brandName }}" aria-label="Hỗ trợ và góp ý">
    <svg width="30" height="30" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
        {{-- Vòng tai nghe --}}
        <path d="M8 18V16.5C8 10.98 12.48 6.5 18 6.5C23.52 6.5 28 10.98 28 16.5V18" stroke="white" stroke-width="2.6"
            stroke-linecap="round" />
        {{-- 2 bên chụp tai --}}
        <rect x="4.5" y="15.5" width="4.5" height="8.5" rx="2.25" fill="white" />
        <rect x="27" y="15.5" width="4.5" height="8.5" rx="2.25" fill="white" />
        {{-- Micrô --}}
        <path d="M28.5 23.5C28.5 26.8 25.8 28.8 21.8 29H19.5" stroke="white" stroke-width="2.4"
            stroke-linecap="round" />
        <rect x="16.5" y="27.4" width="4.5" height="3" rx="1.5" fill="white" />
        {{-- Bong bóng chat ở giữa --}}
        <path
            d="M18 11.2C14.13 11.2 11 13.98 11 17.4C11 18.88 11.59 20.23 12.57 21.3L11.75 24.3L14.95 23.15C15.9 23.45 16.93 23.6 18 23.6C21.87 23.6 25 20.82 25 17.4C25 13.98 21.87 11.2 18 11.2Z"
            fill="white" />
        {{-- 3 dấu chấm xanh trong khung chat --}}
        <circle cx="15" cy="17.4" r="1.25" fill="#00b14f" />
        <circle cx="18" cy="17.4" r="1.25" fill="#00b14f" />
        <circle cx="21" cy="17.4" r="1.25" fill="#00b14f" />
    </svg>
</button>

{{-- Modal Hỗ trợ & Góp ý --}}
<div class="modal fade" id="jnSupportHubModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 650px;">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            {{-- MÀN HÌNH 1: CHỌN PHƯƠNG THỨC LIÊN HỆ --}}
            <div id="jnSupportStepChoice">
                <div class="modal-header border-0 px-4 pt-4 pb-2">
                    <h5 class="modal-title fw-bold fs-4 text-dark">Bạn muốn?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>

                <div class="modal-body px-4 pt-2 pb-4">
                    <div class="row g-3 mb-3">
                        {{-- Lựa chọn 1: Góp ý sản phẩm --}}
                        <div class="col-sm-6">
                            <button type="button" id="jnOpenFeedbackFormBtn" class="jn-support-option option-feedback">
                                <div class="mb-3">
                                    <svg width="58" height="58" viewBox="0 0 64 64" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M12 24L32 10L52 24V48C52 50.2091 50.2091 52 48 52H16C13.7909 52 12 50.2091 12 48V24Z"
                                            fill="#009a44" />
                                        <rect x="18" y="14" width="28" height="24" rx="4" fill="#34d399" />
                                        <rect x="23" y="20" width="18" height="3" rx="1.5" fill="white" />
                                        <rect x="23" y="26" width="13" height="3" rx="1.5" fill="white" />
                                        <path
                                            d="M12 25L32 39L52 25V48C52 50.2091 50.2091 52 48 52H16C13.7909 52 12 50.2091 12 48V25Z"
                                            fill="#00b14f" />
                                        <path d="M12 48L27 36M52 48L37 36" stroke="#10b981" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>
                                </div>
                                <div class="fw-bold fs-6 mb-1" style="color: #00b14f;">Góp ý sản phẩm</div>
                                <div class="small text-muted">
                                    Chia sẻ ý kiến, đề xuất và nhận xét về sản phẩm
                                </div>
                            </button>
                        </div>

                        {{-- Lựa chọn 2: Chat Zalo trực tiếp tới 0834517229 --}}
                        <div class="col-sm-6">
                            <a href="https://zalo.me/{{ $zaloPhone }}" target="_blank" rel="noopener noreferrer"
                                class="jn-support-option option-zalo">
                                <div class="mb-3">
                                    <svg width="58" height="58" viewBox="0 0 64 64" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <rect x="6" y="6" width="52" height="52" rx="16" fill="#0068FF" />
                                        <path
                                            d="M32 13C20.95 13 12 20.66 12 30.1C12 35.15 14.55 39.68 18.62 42.8L16.7 50.2L24.55 46.5C26.86 47.02 29.37 47.3 32 47.3C43.05 47.3 52 39.64 52 30.2C52 20.66 43.05 13 32 13Z"
                                            fill="white" />
                                        <text x="32" y="34.5" text-anchor="middle" fill="#0068FF"
                                            font-family="Arial, sans-serif" font-weight="800"
                                            font-size="14.5">Zalo</text>
                                    </svg>
                                </div>
                                <div class="fw-bold fs-6 text-dark mb-1">Chat Zalo để được hỗ trợ</div>
                                <div class="small text-muted">
                                    Yêu cầu hỗ trợ liên quan đến sản phẩm hoặc dịch vụ
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- Thanh lưu ý --}}
                    <div class="jn-support-notice d-flex align-items-center gap-3">
                        <i class="bx bxs-error-circle fs-4 flex-shrink-0" style="color: #00b14f;"></i>
                        <div>
                            Bạn đang gửi góp ý/yêu cầu hỗ trợ tới <strong>{{ $brandName }}</strong> - Nền tảng kết nối
                            Ứng viên và Nhà tuyển dụng. Nhà tuyển dụng sẽ không đọc được góp ý này.
                        </div>
                    </div>
                </div>
            </div>

            {{-- MÀN HÌNH 2: FORM GÓP Ý SẢN PHẨM (CHỈ GIAO DIỆN) --}}
            <div id="jnSupportStepFeedback" class="d-none">
                <div class="modal-header border-bottom px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" id="jnBackToChoiceBtn" class="btn btn-sm btn-light border rounded-circle"
                            title="Quay lại" style="width: 32px; height: 32px; padding: 0;">
                            <i class="bx bx-arrow-back"></i>
                        </button>
                        <h5 class="modal-title fw-bold fs-6 mb-0">Góp ý sản phẩm {{ $brandName }}</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>

                <form id="jnFeedbackForm" novalidate>
                    <div class="modal-body px-4 py-3">
                        {{-- Chủ đề góp ý --}}
                        <div class="mb-3">
                            <label for="jnFeedbackTopic" class="form-label small fw-semibold">
                                Chủ đề góp ý <span class="text-danger">*</span>
                            </label>
                            <select id="jnFeedbackTopic" class="form-select rounded-3" required>
                                <option value="">-- Chọn chủ đề góp ý --</option>
                                <option value="Giao diện & Trải nghiệm người dùng">Giao diện &amp; Trải nghiệm người
                                    dùng</option>
                                <option value="Tìm kiếm & Lọc việc làm">Tìm kiếm &amp; Lọc việc làm</option>
                                <option value="Công cụ tạo & Quản lý CV">Công cụ tạo &amp; Quản lý CV</option>
                                <option value="Quy trình ứng tuyển & Thông báo">Quy trình ứng tuyển &amp; Thông báo
                                </option>
                                <option value="Báo lỗi kỹ thuật">Báo lỗi kỹ thuật</option>
                                <option value="Đề xuất tính năng mới">Đề xuất tính năng mới</option>
                                <option value="Chủ đề khác">Chủ đề khác</option>
                            </select>
                            <div class="invalid-feedback">Vui lòng chọn chủ đề góp ý.</div>
                        </div>

                        {{-- Mô tả góp ý --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="jnFeedbackDesc" class="form-label small fw-semibold mb-0">
                                    Mô tả góp ý <span class="text-danger">*</span>
                                </label>
                                <span class="small text-muted"><span id="jnFeedbackCharCount">0</span>/1000</span>
                            </div>
                            <textarea id="jnFeedbackDesc" rows="4" maxlength="1000" class="form-control rounded-3"
                                placeholder="Chia sẻ chi tiết điều bạn thích hoặc điểm cần cải thiện để chúng tôi phục vụ tốt hơn..."
                                required></textarea>
                            <div class="invalid-feedback">Vui lòng nhập nội dung góp ý (tối thiểu 10 ký tự).</div>
                        </div>

                        {{-- Mức độ hài lòng --}}
                        <div class="mb-1">
                            <label class="form-label small fw-semibold d-block mb-2">
                                Mức độ hài lòng của bạn về {{ $brandName }} <span class="text-danger">*</span>
                            </label>
                            <div class="jn-satisfaction-group">
                                <div class="jn-satisfaction-item">
                                    <input type="radio" name="jn_satisfaction" id="jnSat1" value="Rất tệ">
                                    <label for="jnSat1" class="jn-satisfaction-label">
                                        <span class="emoji">😞</span>
                                        <span class="text">Rất tệ</span>
                                    </label>
                                </div>
                                <div class="jn-satisfaction-item">
                                    <input type="radio" name="jn_satisfaction" id="jnSat2" value="Chưa hài lòng">
                                    <label for="jnSat2" class="jn-satisfaction-label">
                                        <span class="emoji">😕</span>
                                        <span class="text">Chưa hài lòng</span>
                                    </label>
                                </div>
                                <div class="jn-satisfaction-item">
                                    <input type="radio" name="jn_satisfaction" id="jnSat3" value="Bình thường">
                                    <label for="jnSat3" class="jn-satisfaction-label">
                                        <span class="emoji">😐</span>
                                        <span class="text">Bình thường</span>
                                    </label>
                                </div>
                                <div class="jn-satisfaction-item">
                                    <input type="radio" name="jn_satisfaction" id="jnSat4" value="Hài lòng" checked>
                                    <label for="jnSat4" class="jn-satisfaction-label">
                                        <span class="emoji">😊</span>
                                        <span class="text">Hài lòng</span>
                                    </label>
                                </div>
                                <div class="jn-satisfaction-item">
                                    <input type="radio" name="jn_satisfaction" id="jnSat5" value="Rất hài lòng">
                                    <label for="jnSat5" class="jn-satisfaction-label">
                                        <span class="emoji">🤩</span>
                                        <span class="text">Rất hài lòng</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-top px-4 py-3">
                        <button type="button" class="btn btn-light border rounded-pill px-4"
                            data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn text-white fw-semibold rounded-pill px-4"
                            style="background: #00b14f;">
                            <i class="bx bx-send me-1"></i>Gửi góp ý
                        </button>
                    </div>
                </form>
            </div>

            {{-- MÀN HÌNH 3: CẢM ƠN SAU KHI GỬI --}}
            <div id="jnSupportStepSuccess" class="d-none text-center px-4 py-5">
                <div class="mx-auto mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                    style="width: 68px; height: 68px; background: #dcfce7; color: #00b14f;">
                    <i class="bx bx-check fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Cảm ơn bạn đã gửi góp ý!</h5>
                <p class="small text-muted mx-auto mb-4" style="max-width: 420px;">
                    Ý kiến của bạn đã được ghi nhận. Đội ngũ {{ $brandName }} luôn trân trọng mọi đóng góp để cải thiện
                    trải nghiệm tìm việc mỗi ngày.
                </p>
                <button type="button" class="btn text-white fw-semibold rounded-pill px-5" style="background: #00b14f;"
                    data-bs-dismiss="modal">
                    Đóng
                </button>
            </div>

        </div>
    </div>
</div>

<script>
(function() {
    const modalEl = document.getElementById('jnSupportHubModal');
    const stepChoice = document.getElementById('jnSupportStepChoice');
    const stepFeedback = document.getElementById('jnSupportStepFeedback');
    const stepSuccess = document.getElementById('jnSupportStepSuccess');

    const openFeedbackBtn = document.getElementById('jnOpenFeedbackFormBtn');
    const backBtn = document.getElementById('jnBackToChoiceBtn');
    const feedbackForm = document.getElementById('jnFeedbackForm');
    const topicInput = document.getElementById('jnFeedbackTopic');
    const descInput = document.getElementById('jnFeedbackDesc');
    const charCountEl = document.getElementById('jnFeedbackCharCount');

    if (!modalEl || !feedbackForm) return;

    function showStep(stepName) {
        stepChoice.classList.toggle('d-none', stepName !== 'choice');
        stepFeedback.classList.toggle('d-none', stepName !== 'feedback');
        stepSuccess.classList.toggle('d-none', stepName !== 'success');
    }

    openFeedbackBtn?.addEventListener('click', () => showStep('feedback'));
    backBtn?.addEventListener('click', () => showStep('choice'));

    descInput?.addEventListener('input', () => {
        if (charCountEl) charCountEl.textContent = descInput.value.length;
        if (descInput.value.trim().length >= 10) {
            descInput.classList.remove('is-invalid');
        }
    });

    topicInput?.addEventListener('change', () => {
        if (topicInput.value) topicInput.classList.remove('is-invalid');
    });

    feedbackForm.addEventListener('submit', function(e) {
        e.preventDefault();

        let isValid = true;
        if (!topicInput.value) {
            topicInput.classList.add('is-invalid');
            isValid = false;
        }
        if (descInput.value.trim().length < 10) {
            descInput.classList.add('is-invalid');
            isValid = false;
        }

        if (!isValid) return;

        // Chỉ xử lý giao diện, không ghi database
        showStep('success');
    });

    // Tự động reset về màn hình chọn 2 phương thức mỗi khi đóng Modal
    modalEl.addEventListener('hidden.bs.modal', function() {
        feedbackForm.reset();
        topicInput.classList.remove('is-invalid');
        descInput.classList.remove('is-invalid');
        if (charCountEl) charCountEl.textContent = '0';
        showStep('choice');
    });
})();
</script>