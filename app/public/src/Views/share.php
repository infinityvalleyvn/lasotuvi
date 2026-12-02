<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $chartRecord ? (e($chartRecord['full_name']) . ' — Lá Số Tử Vi') : 'Không tìm thấy lá số chia sẻ' ?>
    </title>
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/laso.css')) ?>">
</head>
<body class="share-body">
<header class="app-header share-header no-print">
    <div class="header-inner">
        <div class="brand-link">
            <span class="brand-emblem">☯</span>
            <span>
                <strong><?= e($settings['brand_name'] ?? 'Tử Vi Đẩu Số Tân Biên') ?></strong>
                <small>Bản chia sẻ lá số chỉ đọc</small>
            </span>
        </div>

        <?php if ($chartRecord): ?>
            <div class="header-actions">
                <form method="get" class="year-switcher">
                    <input type="number" name="year" value="<?= (int) $viewYear ?>" min="1900" max="2100">
                    <button type="submit" class="btn btn-secondary btn-sm">Xem năm</button>
                </form>
                <label class="toggle-chip">
                    <input type="checkbox" id="toggleLuuStars" checked>
                    <span>Sao Lưu</span>
                </label>
                <button type="button" class="btn btn-secondary btn-sm" id="btnToggleBoardTheme">
                    Đổi nền
                </button>
                <button type="button" class="btn btn-primary btn-sm" id="btnExportPng"
                        data-export-name="<?= e(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $chartRecord['full_name']) . '-' . $viewYear) ?>">
                    ⬇ Tải ảnh PNG
                </button>
                <button type="button" class="btn btn-secondary btn-sm" id="btnPrintA4">
                    🖨 In A4
                </button>
            </div>
        <?php endif; ?>
    </div>
</header>

<main class="share-main">
    <?php if (!$chartRecord): ?>
        <div class="empty-state-card" style="max-width:560px;margin:48px auto;">
            <h2>Liên kết không tồn tại hoặc đã tắt chia sẻ</h2>
            <p>Vui lòng liên hệ người lập lá số để được cấp lại đường dẫn mới.</p>
        </div>
    <?php else: ?>
        <div class="share-container">
            <div id="boardContainer">
                <?php
                $isShareView = true;
                require SRC_ROOT . '/Views/partials/laso_board.php';
                ?>
            </div>

            <?php if (!empty($chartRecord['share_include_summary']) && trim((string) $chartRecord['client_summary']) !== ''): ?>
                <section class="share-summary-card no-print">
                    <h3>📜 Lời luận giải dành cho đương số</h3>
                    <div class="share-summary-body"><?= nl2br(e($chartRecord['client_summary'])) ?></div>
                </section>
            <?php endif; ?>
        </div>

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
    <?php endif; ?>
</main>

<div id="toastContainer" class="toast-container no-print"></div>

<?php if ($chartRecord): ?>
<script>
    window.APP_CONFIG = {
        baseUrl: <?= json_encode(base_url('/'), JSON_UNESCAPED_SLASHES) ?>,
        csrfToken: '',
        defaultTheme: <?= json_encode($settings['default_theme'] ?? 'paper', JSON_UNESCAPED_UNICODE) ?>
    };
    window.STAR_CATALOG = <?= json_encode($starCatalog, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= e(base_url('/assets/js/vendor/html2canvas.min.js')) ?>"></script>
<script src="<?= e(base_url('/assets/js/laso.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
