<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? ($settings['brand_name'] ?? 'Lá Số Tử Vi Tân Biên')) ?></title>
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/app.css')) ?>">
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/laso.css')) ?>">
</head>
<body>
<header class="app-header no-print">
    <div class="header-inner">
        <a href="<?= e(base_url('/')) ?>" class="brand-link">
            <span class="brand-emblem">☯</span>
            <span>
                <strong><?= e($settings['brand_name'] ?? 'Tử Vi Đẩu Số Tân Biên') ?></strong>
                <small><?= e($settings['brand_subtitle'] ?? 'Sổ Lá Số Chuyên Nghiệp & Nghiệm Lý') ?></small>
            </span>
        </a>

        <nav class="main-nav">
            <a href="<?= e(base_url('/')) ?>" class="nav-item <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                Danh bạ lá số
            </a>
            <a href="<?= e(base_url('/quick')) ?>" class="nav-item <?= ($activeNav ?? '') === 'quick' ? 'active' : '' ?>">
                Xem nhanh
            </a>
            <a href="<?= e(base_url('/settings')) ?>" class="nav-item <?= ($activeNav ?? '') === 'settings' ? 'active' : '' ?>">
                Cài đặt & Sao lưu
            </a>
        </nav>

        <div class="header-actions">
            <button type="button" class="btn btn-primary btn-sm" data-open-chart-modal>
                + Lập lá số mới
            </button>
            <form method="post" action="<?= e(base_url('/logout')) ?>" class="inline-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <button type="submit" class="btn btn-ghost btn-sm" title="Đăng xuất (<?= e(\App\Auth::username()) ?>)">
                    Đăng xuất
                </button>
            </form>
        </div>
    </div>
</header>

<main class="app-main">
    <?= $content ?>
</main>

<div id="toastContainer" class="toast-container no-print"></div>

<script>
    window.APP_CONFIG = {
        baseUrl: <?= json_encode(base_url('/'), JSON_UNESCAPED_SLASHES) ?>,
        csrfToken: <?= json_encode(csrf_token(), JSON_UNESCAPED_UNICODE) ?>,
        defaultTheme: <?= json_encode($settings['default_theme'] ?? 'paper', JSON_UNESCAPED_UNICODE) ?>
    };
</script>
<script src="<?= e(base_url('/assets/js/vendor/html2canvas.min.js')) ?>"></script>
<script src="<?= e(base_url('/assets/js/app.js')) ?>"></script>
<?php if (!empty($starCatalog)): ?>
<script>
    window.STAR_CATALOG = <?= json_encode($starCatalog, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= e(base_url('/assets/js/laso.js')) ?>"></script>
<script src="<?= e(base_url('/assets/js/gemini.js')) ?>"></script>
<?php endif; ?>
</body>
</html>
