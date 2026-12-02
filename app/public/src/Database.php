<?php
declare(strict_types=1);

namespace App;

use App\TuVi\TuViEngine;
use PDO;
use PDOException;

/**
 * Quản lý kết nối PDO MySQL, tự động khởi tạo schema và dữ liệu mẫu lần đầu.
 */
final class Database
{
    private static ?PDO $pdo = null;
    private static bool $migrated = false;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }

        $config = require APP_ROOT . '/config.php';
        $db = $config['db'];

        $charset = $db['charset'] ?? 'utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        $lastException = null;
        $dsns = [];
        if (!empty($db['socket']) && file_exists($db['socket'])) {
            $dsns[] = sprintf('mysql:unix_socket=%s;dbname=%s;charset=%s', $db['socket'], $db['dbname'], $charset);
        }
        $dsns[] = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $db['host'], $db['port'], $db['dbname'], $charset);

        foreach ($dsns as $dsn) {
            try {
                self::$pdo = new PDO($dsn, $db['username'], $db['password'], $options);
                break;
            } catch (PDOException $e) {
                $lastException = $e;
            }
        }

        if (!(self::$pdo instanceof PDO)) {
            throw $lastException ?? new PDOException('Không thể kết nối cơ sở dữ liệu MySQL.');
        }

        if (!self::$migrated) {
            self::migrateAndSeed(self::$pdo);
            self::$migrated = true;
        }

        return self::$pdo;
    }

    private static function migrateAndSeed(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings (
                setting_key VARCHAR(100) NOT NULL PRIMARY KEY,
                setting_value LONGTEXT NULL,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS groups_catalog (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(120) NOT NULL,
                color VARCHAR(20) NOT NULL DEFAULT '#8b4513',
                sort_order INT NOT NULL DEFAULT 0,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS charts (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(150) NOT NULL,
                phone VARCHAR(40) NOT NULL DEFAULT '',
                gender ENUM('M','F') NOT NULL DEFAULT 'M',
                calendar_type ENUM('solar','lunar') NOT NULL DEFAULT 'solar',
                birth_year SMALLINT UNSIGNED NOT NULL,
                birth_month TINYINT UNSIGNED NOT NULL,
                birth_day TINYINT UNSIGNED NOT NULL,
                birth_hour TINYINT UNSIGNED NOT NULL,
                birth_minute TINYINT UNSIGNED NOT NULL DEFAULT 0,
                lunar_is_leap TINYINT(1) NOT NULL DEFAULT 0,
                effective_lunar_year SMALLINT UNSIGNED NOT NULL DEFAULT 0,
                effective_lunar_month TINYINT UNSIGNED NOT NULL DEFAULT 0,
                effective_lunar_day TINYINT UNSIGNED NOT NULL DEFAULT 0,
                menh_main_stars VARCHAR(150) NOT NULL DEFAULT '',
                cuc_name VARCHAR(60) NOT NULL DEFAULT '',
                nap_am VARCHAR(100) NOT NULL DEFAULT '',
                group_id INT UNSIGNED NULL,
                tags_json TEXT NULL,
                is_favorite TINYINT(1) NOT NULL DEFAULT 0,
                default_view_year SMALLINT UNSIGNED NOT NULL DEFAULT 2026,
                client_summary MEDIUMTEXT NULL,
                private_notes MEDIUMTEXT NULL,
                year_notes_json LONGTEXT NULL,
                share_enabled TINYINT(1) NOT NULL DEFAULT 0,
                share_include_summary TINYINT(1) NOT NULL DEFAULT 1,
                share_token VARCHAR(64) NULL UNIQUE,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                KEY idx_group_id (group_id),
                KEY idx_favorite (is_favorite),
                KEY idx_full_name (full_name),
                CONSTRAINT fk_charts_group FOREIGN KEY (group_id) REFERENCES groups_catalog(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS chart_relations (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                chart_id INT UNSIGNED NOT NULL,
                related_chart_id INT UNSIGNED NOT NULL,
                relation_type VARCHAR(50) NOT NULL,
                note VARCHAR(255) NOT NULL DEFAULT '',
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_chart_pair (chart_id, related_chart_id),
                KEY idx_related_chart (related_chart_id),
                CONSTRAINT fk_rel_chart FOREIGN KEY (chart_id) REFERENCES charts(id) ON DELETE CASCADE,
                CONSTRAINT fk_rel_target FOREIGN KEY (related_chart_id) REFERENCES charts(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        // Seed default settings if absent
        $defaults = [
            'admin_username' => 'admin',
            'admin_password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'gemini_api_key' => '',
            'gemini_model' => 'gemini-2.5-flash',
            'brand_name' => 'Tử Vi Đẩu Số Tân Biên',
            'brand_subtitle' => 'Sổ Lá Số Chuyên Nghiệp & Nghiệm Lý',
            'default_theme' => 'paper',
            'initial_seeded' => '0',
        ];

        $insertSetting = $pdo->prepare(
            'INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (:k, :v)'
        );
        foreach ($defaults as $k => $v) {
            $insertSetting->execute([':k' => $k, ':v' => $v]);
        }

        // Seed default groups if empty
        $groupCount = (int) $pdo->query('SELECT COUNT(*) FROM groups_catalog')->fetchColumn();
        if ($groupCount === 0) {
            $stmtGroup = $pdo->prepare(
                'INSERT INTO groups_catalog (name, color, sort_order) VALUES (:name, :color, :sort)'
            );
            $defaultGroups = [
                ['Khách hàng', '#9a3412', 1],
                ['Gia đình & Người thân', '#15803d', 2],
                ['Bạn bè & Đối tác', '#1d4ed8', 3],
                ['Mẫu nghiên cứu', '#6d28d9', 4],
            ];
            foreach ($defaultGroups as [$name, $color, $sort]) {
                $stmtGroup->execute([':name' => $name, ':color' => $color, ':sort' => $sort]);
            }
        }

        // Seed sample charts once
        $seededStmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = :k');
        $seededStmt->execute([':k' => 'initial_seeded']);
        $isSeeded = (string) $seededStmt->fetchColumn();

        if ($isSeeded !== '1') {
            self::seedSampleCharts($pdo);
            $upd = $pdo->prepare('UPDATE settings SET setting_value = :v WHERE setting_key = :k');
            $upd->execute([':k' => 'initial_seeded', ':v' => '1']);
        }
    }

    private static function seedSampleCharts(PDO $pdo): void
    {
        $existingCount = (int) $pdo->query('SELECT COUNT(*) FROM charts')->fetchColumn();
        if ($existingCount > 0) {
            return;
        }

        $groupIds = $pdo->query('SELECT id, name FROM groups_catalog ORDER BY sort_order ASC')->fetchAll();
        $khachId = $groupIds[0]['id'] ?? null;
        $giaDinhId = $groupIds[1]['id'] ?? null;
        $nghienCuuId = $groupIds[3]['id'] ?? null;

        $samples = [
            [
                'full_name' => 'Nguyễn Minh Hoàng',
                'phone' => '0912345678',
                'gender' => 'M',
                'calendar_type' => 'solar',
                'birth_year' => 1990,
                'birth_month' => 5,
                'birth_day' => 18,
                'birth_hour' => 9,
                'birth_minute' => 30,
                'lunar_is_leap' => 0,
                'group_id' => $khachId,
                'tags' => ['Tư vấn 2026', 'Doanh nhân', 'Mệnh Thân đồng cung'],
                'is_favorite' => 1,
                'default_view_year' => (int) date('Y'),
                'client_summary' => "Tổng quan lá số:\n- Bổn mệnh thuộc tuýp người có nội lực bền bỉ, thích hợp phát triển sự nghiệp độc lập hoặc giữ vai trò điều hành.\n- Năm 2026 lưu ý cân đối dòng tiền đầu năm, thuận lợi mở rộng quan hệ đối tác vào nửa cuối năm.",
                'private_notes' => 'Khách mở công ty năm 2021 (đại vận thuận). Cần theo dõi thêm cung Phu Thê và vận hạn tháng 4, tháng 8 âm lịch năm 2026.',
                'year_notes' => [
                    '2026' => 'Tiểu hạn gặp Sao Lưu chiếu, nhắc khách kiểm tra kỹ hợp đồng tài chính vào tháng 4 và tháng 9 âm.',
                ],
                'share_enabled' => 1,
                'share_include_summary' => 1,
                'share_token' => bin2hex(random_bytes(16)),
            ],
            [
                'full_name' => 'Trần Thảo Vy',
                'phone' => '0987654321',
                'gender' => 'F',
                'calendar_type' => 'solar',
                'birth_year' => 1992,
                'birth_month' => 11,
                'birth_day' => 8,
                'birth_hour' => 15,
                'birth_minute' => 15,
                'lunar_is_leap' => 0,
                'group_id' => $giaDinhId,
                'tags' => ['Gia đạo', 'Phú quý'],
                'is_favorite' => 1,
                'default_view_year' => (int) date('Y'),
                'client_summary' => "Điểm sáng lá số:\n- Thiên về sự khéo léo, tinh tế, có duyên với công việc tài chính hoặc cố vấn.\n- Gia đạo hài hòa khi biết lắng nghe và chia sẻ nhịp sống chung.",
                'private_notes' => 'Vợ của anh Nguyễn Minh Hoàng - cặp lá số đối chiếu hợp xung rất rõ ở cung Phu Thê và Tử Tức.',
                'year_notes' => [],
                'share_enabled' => 0,
                'share_include_summary' => 1,
                'share_token' => null,
            ],
            [
                'full_name' => 'Mẫu Nghiệm Lý Dạ Tý (30 Tết Giáp Thìn)',
                'phone' => '',
                'gender' => 'M',
                'calendar_type' => 'solar',
                'birth_year' => 2024,
                'birth_month' => 2,
                'birth_day' => 9,
                'birth_hour' => 23,
                'birth_minute' => 30,
                'lunar_is_leap' => 0,
                'group_id' => $nghienCuuId,
                'tags' => ['Dạ Tý 23h', 'Nghiệm lý Thái Thứ Lang'],
                'is_favorite' => 0,
                'default_view_year' => (int) date('Y'),
                'client_summary' => '',
                'private_notes' => 'Mẫu kiểm chứng quy tắc Giờ Dạ Tý (23:30 ngày 09/02/2024 DL - tức 30 Tết Quý Mão): theo Thái Thứ Lang tự động tính sang Giờ Tý mùng 1 Tết Giáp Thìn (10/02/2024).',
                'year_notes' => [],
                'share_enabled' => 0,
                'share_include_summary' => 1,
                'share_token' => null,
            ],
        ];

        $insertChart = $pdo->prepare("
            INSERT INTO charts (
                full_name, phone, gender, calendar_type,
                birth_year, birth_month, birth_day, birth_hour, birth_minute, lunar_is_leap,
                effective_lunar_year, effective_lunar_month, effective_lunar_day,
                menh_main_stars, cuc_name, nap_am,
                group_id, tags_json, is_favorite, default_view_year,
                client_summary, private_notes, year_notes_json,
                share_enabled, share_include_summary, share_token
            ) VALUES (
                :full_name, :phone, :gender, :calendar_type,
                :birth_year, :birth_month, :birth_day, :birth_hour, :birth_minute, :lunar_is_leap,
                :effective_lunar_year, :effective_lunar_month, :effective_lunar_day,
                :menh_main_stars, :cuc_name, :nap_am,
                :group_id, :tags_json, :is_favorite, :default_view_year,
                :client_summary, :private_notes, :year_notes_json,
                :share_enabled, :share_include_summary, :share_token
            )
        ");

        $insertedIds = [];
        foreach ($samples as $sample) {
            $computed = TuViEngine::generate($sample);
            $meta = $computed['meta'];

            $insertChart->execute([
                ':full_name' => $sample['full_name'],
                ':phone' => $sample['phone'],
                ':gender' => $sample['gender'],
                ':calendar_type' => $sample['calendar_type'],
                ':birth_year' => $sample['birth_year'],
                ':birth_month' => $sample['birth_month'],
                ':birth_day' => $sample['birth_day'],
                ':birth_hour' => $sample['birth_hour'],
                ':birth_minute' => $sample['birth_minute'],
                ':lunar_is_leap' => $sample['lunar_is_leap'],
                ':effective_lunar_year' => $meta['lunar']['year'],
                ':effective_lunar_month' => $meta['lunar']['effective_month'],
                ':effective_lunar_day' => $meta['lunar']['day'],
                ':menh_main_stars' => $meta['menh_main_stars_text'],
                ':cuc_name' => $meta['cuc_name'],
                ':nap_am' => $meta['nap_am'],
                ':group_id' => $sample['group_id'],
                ':tags_json' => json_encode($sample['tags'], JSON_UNESCAPED_UNICODE),
                ':is_favorite' => $sample['is_favorite'],
                ':default_view_year' => $sample['default_view_year'],
                ':client_summary' => $sample['client_summary'],
                ':private_notes' => $sample['private_notes'],
                ':year_notes_json' => json_encode($sample['year_notes'], JSON_UNESCAPED_UNICODE),
                ':share_enabled' => $sample['share_enabled'],
                ':share_include_summary' => $sample['share_include_summary'],
                ':share_token' => $sample['share_token'],
            ]);
            $insertedIds[] = (int) $pdo->lastInsertId();
        }

        if (count($insertedIds) >= 2) {
            $stmtRel = $pdo->prepare(
                'INSERT IGNORE INTO chart_relations (chart_id, related_chart_id, relation_type, note) VALUES (:c1, :c2, :type, :note)'
            );
            $stmtRel->execute([
                ':c1' => $insertedIds[0],
                ':c2' => $insertedIds[1],
                ':type' => 'Vợ / Chồng',
                ':note' => 'Vợ',
            ]);
            $stmtRel->execute([
                ':c1' => $insertedIds[1],
                ':c2' => $insertedIds[0],
                ':type' => 'Vợ / Chồng',
                ':note' => 'Chồng',
            ]);
        }
    }
}
