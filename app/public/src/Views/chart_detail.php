<?php
/**
 * Không gian làm việc Chi tiết Lá Số:
 * - Thanh điều khiển Năm xem hạn, Bật/Tắt Sao Lưu, Giao diện Giấy/Trắng, Tải PNG, In A4
 * - Bàn Lá Số 12 cung (hỗ trợ SVG Tam phương Tứ chính & Tra cứu sao)
 * - Panel bên phải: Sổ ghi chú (tách Lời luận giải gửi khách vs Ghi chú nghiệm lý mật + Năm), Trợ lý AI Gemini, Liên kết người thân & Chia sẻ.
 */
$m = $chartData['meta'];
$chartId = $chartRecord ? (int) $chartRecord['id'] : 0;
$shareUrl = ($chartRecord && !empty($chartRecord['share_token'])) ? full_url('/share/' . $chartRecord['share_token']) : '';
$currentYearNote = $chartRecord ? ($chartRecord['year_notes'][(string) $viewYear] ?? '') : '';
?>
<div class="workspace-topbar no-print">
    <div class="topbar-left">
        <a href="<?= e(base_url('/')) ?>" class="btn btn-ghost btn-sm">← Danh bạ</a>
        <div class="topbar-title-group">
            <h2><?= e($m['full_name']) ?></h2>
            <span class="topbar-sub">
                <?= e($m['am_duong_label']) ?> · <?= e($m['cuc_name']) ?> · <?= e($m['nap_am']) ?>
            </span>
        </div>
        <?php if ($isQuickMode): ?>
            <span class="badge-quick">Chế độ Xem nhanh (Chưa lưu)</span>
        <?php endif; ?>
    </div>

    <div class="topbar-controls">
        <div class="year-switcher">
            <button type="button" class="btn btn-secondary btn-sm" id="btnPrevYear" title="Lùi 1 năm">◀</button>
            <label for="inputViewYear" class="sr-only">Năm xem hạn</label>
            <input type="number" id="inputViewYear" value="<?= (int) $viewYear ?>" min="1900" max="2100">
            <button type="button" class="btn btn-secondary btn-sm" id="btnNextYear" title="Tiến 1 năm">▶</button>
            <button type="button" class="btn btn-secondary btn-sm" id="btnApplyYear">Xem hạn</button>
        </div>

        <label class="toggle-chip" title="Bật/Tắt 9 Sao Lưu và 4 Lưu Tứ Hóa">
            <input type="checkbox" id="toggleLuuStars" checked>
            <span>Sao Lưu & Lưu Tứ Hóa</span>
        </label>

        <button type="button" class="btn btn-secondary btn-sm" id="btnToggleBoardTheme">
            Nền: <span id="boardThemeLabel"><?= ($settings['default_theme'] ?? 'paper') === 'light' ? 'Trắng sáng' : 'Giấy cổ điển' ?></span>
        </button>

        <button type="button" class="btn btn-secondary btn-sm" id="btnClearLines" style="display:none;">
            Bỏ chọn cung
        </button>

        <button type="button" class="btn btn-primary btn-sm" id="btnExportPng"
                data-export-name="<?= e(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $m['full_name']) . '-' . $viewYear) ?>">
            ⬇ Tải ảnh PNG
        </button>
        <button type="button" class="btn btn-secondary btn-sm" id="btnPrintA4">
            🖨 In A4
        </button>

        <?php if ($isQuickMode): ?>
            <button type="button" class="btn btn-primary btn-sm" id="btnSaveQuickChart"
                    data-quick-payload='<?= e(json_encode($quickInput, JSON_UNESCAPED_UNICODE)) ?>'>
                💾 Lưu vào danh bạ
            </button>
        <?php else: ?>
            <button type="button" class="btn btn-ghost btn-sm"
                    data-edit-chart='<?= e(json_encode([
                        'id' => $chartRecord['id'],
                        'full_name' => $chartRecord['full_name'],
                        'phone' => $chartRecord['phone'],
                        'gender' => $chartRecord['gender'],
                        'calendar_type' => $chartRecord['calendar_type'],
                        'birth_year' => $chartRecord['birth_year'],
                        'birth_month' => $chartRecord['birth_month'],
                        'birth_day' => $chartRecord['birth_day'],
                        'birth_hour' => $chartRecord['birth_hour'],
                        'birth_minute' => $chartRecord['birth_minute'],
                        'lunar_is_leap' => $chartRecord['lunar_is_leap'],
                        'group_id' => $chartRecord['group_id'],
                        'tags' => implode(', ', $chartRecord['tags']),
                        'default_view_year' => $chartRecord['default_view_year'],
                    ], JSON_UNESCAPED_UNICODE)) ?>'>
                ✎ Sửa thông tin
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="workspace-grid" id="chartWorkspace"
     data-chart-id="<?= $chartId ?>"
     data-is-quick="<?= $isQuickMode ? '1' : '0' ?>"
     data-view-year="<?= (int) $viewYear ?>">

    <!-- Cột trái: Bàn Lá Số 12 Cung -->
    <div class="workspace-board-col">
        <div id="boardContainer">
            <?php require SRC_ROOT . '/Views/partials/laso_board.php'; ?>
        </div>
    </div>

    <!-- Cột phải: Ghi chú, AI Gemini, Liên kết người thân & Chia sẻ -->
    <aside class="workspace-side-col no-print">
        <div class="side-tabs">
            <button type="button" class="side-tab active" data-tab="notes">Sổ Ghi Chú</button>
            <button type="button" class="side-tab" data-tab="gemini">Trợ Lý AI</button>
            <button type="button" class="side-tab" data-tab="family">Người Thân & Chia Sẻ</button>
        </div>

        <!-- TAB 1: SỔ GHI CHÚ -->
        <div class="side-panel active" id="tabPanel-notes">
            <?php if ($isQuickMode): ?>
                <div class="info-box">
                    Bạn đang ở chế độ <strong>Xem nhanh</strong>. Hãy bấm <strong>Lưu vào danh bạ</strong> ở trên để lưu lại ghi chú luận giải và bật chia sẻ cho khách hàng.
                </div>
            <?php else: ?>
                <form id="notesForm" class="stack-form">
                    <div class="form-group">
                        <label for="clientSummaryInput">
                            Lời luận giải gửi khách
                            <small class="lbl-hint">(Có thể hiển thị trên link chia sẻ nếu bật tùy chọn)</small>
                        </label>
                        <textarea id="clientSummaryInput" rows="6"
                                  placeholder="Viết tóm tắt luận giải gửi cho đương số..."><?= e($chartRecord['client_summary']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="privateNotesInput">
                            🔒 Ghi chú nghiệm lý mật của Admin
                            <small class="lbl-hint">(Tuyệt đối không hiển thị ở link chia sẻ)</small>
                        </label>
                        <textarea id="privateNotesInput" rows="5"
                                  placeholder="Ghi chú riêng tư, dữ kiện đời thực, cách cục cần đối chứng..."><?= e($chartRecord['private_notes']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="yearNoteInput">
                            🔒 Nghiệm lý riêng năm <strong id="yearNoteLabel"><?= (int) $viewYear ?></strong>
                        </label>
                        <textarea id="yearNoteInput" rows="3"
                                  placeholder="Ghi chú sự kiện / lưu ý riêng trong năm xem hạn này..."><?= e($currentYearNote) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="chartTagsInput">Nhãn / Tag nghiên cứu (cách nhau dấu phẩy)</label>
                        <input type="text" id="chartTagsInput" value="<?= e(implode(', ', $chartRecord['tags'])) ?>"
                               placeholder="VD: Cách cục đẹp, Nghiệm lý 2026">
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="btnSaveNotes">
                        💾 Lưu Sổ Ghi Chú
                    </button>
                </form>

                <?php if (!empty($chartRecord['year_notes'])): ?>
                    <div class="year-notes-history">
                        <div class="sub-heading">Các năm đã có ghi chú:</div>
                        <div class="year-chips">
                            <?php foreach ($chartRecord['year_notes'] as $yr => $txt): ?>
                                <button type="button" class="chip-btn js-jump-year" data-year="<?= (int) $yr ?>">
                                    Năm <?= (int) $yr ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <!-- TAB 2: TRỢ LÝ AI GOOGLE GEMINI -->
        <div class="side-panel" id="tabPanel-gemini">
            <?php if (empty($settings['gemini_api_key'])): ?>
                <div class="alert alert-warn">
                    Chưa nhập <strong>Google Gemini API Key</strong>. Vui lòng vào
                    <a href="<?= e(base_url('/settings')) ?>">Cài đặt</a> để thêm API Key trước khi sử dụng.
                </div>
            <?php endif; ?>

            <div class="gemini-presets">
                <div class="sub-heading">Phân tích nhanh bằng Gemini (<?= e($settings['gemini_model'] ?? 'gemini-2.5-flash') ?>):</div>
                <div class="preset-btn-grid">
                    <button type="button" class="btn btn-secondary btn-sm js-gemini-preset" data-preset="overview">
                        Tổng quan Mệnh - Thân
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm js-gemini-preset" data-preset="year_forecast">
                        Luận hạn năm <span class="js-sync-year"><?= (int) $viewYear ?></span>
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm js-gemini-preset" data-preset="career_wealth">
                        Công danh & Tài lộc
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm js-gemini-preset" data-preset="love_family">
                        Tình duyên & Gia đạo
                    </button>
                    <button type="button" class="btn btn-primary btn-sm js-gemini-preset" data-preset="client_draft" style="grid-column: span 2;">
                        ✨ Soạn nháp "Lời luận giải gửi khách"
                    </button>
                </div>
            </div>

            <div class="form-group" style="margin-top: 10px;">
                <label for="geminiCustomPrompt">Hoặc đặt câu hỏi tự do về lá số này:</label>
                <div class="inline-ask">
                    <textarea id="geminiCustomPrompt" rows="2" placeholder="VD: Năm nay có nên đổi việc hoặc mua nhà không?"></textarea>
                    <button type="button" class="btn btn-primary btn-sm" id="btnGeminiAsk">Hỏi AI</button>
                </div>
            </div>

            <div id="geminiLoading" class="gemini-loading hidden">
                <span class="spinner"></span> Đang gửi dữ liệu 12 cung tới Google Gemini phân tích...
            </div>
            <div id="geminiError" class="alert alert-error hidden"></div>

            <div id="geminiResultBox" class="gemini-result-box hidden">
                <div class="gemini-result-head">
                    <strong>Kết quả phân tích AI</strong>
                    <?php if (!$isQuickMode): ?>
                        <div class="gemini-insert-actions">
                            <button type="button" class="chip-btn" id="btnInsertToClient">
                                + Chèn vào Lời gửi khách
                            </button>
                            <button type="button" class="chip-btn" id="btnInsertToPrivate">
                                + Chèn vào Ghi chú mật
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
                <div id="geminiResultContent" class="gemini-result-content"></div>
            </div>
        </div>

        <!-- TAB 3: NGƯỜI THÂN & CHIA SẺ -->
        <div class="side-panel" id="tabPanel-family">
            <?php if ($isQuickMode): ?>
                <div class="info-box">
                    Hãy lưu lá số vào danh bạ để liên kết lá số người thân và tạo link chia sẻ cho khách hàng.
                </div>
            <?php else: ?>
                <div class="sub-section">
                    <div class="sub-heading">🔗 Chia sẻ lá số chỉ đọc gửi khách</div>
                    <div class="stack-form">
                        <label class="checkbox-label">
                            <input type="checkbox" id="shareEnabledCheck" <?= $chartRecord['share_enabled'] ? 'checked' : '' ?>>
                            <span>Bật link chia sẻ công khai cho lá số này</span>
                        </label>
                        <label class="checkbox-label">
                            <input type="checkbox" id="shareIncludeSummaryCheck" <?= $chartRecord['share_include_summary'] ? 'checked' : '' ?>>
                            <span>Hiển thị mục "Lời luận giải gửi khách" trên trang chia sẻ</span>
                        </label>
                        <div class="share-url-row <?= $chartRecord['share_enabled'] ? '' : 'hidden' ?>" id="shareUrlBox">
                            <input type="text" id="shareUrlInput" readonly value="<?= e($shareUrl) ?>">
                            <button type="button" class="btn btn-secondary btn-sm" id="btnCopyShareUrl">Copy</button>
                            <a href="<?= e($shareUrl ?: '#') ?>" target="_blank" class="btn btn-ghost btn-sm" id="btnOpenShareUrl">Mở</a>
                        </div>
                        <div class="share-btn-row">
                            <button type="button" class="btn btn-primary btn-sm" id="btnSaveShareSettings">Cập nhật chia sẻ</button>
                            <button type="button" class="btn btn-ghost btn-sm" id="btnRegenerateShareToken">Đổi link mới</button>
                        </div>
                    </div>
                </div>

                <hr class="divider">

                <div class="sub-section">
                    <div class="sub-heading">👨‍👩‍👧‍👦 Liên kết lá số người thân</div>
                    <ul id="relationsList" class="relations-list">
                        <?php if (empty($relations)): ?>
                            <li class="muted-text">Chưa có liên kết người thân nào.</li>
                        <?php else: ?>
                            <?php foreach ($relations as $rel): ?>
                                <li class="relation-item">
                                    <div>
                                        <span class="rel-badge"><?= e($rel['relation_type']) ?></span>
                                        <a href="<?= e(base_url('/chart/' . (int) $rel['id'])) ?>" class="rel-link">
                                            <strong><?= e($rel['full_name']) ?></strong>
                                        </a>
                                        <div class="rel-sub">
                                            <?= (int) $rel['birth_year'] ?> · <?= e($rel['menh_main_stars']) ?>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-danger-ghost btn-sm js-remove-relation"
                                            data-related-id="<?= (int) $rel['id'] ?>" title="Gỡ liên kết">
                                        ×
                                    </button>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>

                    <form id="addRelationForm" class="stack-form" style="margin-top: 10px;">
                        <div class="form-group">
                            <label for="relTargetChart">Chọn lá số cần liên kết</label>
                            <select id="relTargetChart" required>
                                <option value="">— Chọn đương số trong danh bạ —</option>
                                <?php foreach ($allCharts as $other):
                                    if ((int) $other['id'] === $chartId) {
                                        continue;
                                    }
                                    ?>
                                    <option value="<?= (int) $other['id'] ?>">
                                        <?= e($other['full_name']) ?> (<?= (int) $other['birth_year'] ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="relTypeSelect">Quan hệ</label>
                                <select id="relTypeSelect">
                                    <?php foreach (\App\Services\ChartRepository::RELATION_TYPES as $rType => $rev): ?>
                                        <option value="<?= e($rType) ?>"><?= e($rType) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="relNoteInput">Ghi chú ngắn</label>
                                <input type="text" id="relNoteInput" placeholder="VD: Vợ cả / Con trai">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-secondary btn-sm">+ Thêm liên kết hai chiều</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    </aside>
</div>

<!-- Popup Tra Cứu Nhanh Sao -->
<div id="starPopover" class="star-popover hidden no-print" role="dialog" aria-hidden="true">
    <div class="star-popover-head">
        <div>
            <strong id="spName"></strong>
            <span id="spBrightness" class="sp-br"></span>
        </div>
        <button type="button" class="modal-close" id="spClose">&times;</button>
    </div>
    <div class="star-popover-meta">
        <span>Ngũ hành: <strong id="spElement"></strong></span> ·
        <span id="spNature"></span>
    </div>
    <p id="spMeaning" class="star-popover-body"></p>
</div>

<?php require SRC_ROOT . '/Views/partials/chart_form_modal.php'; ?>
