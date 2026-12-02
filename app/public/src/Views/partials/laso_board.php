<?php
/**
 * Component Bàn Lá Số 12 cung 4x4 chuẩn Việt Nam.
 * Biến đầu vào: $chartData, $settings, $isShareView (optional)
 */
$m = $chartData['meta'];
$palaces = $chartData['palaces'];
$themeClass = (($settings['default_theme'] ?? 'paper') === 'light') ? 'theme-light' : 'theme-paper';
$menhElementSlug = match ($m['nap_am_element'] ?? '') {
    'Hỏa' => 'hoa',
    'Thủy' => 'thuy',
    'Mộc' => 'moc',
    'Thổ' => 'tho',
    'Kim' => 'kim',
    default => 'hoa',
};

// Map vị trí grid (row, col) cho 12 cung Địa bàn
$gridCoords = [
    5  => ['r' => 1, 'c' => 1], // Tỵ
    6  => ['r' => 1, 'c' => 2], // Ngọ
    7  => ['r' => 1, 'c' => 3], // Mùi
    8  => ['r' => 1, 'c' => 4], // Thân
    4  => ['r' => 2, 'c' => 1], // Thìn
    9  => ['r' => 2, 'c' => 4], // Dậu
    3  => ['r' => 3, 'c' => 1], // Mão
    10 => ['r' => 3, 'c' => 4], // Tuất
    2  => ['r' => 4, 'c' => 1], // Dần
    1  => ['r' => 4, 'c' => 2], // Sửu
    0  => ['r' => 4, 'c' => 3], // Tý
    11 => ['r' => 4, 'c' => 4], // Hợi
];

// Ánh xạ cặp cung Tuần/Triệt -> ô cung neo và class định vị trên đúng vạch ranh giới chung giữa 2 cung
$tuanPair = $m['tuan'];
sort($tuanPair);
$trietPair = $m['triet'];
sort($trietPair);

$boundaryAnchors = [
    '4-5'   => ['pair' => [4, 5],   'host_branch' => 5,  'pos_class' => 'pos-bottom-center'], // Thìn - Tỵ
    '6-7'   => ['pair' => [6, 7],   'host_branch' => 6,  'pos_class' => 'pos-bottom-right'],  // Ngọ - Mùi
    '8-9'   => ['pair' => [8, 9],   'host_branch' => 8,  'pos_class' => 'pos-bottom-center'], // Thân - Dậu
    '2-3'   => ['pair' => [2, 3],   'host_branch' => 3,  'pos_class' => 'pos-bottom-center'], // Dần - Mão
    '0-1'   => ['pair' => [0, 1],   'host_branch' => 1,  'pos_class' => 'pos-top-right'],     // Tý - Sửu
    '10-11' => ['pair' => [10, 11], 'host_branch' => 10, 'pos_class' => 'pos-bottom-center'], // Tuất - Hợi
];

$markersByHostBranch = [];
foreach ($boundaryAnchors as $spec) {
    $pair = $spec['pair'];
    $hasTuan = ($pair === $tuanPair);
    $hasTriet = ($pair === $trietPair);
    if (!$hasTuan && !$hasTriet) {
        continue;
    }
    $text = ($hasTuan && $hasTriet) ? 'TUẦN - TRIỆT' : ($hasTuan ? 'TUẦN' : 'TRIỆT');
    $starLookupName = ($hasTuan && $hasTriet) ? 'Tuần - Triệt' : ($hasTuan ? 'Tuần' : 'Triệt');
    $cls = ($hasTuan && $hasTriet) ? 'tuan-triet-both' : ($hasTuan ? 'tuan-badge' : 'triet-badge');
    $markersByHostBranch[$spec['host_branch']][] = [
        'text' => $text,
        'star_name' => $starLookupName,
        'cls' => $cls . ' ' . $spec['pos_class'],
        'b1' => $pair[0],
        'b2' => $pair[1],
    ];
}

$renderStar = static function (array $star, bool $isMain = false, bool $isLuu = false): string {
    $cls = ['star-item', $star['element_class']];
    if ($isMain) {
        $cls[] = 'star-main';
    }
    if ($isLuu) {
        $cls[] = 'star-luu';
    }
    if (in_array($star['name'], ['Hóa Lộc', 'Hóa Quyền', 'Hóa Khoa', 'Hóa Kỵ'], true)) {
        $cls[] = 'star-tuhoa';
        if ($star['name'] === 'Hóa Kỵ') {
            $cls[] = 'star-ky';
        }
    }
    $label = $isMain ? mb_strtoupper($star['name'], 'UTF-8') : $star['name'];
    $br = $star['brightness'] !== '' ? ' <span class="star-br">(' . e($star['brightness']) . ')</span>' : '';
    return '<button type="button" class="' . e(implode(' ', $cls)) . '" data-star-name="' . e($star['name'])
        . '" data-star-br="' . e($star['brightness']) . '">' . e($label) . $br . '</button>';
};
?>
<div id="lasoBoardWrap" class="laso-board-wrap <?= e($themeClass) ?>">
    <div id="lasoBoard" class="laso-board menh-<?= e($menhElementSlug) ?>"
         data-menh-element="<?= e($menhElementSlug) ?>"
         data-menh-pos="<?= (int) $m['menh_pos'] ?>"
         data-than-pos="<?= (int) $m['than_pos'] ?>"
         data-thang1-pos="<?= (int) $m['thang1_pos'] ?>"
         data-view-year="<?= (int) $m['view_year'] ?>"
         data-view-month="<?= (int) $m['view_month'] ?>"
         data-view-day="<?= (int) $m['view_day'] ?>"
         data-share-token="<?= e($shareToken ?? '') ?>">

        <!-- Hình nền Trống Đồng Đông Sơn dưới toàn bộ lá số -->
        <div class="laso-drum-bg" aria-hidden="true">
            <img src="<?= e(base_url('/assets/img/trong-dong.png')) ?>" alt="">
        </div>

        <!-- SVG Overlay vẽ tia Tam phương Tứ chính & Nhị hợp -->
        <svg id="lasoLinesSvg" class="laso-lines-svg" aria-hidden="true"></svg>

        <!-- 12 Cung -->
        <?php foreach ($gridCoords as $b => $coord):
            $p = $palaces[$b];
            $classes = ['palace-cell'];
            if ($p['is_menh']) {
                $classes[] = 'is-menh';
            }
            if ($p['is_than']) {
                $classes[] = 'is-than';
            }
            if ($p['is_current_dai_van']) {
                $classes[] = 'is-current-dv';
            }
            if ($p['is_tieu_han']) {
                $classes[] = 'is-tieu-han';
            }
            ?>
            <section class="<?= e(implode(' ', $classes)) ?>"
                     data-branch="<?= $b ?>"
                     data-palace-name="<?= e($p['name']) ?>"
                     data-branch-name="<?= e($p['branch_name']) ?>"
                     style="grid-row: <?= $coord['r'] ?>; grid-column: <?= $coord['c'] ?>;">
                <header class="palace-head">
                    <span class="palace-stem-branch"><?= e($p['stem_branch']) ?></span>
                    <span class="palace-title">
                        <?= e($p['name']) ?>
                        <?php if ($p['is_than']): ?>
                            <span class="badge-than">&lt;THÂN&gt;</span>
                        <?php endif; ?>
                    </span>
                    <span class="palace-dv" title="Đại vận khởi từ <?= (int) $p['dai_van'] ?> tuổi">
                        <?= (int) $p['dai_van'] ?>
                    </span>
                </header>

                <div class="palace-main-stars">
                    <?php if (!empty($p['main_stars'])): ?>
                        <?php foreach ($p['main_stars'] as $st): ?>
                            <?= $renderStar($st, true, false) ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <div class="palace-minor-grid">
                    <div class="minor-col minor-good">
                        <?php foreach ($p['good_stars'] as $st): ?>
                            <?= $renderStar($st, false, false) ?>
                        <?php endforeach; ?>
                    </div>
                    <div class="minor-col minor-bad">
                        <?php foreach ($p['bad_stars'] as $st): ?>
                            <?= $renderStar($st, false, false) ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php if (!empty($p['luu_stars'])): ?>
                    <div class="palace-luu-stars" data-luu-container>
                        <?php foreach ($p['luu_stars'] as $st): ?>
                            <?= $renderStar($st, false, true) ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <footer class="palace-foot">
                    <span class="foot-th <?= $p['is_tieu_han'] ? 'active-th' : '' ?>" title="Tiểu hạn năm <?= e($p['tieu_han_chi']) ?>">
                        <?= e($p['tieu_han_chi']) ?><?= $p['is_tieu_han'] ? ' ★' : '' ?>
                    </span>
                    <span class="foot-ts">
                        <?php if (!empty($p['trang_sinh_obj'])): ?>
                            <?= $renderStar($p['trang_sinh_obj'], false, false) ?>
                        <?php endif; ?>
                    </span>
                    <span class="foot-nh <?= !empty($p['is_selected_month']) ? 'active-nh' : '' ?>"
                          data-nh-month="<?= (int) $p['nguyet_han'] ?>"
                          title="Nguyệt hạn tháng <?= (int) $p['nguyet_han'] ?> năm <?= (int) $m['view_year'] ?>">
                        Th.<?= (int) $p['nguyet_han'] ?>
                    </span>
                    <span class="foot-day-badge <?= !empty($p['is_selected_day']) ? '' : 'hidden' ?>" data-day-badge>
                        Ng.<?= (int) $m['view_day'] ?>
                    </span>
                </footer>

                <?php if (!empty($markersByHostBranch[$b])): ?>
                    <?php foreach ($markersByHostBranch[$b] as $mk): ?>
                        <button type="button"
                                class="tuan-triet-marker <?= e($mk['cls']) ?>"
                                data-star-name="<?= e($mk['star_name']) ?>"
                                data-star-br=""
                                data-b1="<?= (int) $mk['b1'] ?>"
                                data-b2="<?= (int) $mk['b2'] ?>">
                            <?= e($mk['text']) ?>
                        </button>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <!-- Thiên Bàn (Ô giữa 2x2) -->
        <section class="thien-ban" style="grid-row: 2 / 4; grid-column: 2 / 4;">
            <div class="tb-brand">
                <div class="tb-brand-title"><?= e($settings['brand_name'] ?? 'TỬ VI ĐẨU SỐ TÂN BIÊN') ?></div>
                <div class="tb-sub">An sao theo Vân Đằng Thái Thứ Lang</div>
            </div>

            <div class="tb-person">
                <h2 class="tb-name"><?= e($m['full_name']) ?></h2>
                <div class="tb-tags">
                    <span class="tb-pill"><?= e($m['am_duong_label']) ?></span>
                    <span class="tb-pill"><?= e($m['cuc_name']) ?></span>
                    <span class="tb-pill"><?= e($m['nap_am']) ?></span>
                </div>
            </div>

            <div class="tb-grid-info">
                <div class="tb-row">
                    <span class="tb-lbl">Dương lịch:</span>
                    <span class="tb-val">
                        <?= sprintf('%02d/%02d/%04d', $m['orig_solar']['day'], $m['orig_solar']['month'], $m['orig_solar']['year']) ?>
                        lúc <?= e($m['input_time_text']) ?>
                    </span>
                </div>
                <div class="tb-row">
                    <span class="tb-lbl">Âm lịch:</span>
                    <span class="tb-val">
                        <?= sprintf('%02d/%02d/%04d', $m['lunar']['day'], $m['lunar']['month'], $m['lunar']['year']) ?>
                        <?= $m['lunar']['leap'] ? '<span class="badge-leap">(Nhuận)</span>' : '' ?>
                        · Giờ <?= e($m['hour_label']) ?> (<?= e($m['hour_range']) ?>)
                    </span>
                </div>
                <div class="tb-row">
                    <span class="tb-lbl">Tứ trụ:</span>
                    <span class="tb-val">
                        Năm <strong><?= e($m['year_label']) ?></strong> · Tháng <?= e($m['month_label']) ?> · Ngày <?= e($m['day_label']) ?>
                    </span>
                </div>
                <div class="tb-row">
                    <span class="tb-lbl">Cân bằng:</span>
                    <span class="tb-val"><?= e($m['am_duong_flow']) ?> · <?= e($m['element_relation']) ?></span>
                </div>
                <div class="tb-row">
                    <span class="tb-lbl">Chủ tinh:</span>
                    <span class="tb-val">
                        Mệnh chủ: <strong><?= e($m['menh_chu']) ?></strong> · Thân chủ: <strong><?= e($m['than_chu']) ?></strong>
                    </span>
                </div>
                <div class="tb-row">
                    <span class="tb-lbl">Cân xương:</span>
                    <span class="tb-val">
                        <strong><?= e($m['can_xuong']['label']) ?></strong> — <?= e($m['can_xuong']['comment']) ?>
                    </span>
                </div>
                <?php
                $birthYearInt = (int) $m['lunar']['year'];
                $minInlineYear = max(1900, min($birthYearInt, (int) $m['view_year'] - 5));
                $maxInlineYear = min(2100, max($birthYearInt + 100, (int) $m['view_year'] + 5));
                ?>
                <div class="tb-transit-panel">
                    <div class="tb-row">
                        <span class="tb-lbl">Năm xem hạn:</span>
                        <div class="tb-val tb-transit-ctrl">
                            <button type="button" class="tb-step-btn" data-inline-year-step="-1" title="Lùi 1 năm">◀</button>
                            <select id="inlineViewYear" class="tb-select" aria-label="Chọn năm xem hạn">
                                <?php for ($yr = $minInlineYear; $yr <= $maxInlineYear; $yr++):
                                    $yrStem = \App\Calendar\VietLunarCalendar::mod($yr + 6, 10);
                                    $yrBranch = \App\Calendar\VietLunarCalendar::mod($yr + 8, 12);
                                    $yrLabel = \App\Calendar\VietLunarCalendar::CAN[$yrStem] . ' ' . \App\Calendar\VietLunarCalendar::CHI[$yrBranch];
                                    ?>
                                    <option value="<?= $yr ?>" <?= ($yr === (int) $m['view_year']) ? 'selected' : '' ?>>
                                        <?= $yr ?> (<?= e($yrLabel) ?>)
                                    </option>
                                <?php endfor; ?>
                            </select>
                            <button type="button" class="tb-step-btn" data-inline-year-step="1" title="Tiến 1 năm">▶</button>
                            <span class="tb-age-note">· <?= (int) $m['lunar_age'] ?> tuổi ÂL</span>
                        </div>
                    </div>

                    <div class="tb-row">
                        <span class="tb-lbl">Đại vận:</span>
                        <div class="tb-val">
                            <?php if ($m['current_dai_van_pos'] !== null): ?>
                                <button type="button" class="tb-palace-pill" data-jump-branch="<?= (int) $m['current_dai_van_pos'] ?>"
                                        title="Bấm để tô nổi bật cung Đại vận">
                                    <?= e($m['current_dai_van_label']) ?> (<?= e($m['current_dai_van_range']) ?>)
                                </button>
                            <?php else: ?>
                                <span class="tb-palace-muted"><?= e($m['current_dai_van_label']) ?> (<?= e($m['current_dai_van_range']) ?>)</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="tb-row">
                        <span class="tb-lbl">Tiểu hạn:</span>
                        <div class="tb-val">
                            <button type="button" class="tb-palace-pill" data-jump-branch="<?= (int) $m['tieu_han_pos'] ?>"
                                    title="Bấm để tô nổi bật cung Tiểu hạn">
                                <?= e($m['tieu_han_label']) ?>
                            </button>
                        </div>
                    </div>

                    <div class="tb-row">
                        <span class="tb-lbl">Tháng Âm lịch:</span>
                        <div class="tb-val tb-transit-ctrl">
                            <select id="inlineViewMonth" class="tb-select tb-select-sm" aria-label="Chọn tháng Âm lịch xem hạn">
                                <?php for ($mo = 1; $mo <= 12; $mo++): ?>
                                    <option value="<?= $mo ?>" <?= ($mo === (int) $m['view_month']) ? 'selected' : '' ?>>
                                        Tháng <?= $mo ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                            <span class="tb-arrow">→</span>
                            <button type="button" class="tb-palace-pill" id="inlineMonthPalace"
                                    data-jump-branch="<?= (int) $m['nguyet_han_pos'] ?>"
                                    title="Cung Nguyệt hạn tác động tháng này">
                                <?= e($m['nguyet_han_label']) ?>
                            </button>
                        </div>
                    </div>

                    <div class="tb-row">
                        <span class="tb-lbl">Ngày Âm lịch:</span>
                        <div class="tb-val tb-transit-ctrl">
                            <select id="inlineViewDay" class="tb-select tb-select-sm" aria-label="Chọn ngày Âm lịch xem hạn">
                                <?php for ($dy = 1; $dy <= 30; $dy++): ?>
                                    <option value="<?= $dy ?>" <?= ($dy === (int) $m['view_day']) ? 'selected' : '' ?>>
                                        Ngày <?= $dy ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                            <span class="tb-arrow">→</span>
                            <button type="button" class="tb-palace-pill" id="inlineDayPalace"
                                    data-jump-branch="<?= (int) $m['nhat_han_pos'] ?>"
                                    title="Cung tác động vào ngày hôm ấy">
                                <?= e($m['nhat_han_label']) ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($m['special_notes'])): ?>
                <div class="tb-special-notes">
                    <?php foreach ($m['special_notes'] as $note): ?>
                        <div>ⓘ <?= e($note) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="tb-legend no-print">
                <span class="legend-item el-kim">■ Kim</span>
                <span class="legend-item el-moc">■ Mộc</span>
                <span class="legend-item el-thuy">■ Thủy</span>
                <span class="legend-item el-hoa">■ Hỏa</span>
                <span class="legend-item el-tho">■ Thổ</span>
                <span class="legend-hint">· Click cung xem Tam phương Tứ chính · Click sao tra cứu</span>
            </div>
        </section>
    </div>
</div>
