<?php
/**
 * Modal thêm / sửa thông tin lá số (hỗ trợ cả Dương lịch & Âm lịch + xem trước quy đổi).
 * Biến có sẵn: $groups
 */
$currentYear = (int) date('Y');
?>
<div id="chartFormModal" class="modal-backdrop hidden" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-header">
            <h3 id="chartModalTitle">Lập Lá Số Tử Vi Mới</h3>
            <button type="button" class="modal-close" data-close-chart-modal>&times;</button>
        </div>
        <form id="chartForm" class="modal-body stack-form">
            <input type="hidden" id="cfId" name="id" value="">

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="cfFullName">Họ và tên đương số *</label>
                    <input type="text" id="cfFullName" name="full_name" required placeholder="VD: Nguyễn Văn An">
                </div>
                <div class="form-group">
                    <label for="cfPhone">Số điện thoại / Liên hệ</label>
                    <input type="text" id="cfPhone" name="phone" placeholder="VD: 0912345678">
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group">
                    <label for="cfGender">Giới tính *</label>
                    <select id="cfGender" name="gender">
                        <option value="M">Nam</option>
                        <option value="F">Nữ</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cfCalendarType">Loại lịch nhập *</label>
                    <select id="cfCalendarType" name="calendar_type">
                        <option value="solar">Dương lịch</option>
                        <option value="lunar">Âm lịch</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cfViewYear">Năm xem hạn mặc định</label>
                    <input type="number" id="cfViewYear" name="default_view_year" value="<?= $currentYear ?>" min="1900" max="2100">
                </div>
            </div>

            <div class="form-grid-5">
                <div class="form-group">
                    <label for="cfDay">Ngày *</label>
                    <input type="number" id="cfDay" name="birth_day" value="15" min="1" max="31" required>
                </div>
                <div class="form-group">
                    <label for="cfMonth">Tháng *</label>
                    <input type="number" id="cfMonth" name="birth_month" value="5" min="1" max="12" required>
                </div>
                <div class="form-group">
                    <label for="cfYear">Năm *</label>
                    <input type="number" id="cfYear" name="birth_year" value="1992" min="1900" max="2100" required>
                </div>
                <div class="form-group">
                    <label for="cfHour">Giờ (0–23) *</label>
                    <input type="number" id="cfHour" name="birth_hour" value="9" min="0" max="23" required>
                </div>
                <div class="form-group">
                    <label for="cfMinute">Phút (0–59)</label>
                    <input type="number" id="cfMinute" name="birth_minute" value="30" min="0" max="59">
                </div>
            </div>

            <div class="form-inline-options">
                <label class="checkbox-label hidden" id="cfLeapWrap">
                    <input type="checkbox" id="cfLeap" name="lunar_is_leap" value="1">
                    <span>Tháng nhuận Âm lịch</span>
                </label>
                <div class="quick-hour-chips">
                    <span>Chọn nhanh giờ Chi:</span>
                    <button type="button" class="chip-btn" data-set-hour="0">Tý (0h)</button>
                    <button type="button" class="chip-btn" data-set-hour="2">Sửu (2h)</button>
                    <button type="button" class="chip-btn" data-set-hour="4">Dần (4h)</button>
                    <button type="button" class="chip-btn" data-set-hour="6">Mão (6h)</button>
                    <button type="button" class="chip-btn" data-set-hour="8">Thìn (8h)</button>
                    <button type="button" class="chip-btn" data-set-hour="10">Tỵ (10h)</button>
                    <button type="button" class="chip-btn" data-set-hour="12">Ngọ (12h)</button>
                    <button type="button" class="chip-btn" data-set-hour="14">Mùi (14h)</button>
                    <button type="button" class="chip-btn" data-set-hour="16">Thân (16h)</button>
                    <button type="button" class="chip-btn" data-set-hour="18">Dậu (18h)</button>
                    <button type="button" class="chip-btn" data-set-hour="20">Tuất (20h)</button>
                    <button type="button" class="chip-btn" data-set-hour="22">Hợi (22h)</button>
                    <button type="button" class="chip-btn chip-warn" data-set-hour="23">Dạ Tý (23h)</button>
                </div>
            </div>

            <div id="cfCalendarPreview" class="calendar-preview-box">
                Đang tính quy đổi lịch...
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="cfGroupId">Phân nhóm thư mục</label>
                    <select id="cfGroupId" name="group_id">
                        <option value="">— Chưa phân nhóm —</option>
                        <?php foreach ($groups as $g): ?>
                            <option value="<?= (int) $g['id'] ?>"><?= e($g['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cfTags">Nhãn / Tag nghiên cứu (cách nhau dấu phẩy)</label>
                    <input type="text" id="cfTags" name="tags" placeholder="VD: Doanh nhân, Tư vấn 2026, Sát Phá Tham">
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-ghost" id="btnQuickViewFromModal">
                    Xem nhanh (chưa lưu)
                </button>
                <div class="modal-footer-right">
                    <button type="button" class="btn btn-secondary" data-close-chart-modal>Hủy</button>
                    <button type="submit" class="btn btn-primary" id="cfSubmitBtn">Lưu & Lập lá số</button>
                </div>
            </div>
        </form>
    </div>
</div>
