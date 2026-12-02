<?php
/**
 * Trang Cài đặt Admin:
 * - Cấu hình Thương hiệu & Giao diện mặc định
 * - Google Gemini API Key & Model
 * - Quản lý Nhóm thư mục
 * - Đổi mật khẩu Admin
 * - Sao lưu & Khôi phục JSON
 */
?>
<div class="settings-grid">
    <!-- 1. Google Gemini AI & Thương hiệu -->
    <section class="settings-card">
        <h3>✨ Trợ Lý AI Google Gemini & Thương hiệu</h3>
        <form id="settingsGeneralForm" class="stack-form">
            <div class="form-group">
                <label for="stBrandName">Tên hiệu / Tiêu đề Thiên bàn</label>
                <input type="text" id="stBrandName" value="<?= e($settings['brand_name'] ?? 'Tử Vi Đẩu Số Tân Biên') ?>">
            </div>
            <div class="form-group">
                <label for="stBrandSubtitle">Mô tả ngắn</label>
                <input type="text" id="stBrandSubtitle" value="<?= e($settings['brand_subtitle'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="stDefaultTheme">Nền bàn lá số mặc định</label>
                <select id="stDefaultTheme">
                    <option value="paper" <?= ($settings['default_theme'] ?? 'paper') === 'paper' ? 'selected' : '' ?>>
                        Giấy cổ điển (Kem ấm)
                    </option>
                    <option value="light" <?= ($settings['default_theme'] ?? 'paper') === 'light' ? 'selected' : '' ?>>
                        Trắng sáng hiện đại
                    </option>
                </select>
            </div>
            <div class="form-group">
                <label for="stGeminiKey">Google Gemini API Key</label>
                <input type="password" id="stGeminiKey" value="<?= e($settings['gemini_api_key'] ?? '') ?>"
                       placeholder="AIza...">
                <small class="lbl-hint">Lấy miễn phí hoặc trả phí tại Google AI Studio (aistudio.google.com).</small>
            </div>
            <div class="form-group">
                <label for="stGeminiModel">Model Gemini mặc định</label>
                <select id="stGeminiModel">
                    <?php
                    $currModel = $settings['gemini_model'] ?? 'gemini-2.5-flash';
                    $models = [
                        'gemini-2.5-flash' => 'gemini-2.5-flash (Nhanh, chuẩn xác - Khuyên dùng)',
                        'gemini-2.5-pro' => 'gemini-2.5-pro (Phân tích chuyên sâu)',
                        'gemini-2.0-flash' => 'gemini-2.0-flash (Ổn định)',
                    ];
                    foreach ($models as $val => $lbl):
                        ?>
                        <option value="<?= e($val) ?>" <?= $currModel === $val ? 'selected' : '' ?>><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Lưu cấu hình</button>
        </form>
    </section>

    <!-- 2. Đổi mật khẩu Admin -->
    <section class="settings-card">
        <h3>🔐 Bảo mật tài khoản Admin</h3>
        <form id="settingsPasswordForm" class="stack-form">
            <div class="form-group">
                <label for="pwCurrent">Mật khẩu hiện tại</label>
                <input type="password" id="pwCurrent" required>
            </div>
            <div class="form-group">
                <label for="pwNew">Mật khẩu mới (tối thiểu 6 ký tự)</label>
                <input type="password" id="pwNew" required minlength="6">
            </div>
            <div class="form-group">
                <label for="pwConfirm">Nhập lại mật khẩu mới</label>
                <input type="password" id="pwConfirm" required minlength="6">
            </div>
            <button type="submit" class="btn btn-secondary">Cập nhật mật khẩu</button>
        </form>

        <hr class="divider">

        <h3>💾 Sao lưu & Khôi phục dữ liệu</h3>
        <p class="muted-text">Xuất toàn bộ danh bạ lá số, nhóm, ghi chú và liên kết gia đình ra file JSON hoặc khôi phục lại.</p>
        <div class="backup-actions">
            <a href="<?= e(base_url('/api/backup/export')) ?>" class="btn btn-primary btn-sm">
                ⬇ Tải file sao lưu JSON
            </a>
            <label class="btn btn-secondary btn-sm file-upload-btn">
                ⬆ Nhập từ file JSON
                <input type="file" id="importBackupInput" accept=".json,application/json" hidden>
            </label>
        </div>
    </section>

    <!-- 3. Quản lý nhóm thư mục -->
    <section class="settings-card settings-card-wide">
        <h3>📁 Quản lý Nhóm thư mục danh bạ</h3>
        <div class="groups-manager">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Màu</th>
                        <th>Tên nhóm</th>
                        <th>Số lá số</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="groupsTableBody">
                    <?php foreach ($groups as $g): ?>
                        <tr data-group-id="<?= (int) $g['id'] ?>">
                            <td>
                                <input type="color" class="js-group-color" value="<?= e($g['color']) ?>">
                            </td>
                            <td>
                                <input type="text" class="js-group-name" value="<?= e($g['name']) ?>">
                            </td>
                            <td><?= (int) $g['chart_count'] ?></td>
                            <td>
                                <button type="button" class="btn btn-secondary btn-sm js-save-group">Lưu</button>
                                <button type="button" class="btn btn-danger-ghost btn-sm js-delete-group">Xóa</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <form id="createGroupForm" class="inline-create-group">
                <input type="color" id="newGroupColor" value="#9a3412" title="Chọn màu nhóm">
                <input type="text" id="newGroupName" placeholder="Tên nhóm mới (VD: Khách VIP, Đại gia...)" required>
                <button type="submit" class="btn btn-primary btn-sm">+ Thêm nhóm</button>
            </form>
        </div>
    </section>
</div>
