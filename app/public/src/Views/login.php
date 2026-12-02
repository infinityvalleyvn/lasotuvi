<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập — <?= e($settings['brand_name'] ?? 'Lá Số Tử Vi Tân Biên') ?></title>
    <link rel="stylesheet" href="<?= e(base_url('/assets/css/app.css')) ?>">
</head>
<body class="login-body">
<div class="login-card">
    <div class="login-header">
        <div class="login-emblem">☯</div>
        <h1><?= e($settings['brand_name'] ?? 'Tử Vi Đẩu Số Tân Biên') ?></h1>
        <p><?= e($settings['brand_subtitle'] ?? 'Sổ Lá Số Chuyên Nghiệp & Nghiệm Lý') ?></p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= e(base_url('/login')) ?>" class="stack-form">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-group">
            <label for="username">Tên đăng nhập</label>
            <input type="text" id="username" name="username" value="admin" required autofocus autocomplete="username">
        </div>
        <div class="form-group">
            <label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Nhập mật khẩu quản trị">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Đăng nhập hệ thống</button>
    </form>

    <div class="login-hint">
        Mặc định ban đầu: tài khoản <code>admin</code> / mật khẩu <code>admin123</code>.<br>
        Vui lòng đổi mật khẩu trong mục <strong>Cài đặt</strong> sau khi vào hệ thống.
    </div>
</div>
</body>
</html>
