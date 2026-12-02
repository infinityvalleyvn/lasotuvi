<?php
/**
 * Danh bạ lá số khách hàng & nghiên cứu.
 */
$mainStarsFilterList = [
    'Tử Vi', 'Thiên Cơ', 'Thái Dương', 'Vũ Khúc', 'Thiên Đồng', 'Liêm Trinh',
    'Thiên Phủ', 'Thái Âm', 'Tham Lang', 'Cự Môn', 'Thiên Tướng', 'Thiên Lương',
    'Thất Sát', 'Phá Quân', 'Vô Chính Diệu',
];
?>
<?php if (!empty($flashError)): ?>
    <div class="alert alert-error"><?= e($flashError) ?></div>
<?php endif; ?>

<div class="dashboard-layout">
    <aside class="sidebar-card">
        <div class="sidebar-section">
            <div class="sidebar-title">Phân nhóm hồ sơ</div>
            <ul class="group-list">
                <li>
                    <a href="<?= e(base_url('/')) ?>"
                       class="group-link <?= empty($filters['group_id']) && empty($filters['favorite']) ? 'active' : '' ?>">
                        <span>Tất cả lá số</span>
                    </a>
                </li>
                <li>
                    <a href="<?= e(base_url('/?favorite=1')) ?>"
                       class="group-link <?= !empty($filters['favorite']) ? 'active' : '' ?>">
                        <span>★ Đánh dấu yêu thích</span>
                    </a>
                </li>
                <?php foreach ($groups as $g): ?>
                    <li>
                        <a href="<?= e(base_url('/?group_id=' . (int) $g['id'])) ?>"
                           class="group-link <?= ((int) ($filters['group_id'] ?? 0) === (int) $g['id']) ? 'active' : '' ?>">
                            <span class="group-dot" style="background: <?= e($g['color']) ?>;"></span>
                            <span class="group-name"><?= e($g['name']) ?></span>
                            <span class="group-count"><?= (int) $g['chart_count'] ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <?php if (!empty($allTags)): ?>
            <div class="sidebar-section">
                <div class="sidebar-title">Thẻ Tag nghiên cứu</div>
                <div class="tag-cloud">
                    <?php foreach ($allTags as $tag => $count):
                        $active = (($filters['tag'] ?? '') === $tag);
                        ?>
                        <a href="<?= e(base_url($active ? '/' : ('/?tag=' . urlencode((string) $tag)))) ?>"
                           class="tag-chip <?= $active ? 'active' : '' ?>">
                            #<?= e((string) $tag) ?> <small>(<?= (int) $count ?>)</small>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </aside>

    <section class="main-content">
        <div class="toolbar-card">
            <form method="get" action="<?= e(base_url('/')) ?>" class="search-form">
                <?php if (!empty($filters['group_id'])): ?>
                    <input type="hidden" name="group_id" value="<?= (int) $filters['group_id'] ?>">
                <?php endif; ?>
                <?php if (!empty($filters['favorite'])): ?>
                    <input type="hidden" name="favorite" value="1">
                <?php endif; ?>
                <?php if (!empty($filters['tag'])): ?>
                    <input type="hidden" name="tag" value="<?= e($filters['tag']) ?>">
                <?php endif; ?>

                <input type="text" name="q" value="<?= e($filters['q'] ?? '') ?>"
                       placeholder="Tìm theo Tên, SĐT, Năm sinh, Cách cục, Tag...">
                <select name="main_star">
                    <option value="">— Lọc Chính tinh thủ Mệnh —</option>
                    <?php foreach ($mainStarsFilterList as $st): ?>
                        <option value="<?= e($st) ?>" <?= (($filters['main_star'] ?? '') === $st) ? 'selected' : '' ?>>
                            <?= e($st) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-secondary">Tìm / Lọc</button>
                <?php if (!empty($filters['q']) || !empty($filters['main_star']) || !empty($filters['tag']) || !empty($filters['group_id']) || !empty($filters['favorite'])): ?>
                    <a href="<?= e(base_url('/')) ?>" class="btn btn-ghost">Xóa lọc</a>
                <?php endif; ?>
            </form>

            <div class="toolbar-meta">
                Hiển thị <strong><?= count($charts) ?></strong> lá số
            </div>
        </div>

        <?php if (empty($charts)): ?>
            <div class="empty-state-card">
                <h3>Chưa có lá số phù hợp</h3>
                <p>Hãy bấm nút <strong>+ Lập lá số mới</strong> để thêm hồ sơ khách hàng hoặc mẫu nghiên cứu.</p>
                <button type="button" class="btn btn-primary" data-open-chart-modal>+ Lập lá số mới</button>
            </div>
        <?php else: ?>
            <div class="chart-cards-grid">
                <?php foreach ($charts as $c): ?>
                    <article class="chart-card" data-chart-id="<?= (int) $c['id'] ?>">
                        <div class="chart-card-head">
                            <div class="chart-card-title-wrap">
                                <button type="button"
                                        class="fav-btn <?= $c['is_favorite'] ? 'active' : '' ?>"
                                        data-toggle-fav="<?= (int) $c['id'] ?>"
                                        title="Đánh dấu yêu thích">
                                    <?= $c['is_favorite'] ? '★' : '☆' ?>
                                </button>
                                <a href="<?= e(base_url('/chart/' . (int) $c['id'])) ?>" class="chart-card-name">
                                    <?= e($c['full_name']) ?>
                                </a>
                            </div>
                            <span class="gender-badge <?= $c['gender'] === 'M' ? 'male' : 'female' ?>">
                                <?= $c['gender'] === 'M' ? 'Nam' : 'Nữ' ?>
                            </span>
                        </div>

                        <div class="chart-card-info">
                            <div>
                                <strong>Sinh:</strong>
                                <?= sprintf('%02d/%02d/%04d', $c['birth_day'], $c['birth_month'], $c['birth_year']) ?>
                                <?= sprintf('%02d:%02d', $c['birth_hour'], $c['birth_minute']) ?>
                                (<?= $c['calendar_type'] === 'lunar' ? 'ÂL' : 'DL' ?>)
                            </div>
                            <div><strong>Mệnh:</strong> <?= e($c['menh_main_stars']) ?></div>
                            <div><strong>Bản mệnh:</strong> <?= e($c['nap_am']) ?> · <?= e($c['cuc_name']) ?></div>
                            <?php if ($c['phone'] !== ''): ?>
                                <div><strong>SĐT:</strong> <?= e($c['phone']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="chart-card-badges">
                            <?php if (!empty($c['group_name'])): ?>
                                <span class="badge-group" style="border-color: <?= e($c['group_color'] ?: '#8b4513') ?>; color: <?= e($c['group_color'] ?: '#8b4513') ?>;">
                                    <?= e($c['group_name']) ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($c['share_enabled']): ?>
                                <span class="badge-share">Đang chia sẻ</span>
                            <?php endif; ?>
                            <?php foreach (array_slice($c['tags'], 0, 3) as $t): ?>
                                <span class="badge-tag">#<?= e($t) ?></span>
                            <?php endforeach; ?>
                        </div>

                        <div class="chart-card-actions">
                            <a href="<?= e(base_url('/chart/' . (int) $c['id'])) ?>" class="btn btn-primary btn-sm">
                                Mở lá số
                            </a>
                            <button type="button" class="btn btn-ghost btn-sm"
                                    data-edit-chart='<?= e(json_encode([
                                        'id' => $c['id'],
                                        'full_name' => $c['full_name'],
                                        'phone' => $c['phone'],
                                        'gender' => $c['gender'],
                                        'calendar_type' => $c['calendar_type'],
                                        'birth_year' => $c['birth_year'],
                                        'birth_month' => $c['birth_month'],
                                        'birth_day' => $c['birth_day'],
                                        'birth_hour' => $c['birth_hour'],
                                        'birth_minute' => $c['birth_minute'],
                                        'lunar_is_leap' => $c['lunar_is_leap'],
                                        'group_id' => $c['group_id'],
                                        'tags' => implode(', ', $c['tags']),
                                        'default_view_year' => $c['default_view_year'],
                                    ], JSON_UNESCAPED_UNICODE)) ?>'>
                                Sửa
                            </button>
                            <button type="button" class="btn btn-danger-ghost btn-sm"
                                    data-delete-chart="<?= (int) $c['id'] ?>"
                                    data-chart-name="<?= e($c['full_name']) ?>">
                                Xóa
                            </button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require SRC_ROOT . '/Views/partials/chart_form_modal.php'; ?>
