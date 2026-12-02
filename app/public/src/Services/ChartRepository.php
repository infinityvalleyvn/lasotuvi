<?php
declare(strict_types=1);

namespace App\Services;

use App\Database;
use App\TuVi\TuViEngine;
use PDO;

/**
 * Kho lưu trữ hồ sơ lá số, phân nhóm, nhãn nghiên cứu, ghi chú,
 * liên kết người thân 2 chiều, chia sẻ chỉ đọc và sao lưu JSON.
 */
final class ChartRepository
{
    public const RELATION_TYPES = [
        'Vợ / Chồng' => 'Vợ / Chồng',
        'Cha / Mẹ' => 'Con cái',
        'Con cái' => 'Cha / Mẹ',
        'Anh / Chị / Em' => 'Anh / Chị / Em',
        'Đối tác' => 'Đối tác',
        'Khác' => 'Khác',
    ];

    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    public function getSettings(): array
    {
        $rows = $this->pdo->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
        $out = [];
        foreach ($rows as $row) {
            if ($row['setting_key'] === 'admin_password_hash') {
                continue;
            }
            $out[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
        }
        return $out;
    }

    public function getRawSetting(string $key, string $default = ''): string
    {
        $stmt = $this->pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = :k');
        $stmt->execute([':k' => $key]);
        $val = $stmt->fetchColumn();
        return $val === false ? $default : (string) $val;
    }

    public function saveSettings(array $data): void
    {
        $allowed = ['gemini_api_key', 'gemini_model', 'brand_name', 'brand_subtitle', 'default_theme'];
        $stmt = $this->pdo->prepare(
            'INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
        );
        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                $stmt->execute([':k' => $key, ':v' => trim((string) $data[$key])]);
            }
        }
    }

    public function getGroups(): array
    {
        return $this->pdo->query("
            SELECT g.*, COUNT(c.id) AS chart_count
            FROM groups_catalog g
            LEFT JOIN charts c ON c.group_id = g.id
            GROUP BY g.id
            ORDER BY g.sort_order ASC, g.id ASC
        ")->fetchAll();
    }

    public function createGroup(string $name, string $color = '#8b4513'): int
    {
        $name = trim($name);
        if ($name === '') {
            throw new \InvalidArgumentException('Tên nhóm không được để trống.');
        }
        $maxSort = (int) $this->pdo->query('SELECT COALESCE(MAX(sort_order), 0) FROM groups_catalog')->fetchColumn();
        $stmt = $this->pdo->prepare('INSERT INTO groups_catalog (name, color, sort_order) VALUES (:name, :color, :sort)');
        $stmt->execute([
            ':name' => $name,
            ':color' => $this->sanitizeColor($color),
            ':sort' => $maxSort + 1,
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateGroup(int $id, string $name, string $color): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new \InvalidArgumentException('Tên nhóm không được để trống.');
        }
        $stmt = $this->pdo->prepare('UPDATE groups_catalog SET name = :name, color = :color WHERE id = :id');
        $stmt->execute([
            ':id' => $id,
            ':name' => $name,
            ':color' => $this->sanitizeColor($color),
        ]);
    }

    public function deleteGroup(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM groups_catalog WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public function listCharts(array $filters = []): array
    {
        $where = ['1=1'];
        $params = [];

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $where[] = '(c.full_name LIKE :q1 OR c.phone LIKE :q2 OR CAST(c.birth_year AS CHAR) LIKE :q3 OR c.tags_json LIKE :q4 OR c.menh_main_stars LIKE :q5)';
            $like = '%' . $q . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
            $params[':q5'] = $like;
        }

        if (!empty($filters['group_id'])) {
            $where[] = 'c.group_id = :group_id';
            $params[':group_id'] = (int) $filters['group_id'];
        }

        if (!empty($filters['favorite'])) {
            $where[] = 'c.is_favorite = 1';
        }

        $tag = trim((string) ($filters['tag'] ?? ''));
        if ($tag !== '') {
            $where[] = 'c.tags_json LIKE :tag_like';
            $params[':tag_like'] = '%"' . $tag . '"%';
        }

        $mainStar = trim((string) ($filters['main_star'] ?? ''));
        if ($mainStar !== '') {
            $where[] = 'c.menh_main_stars LIKE :star_like';
            $params[':star_like'] = '%' . $mainStar . '%';
        }

        $sql = "
            SELECT c.*, g.name AS group_name, g.color AS group_color
            FROM charts c
            LEFT JOIN groups_catalog g ON g.id = c.group_id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY c.is_favorite DESC, c.updated_at DESC, c.id DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        foreach ($rows as &$row) {
            $row = $this->hydrateChartRow($row);
        }
        return $rows;
    }

    public function getAllTags(): array
    {
        $rows = $this->pdo->query('SELECT tags_json FROM charts WHERE tags_json IS NOT NULL AND tags_json != ""')->fetchAll();
        $counts = [];
        foreach ($rows as $row) {
            $tags = json_decode((string) $row['tags_json'], true);
            if (!is_array($tags)) {
                continue;
            }
            foreach ($tags as $t) {
                $t = trim((string) $t);
                if ($t !== '') {
                    $counts[$t] = ($counts[$t] ?? 0) + 1;
                }
            }
        }
        arsort($counts);
        return $counts;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT c.*, g.name AS group_name, g.color AS group_color
            FROM charts c
            LEFT JOIN groups_catalog g ON g.id = c.group_id
            WHERE c.id = :id
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrateChartRow($row) : null;
    }

    public function findByShareToken(string $token): ?array
    {
        $token = trim($token);
        if ($token === '') {
            return null;
        }
        $stmt = $this->pdo->prepare("
            SELECT c.*, g.name AS group_name, g.color AS group_color
            FROM charts c
            LEFT JOIN groups_catalog g ON g.id = c.group_id
            WHERE c.share_token = :token AND c.share_enabled = 1
            LIMIT 1
        ");
        $stmt->execute([':token' => $token]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $chart = $this->hydrateChartRow($row);
        // Tuyệt đối không lộ ghi chú nghiệm lý mật hoặc SĐT ra bản chia sẻ công khai
        unset($chart['private_notes'], $chart['year_notes']);
        $chart['phone'] = '';
        if (empty($chart['share_include_summary'])) {
            $chart['client_summary'] = '';
        }
        return $chart;
    }

    public function createChart(array $data): int
    {
        $normalized = $this->normalizeChartInput($data);
        $computed = TuViEngine::generate($normalized, $normalized['default_view_year']);
        $meta = $computed['meta'];

        $stmt = $this->pdo->prepare("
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
                0, 1, NULL
            )
        ");

        $stmt->execute([
            ':full_name' => $normalized['full_name'],
            ':phone' => $normalized['phone'],
            ':gender' => $normalized['gender'],
            ':calendar_type' => $normalized['calendar_type'],
            ':birth_year' => $normalized['birth_year'],
            ':birth_month' => $normalized['birth_month'],
            ':birth_day' => $normalized['birth_day'],
            ':birth_hour' => $normalized['birth_hour'],
            ':birth_minute' => $normalized['birth_minute'],
            ':lunar_is_leap' => $normalized['lunar_is_leap'],
            ':effective_lunar_year' => $meta['lunar']['year'],
            ':effective_lunar_month' => $meta['lunar']['effective_month'],
            ':effective_lunar_day' => $meta['lunar']['day'],
            ':menh_main_stars' => $meta['menh_main_stars_text'],
            ':cuc_name' => $meta['cuc_name'],
            ':nap_am' => $meta['nap_am'],
            ':group_id' => $normalized['group_id'],
            ':tags_json' => json_encode($normalized['tags'], JSON_UNESCAPED_UNICODE),
            ':is_favorite' => $normalized['is_favorite'],
            ':default_view_year' => $normalized['default_view_year'],
            ':client_summary' => $normalized['client_summary'],
            ':private_notes' => $normalized['private_notes'],
            ':year_notes_json' => json_encode([], JSON_UNESCAPED_UNICODE),
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateChart(int $id, array $data): void
    {
        $existing = $this->findById($id);
        if (!$existing) {
            throw new \RuntimeException('Không tìm thấy lá số.');
        }
        $normalized = $this->normalizeChartInput($data, $existing);
        $computed = TuViEngine::generate($normalized, $normalized['default_view_year']);
        $meta = $computed['meta'];

        $stmt = $this->pdo->prepare("
            UPDATE charts SET
                full_name = :full_name,
                phone = :phone,
                gender = :gender,
                calendar_type = :calendar_type,
                birth_year = :birth_year,
                birth_month = :birth_month,
                birth_day = :birth_day,
                birth_hour = :birth_hour,
                birth_minute = :birth_minute,
                lunar_is_leap = :lunar_is_leap,
                effective_lunar_year = :effective_lunar_year,
                effective_lunar_month = :effective_lunar_month,
                effective_lunar_day = :effective_lunar_day,
                menh_main_stars = :menh_main_stars,
                cuc_name = :cuc_name,
                nap_am = :nap_am,
                group_id = :group_id,
                tags_json = :tags_json,
                is_favorite = :is_favorite,
                default_view_year = :default_view_year
            WHERE id = :id
        ");

        $stmt->execute([
            ':id' => $id,
            ':full_name' => $normalized['full_name'],
            ':phone' => $normalized['phone'],
            ':gender' => $normalized['gender'],
            ':calendar_type' => $normalized['calendar_type'],
            ':birth_year' => $normalized['birth_year'],
            ':birth_month' => $normalized['birth_month'],
            ':birth_day' => $normalized['birth_day'],
            ':birth_hour' => $normalized['birth_hour'],
            ':birth_minute' => $normalized['birth_minute'],
            ':lunar_is_leap' => $normalized['lunar_is_leap'],
            ':effective_lunar_year' => $meta['lunar']['year'],
            ':effective_lunar_month' => $meta['lunar']['effective_month'],
            ':effective_lunar_day' => $meta['lunar']['day'],
            ':menh_main_stars' => $meta['menh_main_stars_text'],
            ':cuc_name' => $meta['cuc_name'],
            ':nap_am' => $meta['nap_am'],
            ':group_id' => $normalized['group_id'],
            ':tags_json' => json_encode($normalized['tags'], JSON_UNESCAPED_UNICODE),
            ':is_favorite' => $normalized['is_favorite'],
            ':default_view_year' => $normalized['default_view_year'],
        ]);
    }

    public function deleteChart(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM charts WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    public function toggleFavorite(int $id): bool
    {
        $stmt = $this->pdo->prepare('UPDATE charts SET is_favorite = 1 - is_favorite WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $check = $this->pdo->prepare('SELECT is_favorite FROM charts WHERE id = :id');
        $check->execute([':id' => $id]);
        return (bool) $check->fetchColumn();
    }

    public function saveNotes(int $id, array $data): void
    {
        $existing = $this->findById($id);
        if (!$existing) {
            throw new \RuntimeException('Không tìm thấy lá số.');
        }

        $clientSummary = array_key_exists('client_summary', $data)
            ? (string) $data['client_summary']
            : $existing['client_summary'];
        $privateNotes = array_key_exists('private_notes', $data)
            ? (string) $data['private_notes']
            : $existing['private_notes'];

        $yearNotes = $existing['year_notes'];
        if (isset($data['year_notes']) && is_array($data['year_notes'])) {
            $yearNotes = [];
            foreach ($data['year_notes'] as $yr => $text) {
                $yrStr = trim((string) $yr);
                $textStr = trim((string) $text);
                if ($yrStr !== '' && $textStr !== '') {
                    $yearNotes[$yrStr] = $textStr;
                }
            }
        } elseif (isset($data['year_note_year'], $data['year_note_text'])) {
            $yrStr = trim((string) $data['year_note_year']);
            $textStr = trim((string) $data['year_note_text']);
            if ($yrStr !== '') {
                if ($textStr === '') {
                    unset($yearNotes[$yrStr]);
                } else {
                    $yearNotes[$yrStr] = $textStr;
                }
            }
        }

        $tagsJson = array_key_exists('tags', $data)
            ? json_encode($this->parseTags($data['tags']), JSON_UNESCAPED_UNICODE)
            : json_encode($existing['tags'], JSON_UNESCAPED_UNICODE);

        $defaultViewYear = !empty($data['default_view_year'])
            ? (int) $data['default_view_year']
            : (int) $existing['default_view_year'];

        $stmt = $this->pdo->prepare("
            UPDATE charts SET
                client_summary = :client_summary,
                private_notes = :private_notes,
                year_notes_json = :year_notes_json,
                tags_json = :tags_json,
                default_view_year = :default_view_year
            WHERE id = :id
        ");
        $stmt->execute([
            ':id' => $id,
            ':client_summary' => $clientSummary,
            ':private_notes' => $privateNotes,
            ':year_notes_json' => json_encode($yearNotes, JSON_UNESCAPED_UNICODE),
            ':tags_json' => $tagsJson,
            ':default_view_year' => $defaultViewYear,
        ]);
    }

    public function updateShareSettings(int $id, bool $enabled, bool $includeSummary, bool $regenerate = false): array
    {
        $existing = $this->findById($id);
        if (!$existing) {
            throw new \RuntimeException('Không tìm thấy lá số.');
        }
        $token = (string) ($existing['share_token'] ?? '');
        if ($token === '' || $regenerate) {
            $token = bin2hex(random_bytes(16));
        }

        $stmt = $this->pdo->prepare("
            UPDATE charts SET
                share_enabled = :enabled,
                share_include_summary = :include_summary,
                share_token = :token
            WHERE id = :id
        ");
        $stmt->execute([
            ':id' => $id,
            ':enabled' => $enabled ? 1 : 0,
            ':include_summary' => $includeSummary ? 1 : 0,
            ':token' => $token,
        ]);

        return [
            'share_enabled' => $enabled,
            'share_include_summary' => $includeSummary,
            'share_token' => $token,
            'share_url' => full_url('/share/' . $token),
        ];
    }

    public function getRelations(int $chartId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT r.id AS rel_id, r.relation_type, r.note,
                   c.id, c.full_name, c.gender, c.birth_year, c.menh_main_stars, c.cuc_name
            FROM chart_relations r
            INNER JOIN charts c ON c.id = r.related_chart_id
            WHERE r.chart_id = :id
            ORDER BY r.id ASC
        ");
        $stmt->execute([':id' => $chartId]);
        return $stmt->fetchAll();
    }

    public function addRelation(int $chartId, int $relatedId, string $relationType, string $note = ''): void
    {
        if ($chartId === $relatedId || $chartId <= 0 || $relatedId <= 0) {
            throw new \InvalidArgumentException('Không thể liên kết lá số với chính nó.');
        }
        $relationType = trim($relationType);
        if (!isset(self::RELATION_TYPES[$relationType])) {
            $relationType = 'Khác';
        }
        $reverseType = self::RELATION_TYPES[$relationType];
        $note = trim($note);

        $stmt = $this->pdo->prepare("
            INSERT INTO chart_relations (chart_id, related_chart_id, relation_type, note)
            VALUES (:c1, :c2, :type, :note)
            ON DUPLICATE KEY UPDATE relation_type = VALUES(relation_type), note = VALUES(note)
        ");
        $stmt->execute([':c1' => $chartId, ':c2' => $relatedId, ':type' => $relationType, ':note' => $note]);
        $stmt->execute([':c1' => $relatedId, ':c2' => $chartId, ':type' => $reverseType, ':note' => '']);
    }

    public function removeRelation(int $chartId, int $relatedId): void
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM chart_relations
            WHERE (chart_id = :c1 AND related_chart_id = :c2)
               OR (chart_id = :c2b AND related_chart_id = :c1b)
        ");
        $stmt->execute([':c1' => $chartId, ':c2' => $relatedId, ':c2b' => $relatedId, ':c1b' => $chartId]);
    }

    public function exportAllJson(): array
    {
        $groups = $this->pdo->query('SELECT * FROM groups_catalog ORDER BY sort_order ASC, id ASC')->fetchAll();
        $charts = $this->pdo->query('SELECT * FROM charts ORDER BY id ASC')->fetchAll();
        $relations = $this->pdo->query('SELECT * FROM chart_relations ORDER BY id ASC')->fetchAll();
        return [
            'exported_at' => date('c'),
            'app' => 'lasotuvi-tan-bien',
            'version' => '1.0',
            'groups' => $groups,
            'charts' => $charts,
            'relations' => $relations,
        ];
    }

    public function importAllJson(array $payload): array
    {
        if (empty($payload['charts']) || !is_array($payload['charts'])) {
            throw new \InvalidArgumentException('File JSON không hợp lệ hoặc không có danh sách lá số.');
        }

        $groupIdMap = [];
        $existingGroups = $this->pdo->query('SELECT id, name FROM groups_catalog')->fetchAll();
        $nameToGroupId = [];
        foreach ($existingGroups as $g) {
            $nameToGroupId[mb_strtolower((string) $g['name'])] = (int) $g['id'];
        }

        if (!empty($payload['groups']) && is_array($payload['groups'])) {
            foreach ($payload['groups'] as $g) {
                $oldId = (int) ($g['id'] ?? 0);
                $gName = trim((string) ($g['name'] ?? ''));
                if ($gName === '') {
                    continue;
                }
                $key = mb_strtolower($gName);
                if (isset($nameToGroupId[$key])) {
                    $groupIdMap[$oldId] = $nameToGroupId[$key];
                } else {
                    $newId = $this->createGroup($gName, (string) ($g['color'] ?? '#8b4513'));
                    $nameToGroupId[$key] = $newId;
                    $groupIdMap[$oldId] = $newId;
                }
            }
        }

        $chartIdMap = [];
        $importedCount = 0;

        $insert = $this->pdo->prepare("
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

        foreach ($payload['charts'] as $c) {
            $oldId = (int) ($c['id'] ?? 0);
            $oldGroupId = isset($c['group_id']) ? (int) $c['group_id'] : 0;
            $mappedGroupId = $oldGroupId > 0 ? ($groupIdMap[$oldGroupId] ?? null) : null;

            $token = !empty($c['share_token']) ? (string) $c['share_token'] : null;
            if ($token !== null) {
                $chk = $this->pdo->prepare('SELECT COUNT(*) FROM charts WHERE share_token = :t');
                $chk->execute([':t' => $token]);
                if ((int) $chk->fetchColumn() > 0) {
                    $token = bin2hex(random_bytes(16));
                }
            }

            $computed = TuViEngine::generate($c, (int) ($c['default_view_year'] ?? date('Y')));
            $meta = $computed['meta'];

            $insert->execute([
                ':full_name' => (string) ($c['full_name'] ?? 'Vô Danh'),
                ':phone' => (string) ($c['phone'] ?? ''),
                ':gender' => (($c['gender'] ?? 'M') === 'F') ? 'F' : 'M',
                ':calendar_type' => (($c['calendar_type'] ?? 'solar') === 'lunar') ? 'lunar' : 'solar',
                ':birth_year' => (int) ($c['birth_year'] ?? 1990),
                ':birth_month' => (int) ($c['birth_month'] ?? 1),
                ':birth_day' => (int) ($c['birth_day'] ?? 1),
                ':birth_hour' => (int) ($c['birth_hour'] ?? 0),
                ':birth_minute' => (int) ($c['birth_minute'] ?? 0),
                ':lunar_is_leap' => !empty($c['lunar_is_leap']) ? 1 : 0,
                ':effective_lunar_year' => $meta['lunar']['year'],
                ':effective_lunar_month' => $meta['lunar']['effective_month'],
                ':effective_lunar_day' => $meta['lunar']['day'],
                ':menh_main_stars' => $meta['menh_main_stars_text'],
                ':cuc_name' => $meta['cuc_name'],
                ':nap_am' => $meta['nap_am'],
                ':group_id' => $mappedGroupId,
                ':tags_json' => is_string($c['tags_json'] ?? null) ? $c['tags_json'] : json_encode($c['tags'] ?? [], JSON_UNESCAPED_UNICODE),
                ':is_favorite' => !empty($c['is_favorite']) ? 1 : 0,
                ':default_view_year' => (int) ($c['default_view_year'] ?? date('Y')),
                ':client_summary' => (string) ($c['client_summary'] ?? ''),
                ':private_notes' => (string) ($c['private_notes'] ?? ''),
                ':year_notes_json' => is_string($c['year_notes_json'] ?? null) ? $c['year_notes_json'] : json_encode($c['year_notes'] ?? [], JSON_UNESCAPED_UNICODE),
                ':share_enabled' => !empty($c['share_enabled']) ? 1 : 0,
                ':share_include_summary' => isset($c['share_include_summary']) ? ((int) $c['share_include_summary']) : 1,
                ':share_token' => $token,
            ]);
            $newId = (int) $this->pdo->lastInsertId();
            if ($oldId > 0) {
                $chartIdMap[$oldId] = $newId;
            }
            $importedCount++;
        }

        if (!empty($payload['relations']) && is_array($payload['relations'])) {
            $relStmt = $this->pdo->prepare('INSERT IGNORE INTO chart_relations (chart_id, related_chart_id, relation_type, note) VALUES (:c1, :c2, :type, :note)');
            foreach ($payload['relations'] as $r) {
                $c1 = $chartIdMap[(int) ($r['chart_id'] ?? 0)] ?? 0;
                $c2 = $chartIdMap[(int) ($r['related_chart_id'] ?? 0)] ?? 0;
                if ($c1 > 0 && $c2 > 0 && $c1 !== $c2) {
                    $relStmt->execute([
                        ':c1' => $c1,
                        ':c2' => $c2,
                        ':type' => (string) ($r['relation_type'] ?? 'Khác'),
                        ':note' => (string) ($r['note'] ?? ''),
                    ]);
                }
            }
        }

        return ['imported_charts' => $importedCount];
    }

    private function hydrateChartRow(array $row): array
    {
        $row['id'] = (int) $row['id'];
        $row['birth_year'] = (int) $row['birth_year'];
        $row['birth_month'] = (int) $row['birth_month'];
        $row['birth_day'] = (int) $row['birth_day'];
        $row['birth_hour'] = (int) $row['birth_hour'];
        $row['birth_minute'] = (int) $row['birth_minute'];
        $row['lunar_is_leap'] = (bool) $row['lunar_is_leap'];
        $row['group_id'] = $row['group_id'] !== null ? (int) $row['group_id'] : null;
        $row['is_favorite'] = (bool) $row['is_favorite'];
        $row['default_view_year'] = (int) $row['default_view_year'];
        $row['share_enabled'] = (bool) $row['share_enabled'];
        $row['share_include_summary'] = (bool) $row['share_include_summary'];

        $tags = json_decode((string) ($row['tags_json'] ?? '[]'), true);
        $row['tags'] = is_array($tags) ? array_values(array_filter(array_map('strval', $tags))) : [];

        $yearNotes = json_decode((string) ($row['year_notes_json'] ?? '{}'), true);
        $row['year_notes'] = is_array($yearNotes) ? $yearNotes : [];

        return $row;
    }

    private function normalizeChartInput(array $data, array $fallback = []): array
    {
        $fullName = trim((string) ($data['full_name'] ?? $fallback['full_name'] ?? ''));
        if ($fullName === '') {
            throw new \InvalidArgumentException('Vui lòng nhập họ tên đương số.');
        }

        $birthYear = (int) ($data['birth_year'] ?? $fallback['birth_year'] ?? 1990);
        $birthMonth = (int) ($data['birth_month'] ?? $fallback['birth_month'] ?? 1);
        $birthDay = (int) ($data['birth_day'] ?? $fallback['birth_day'] ?? 1);
        $birthHour = (int) ($data['birth_hour'] ?? $fallback['birth_hour'] ?? 0);
        $birthMinute = (int) ($data['birth_minute'] ?? $fallback['birth_minute'] ?? 0);

        if ($birthYear < 1900 || $birthYear > 2100) {
            throw new \InvalidArgumentException('Năm sinh phải nằm trong khoảng 1900–2100.');
        }
        if ($birthMonth < 1 || $birthMonth > 12 || $birthDay < 1 || $birthDay > 31) {
            throw new \InvalidArgumentException('Ngày tháng sinh không hợp lệ.');
        }

        $groupIdRaw = $data['group_id'] ?? $fallback['group_id'] ?? null;
        $groupId = ($groupIdRaw !== null && $groupIdRaw !== '' && (int) $groupIdRaw > 0) ? (int) $groupIdRaw : null;

        return [
            'full_name' => $fullName,
            'phone' => trim((string) ($data['phone'] ?? $fallback['phone'] ?? '')),
            'gender' => strtoupper((string) ($data['gender'] ?? $fallback['gender'] ?? 'M')) === 'F' ? 'F' : 'M',
            'calendar_type' => (($data['calendar_type'] ?? $fallback['calendar_type'] ?? 'solar') === 'lunar') ? 'lunar' : 'solar',
            'birth_year' => $birthYear,
            'birth_month' => $birthMonth,
            'birth_day' => $birthDay,
            'birth_hour' => max(0, min(23, $birthHour)),
            'birth_minute' => max(0, min(59, $birthMinute)),
            'lunar_is_leap' => !empty($data['lunar_is_leap']) ? 1 : 0,
            'group_id' => $groupId,
            'tags' => array_key_exists('tags', $data) ? $this->parseTags($data['tags']) : ($fallback['tags'] ?? []),
            'is_favorite' => !empty($data['is_favorite']) ? 1 : 0,
            'default_view_year' => max(1900, min(2100, (int) ($data['default_view_year'] ?? $fallback['default_view_year'] ?? date('Y')))),
            'client_summary' => (string) ($data['client_summary'] ?? $fallback['client_summary'] ?? ''),
            'private_notes' => (string) ($data['private_notes'] ?? $fallback['private_notes'] ?? ''),
        ];
    }

    private function parseTags(mixed $raw): array
    {
        if (is_string($raw)) {
            $raw = explode(',', $raw);
        }
        if (!is_array($raw)) {
            return [];
        }
        $clean = [];
        foreach ($raw as $item) {
            $t = trim((string) $item);
            if ($t !== '' && !in_array($t, $clean, true)) {
                $clean[] = $t;
            }
        }
        return array_slice($clean, 0, 20);
    }

    private function sanitizeColor(string $color): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? $color : '#8b4513';
    }
}
