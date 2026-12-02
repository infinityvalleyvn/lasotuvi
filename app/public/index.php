<?php
declare(strict_types=1);

require_once __DIR__ . '/src/bootstrap.php';

use App\Auth;
use App\Calendar\VietLunarCalendar;
use App\Services\ChartRepository;
use App\Services\GeminiService;
use App\TuVi\StarCatalog;
use App\TuVi\TuViEngine;

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$rawUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
if ($scriptDir !== '' && $scriptDir !== '/' && str_starts_with($rawUri, $scriptDir)) {
    $rawUri = substr($rawUri, strlen($scriptDir)) ?: '/';
}
$path = '/' . trim($rawUri, '/');
if ($path === '//') {
    $path = '/';
}

// Helper render view
$render = static function (string $view, array $vars = [], bool $useLayout = true): void {
    extract($vars, EXTR_SKIP);
    $viewFile = SRC_ROOT . '/Views/' . $view . '.php';
    if (!is_file($viewFile)) {
        http_response_code(404);
        echo 'View not found.';
        exit;
    }
    if (!$useLayout) {
        require $viewFile;
        exit;
    }
    ob_start();
    require $viewFile;
    $content = ob_get_clean();
    require SRC_ROOT . '/Views/layout.php';
    exit;
};

$requireCsrf = static function (): void {
    if (!verify_csrf()) {
        json_response(['ok' => false, 'error' => 'Phiên bảo mật CSRF không hợp lệ. Vui lòng tải lại trang.'], 403);
    }
};

try {
    // 1. PUBLIC SHARE ROUTES (/share/{token} & /api/share/{token}/compute)
    if (preg_match('#^/share/([a-f0-9]{16,64})$#i', $path, $m) && $method === 'GET') {
        $repo = new ChartRepository();
        $chartRecord = $repo->findByShareToken($m[1]);
        if (!$chartRecord) {
            http_response_code(404);
            $render('share', ['chartRecord' => null, 'chartData' => null, 'settings' => $repo->getSettings()], false);
        }
        $viewYear = isset($_GET['year']) ? max(1900, min(2100, (int) $_GET['year'])) : (int) $chartRecord['default_view_year'];
        $viewMonth = isset($_GET['month']) ? max(1, min(12, (int) $_GET['month'])) : null;
        $viewDay = isset($_GET['day']) ? max(1, min(30, (int) $_GET['day'])) : null;
        $chartData = TuViEngine::generate($chartRecord, $viewYear, $viewMonth, $viewDay);
        $settings = $repo->getSettings();
        $render('share', [
            'chartRecord' => $chartRecord,
            'chartData' => $chartData,
            'settings' => $settings,
            'starCatalog' => StarCatalog::getAllCatalogForClient(),
            'viewYear' => $viewYear,
            'shareToken' => $m[1],
        ], false);
    }

    if (preg_match('#^/api/share/([a-f0-9]{16,64})/compute$#i', $path, $m) && $method === 'GET') {
        $repo = new ChartRepository();
        $chartRecord = $repo->findByShareToken($m[1]);
        if (!$chartRecord) {
            json_response(['ok' => false, 'error' => 'Liên kết chia sẻ không tồn tại hoặc đã tắt.'], 404);
        }
        $viewYear = isset($_GET['year']) ? max(1900, min(2100, (int) $_GET['year'])) : (int) $chartRecord['default_view_year'];
        $viewMonth = isset($_GET['month']) ? max(1, min(12, (int) $_GET['month'])) : null;
        $viewDay = isset($_GET['day']) ? max(1, min(30, (int) $_GET['day'])) : null;
        $chartData = TuViEngine::generate($chartRecord, $viewYear, $viewMonth, $viewDay);
        ob_start();
        $settings = $repo->getSettings();
        $isShareView = true;
        $shareToken = $m[1];
        require SRC_ROOT . '/Views/partials/laso_board.php';
        $boardHtml = ob_get_clean();
        json_response([
            'ok' => true,
            'view_year' => $viewYear,
            'meta' => $chartData['meta'],
            'board_html' => $boardHtml,
        ]);
    }

    // 2. AUTH ROUTES
    if ($path === '/login') {
        if (Auth::check()) {
            header('Location: ' . base_url('/'));
            exit;
        }
        $error = '';
        if ($method === 'POST') {
            if (!verify_csrf()) {
                $error = 'Phiên biểu mẫu đã hết hạn. Vui lòng thử lại.';
            } else {
                $username = trim((string) ($_POST['username'] ?? ''));
                $password = (string) ($_POST['password'] ?? '');
                if (Auth::attempt($username, $password)) {
                    header('Location: ' . base_url('/'));
                    exit;
                }
                $error = 'Tên đăng nhập hoặc mật khẩu không chính xác.';
            }
        }
        $repo = new ChartRepository();
        $render('login', ['error' => $error, 'settings' => $repo->getSettings()], false);
    }

    if ($path === '/logout' && $method === 'POST') {
        if (verify_csrf()) {
            Auth::logout();
        }
        header('Location: ' . base_url('/login'));
        exit;
    }

    // 3. API ROUTES (Admin Protected)
    if (str_starts_with($path, '/api/')) {
        Auth::requireAdmin(true);
        $repo = new ChartRepository();

        // Calendar preview
        if ($path === '/api/calendar/preview' && $method === 'GET') {
            $cal = VietLunarCalendar::resolveBirthDateTime([
                'calendar_type' => $_GET['calendar_type'] ?? 'solar',
                'birth_year' => $_GET['year'] ?? date('Y'),
                'birth_month' => $_GET['month'] ?? 1,
                'birth_day' => $_GET['day'] ?? 1,
                'birth_hour' => $_GET['hour'] ?? 9,
                'birth_minute' => $_GET['minute'] ?? 0,
                'lunar_is_leap' => !empty($_GET['leap']),
            ]);
            $leapOfYear = VietLunarCalendar::getLeapMonthOfYear((int) $cal['lunar']['year']);
            json_response([
                'ok' => true,
                'calendar' => $cal,
                'leap_month_of_year' => $leapOfYear,
            ]);
        }

        // Quick compute (without saving)
        if ($path === '/api/quick/compute' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $viewYear = !empty($body['view_year']) ? (int) $body['view_year'] : (int) date('Y');
            $chartData = TuViEngine::generate($body, $viewYear);
            json_response(['ok' => true, 'chart' => $chartData]);
        }

        // Create chart
        if ($path === '/api/charts' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $id = $repo->createChart($body);
            json_response(['ok' => true, 'id' => $id, 'redirect' => base_url('/chart/' . $id)]);
        }

        // Chart-specific APIs
        if (preg_match('#^/api/charts/(\d+)(?:/([a-z-]+))?(?:/(\d+))?(?:/([a-z-]+))?$#', $path, $m)) {
            $chartId = (int) $m[1];
            $action = $m[2] ?? '';
            $subId = isset($m[3]) ? (int) $m[3] : 0;
            $subAction = $m[4] ?? '';

            if ($action === 'compute' && $method === 'GET') {
                $record = $repo->findById($chartId);
                if (!$record) {
                    json_response(['ok' => false, 'error' => 'Không tìm thấy lá số.'], 404);
                }
                $viewYear = isset($_GET['year']) ? max(1900, min(2100, (int) $_GET['year'])) : (int) $record['default_view_year'];
                $viewMonth = isset($_GET['month']) ? max(1, min(12, (int) $_GET['month'])) : null;
                $viewDay = isset($_GET['day']) ? max(1, min(30, (int) $_GET['day'])) : null;
                $chartData = TuViEngine::generate($record, $viewYear, $viewMonth, $viewDay);
                ob_start();
                $settings = $repo->getSettings();
                $isShareView = false;
                require SRC_ROOT . '/Views/partials/laso_board.php';
                $boardHtml = ob_get_clean();
                json_response([
                    'ok' => true,
                    'view_year' => $viewYear,
                    'meta' => $chartData['meta'],
                    'board_html' => $boardHtml,
                    'year_note' => $record['year_notes'][(string) $viewYear] ?? '',
                ]);
            }

            $requireCsrf();

            if (($action === '' && $method === 'PUT') || ($action === 'update' && $method === 'POST')) {
                $body = read_json_body();
                $repo->updateChart($chartId, $body);
                json_response(['ok' => true]);
            }

            if (($action === '' && $method === 'DELETE') || ($action === 'delete' && $method === 'POST')) {
                $repo->deleteChart($chartId);
                json_response(['ok' => true, 'redirect' => base_url('/')]);
            }

            if ($action === 'favorite' && $method === 'POST') {
                $isFav = $repo->toggleFavorite($chartId);
                json_response(['ok' => true, 'is_favorite' => $isFav]);
            }

            if ($action === 'notes' && $method === 'POST') {
                $body = read_json_body();
                $repo->saveNotes($chartId, $body);
                json_response(['ok' => true]);
            }

            if ($action === 'share' && $method === 'POST') {
                $body = read_json_body();
                $res = $repo->updateShareSettings(
                    $chartId,
                    !empty($body['share_enabled']),
                    !array_key_exists('share_include_summary', $body) || !empty($body['share_include_summary']),
                    !empty($body['regenerate'])
                );
                json_response(['ok' => true, 'share' => $res]);
            }

            if ($action === 'relations' && $subId === 0 && $method === 'POST') {
                $body = read_json_body();
                $relatedId = (int) ($body['related_chart_id'] ?? 0);
                $relType = (string) ($body['relation_type'] ?? 'Khác');
                $note = (string) ($body['note'] ?? '');
                $repo->addRelation($chartId, $relatedId, $relType, $note);
                json_response(['ok' => true, 'relations' => $repo->getRelations($chartId)]);
            }

            if ($action === 'relations' && $subId > 0 && ($method === 'DELETE' || ($method === 'POST' && $subAction === 'delete'))) {
                $repo->removeRelation($chartId, $subId);
                json_response(['ok' => true, 'relations' => $repo->getRelations($chartId)]);
            }
        }

        // Gemini AI Analyze
        if ($path === '/api/ai/analyze' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $chartId = (int) ($body['chart_id'] ?? 0);
            $viewYear = !empty($body['view_year']) ? (int) $body['view_year'] : (int) date('Y');
            $preset = (string) ($body['preset'] ?? 'overview');
            $prompt = (string) ($body['prompt'] ?? '');

            if ($chartId > 0) {
                $record = $repo->findById($chartId);
                if (!$record) {
                    json_response(['ok' => false, 'error' => 'Không tìm thấy lá số.'], 404);
                }
                $chartData = TuViEngine::generate($record, $viewYear);
            } elseif (!empty($body['quick_input']) && is_array($body['quick_input'])) {
                $chartData = TuViEngine::generate($body['quick_input'], $viewYear);
            } else {
                json_response(['ok' => false, 'error' => 'Thiếu dữ liệu lá số để phân tích.'], 400);
            }

            $result = GeminiService::analyze($chartData, $preset, $prompt);
            json_response($result, $result['ok'] ? 200 : 400);
        }

        // Groups API
        if ($path === '/api/groups' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $id = $repo->createGroup((string) ($body['name'] ?? ''), (string) ($body['color'] ?? '#8b4513'));
            json_response(['ok' => true, 'id' => $id, 'groups' => $repo->getGroups()]);
        }

        if (preg_match('#^/api/groups/(\d+)/(update|delete)$#', $path, $m) && $method === 'POST') {
            $requireCsrf();
            $gid = (int) $m[1];
            if ($m[2] === 'update') {
                $body = read_json_body();
                $repo->updateGroup($gid, (string) ($body['name'] ?? ''), (string) ($body['color'] ?? '#8b4513'));
            } else {
                $repo->deleteGroup($gid);
            }
            json_response(['ok' => true, 'groups' => $repo->getGroups()]);
        }

        // Settings API
        if ($path === '/api/settings/general' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $repo->saveSettings($body);
            json_response(['ok' => true]);
        }

        if ($path === '/api/settings/password' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $res = Auth::updatePassword(
                (string) ($body['current_password'] ?? ''),
                (string) ($body['new_password'] ?? '')
            );
            json_response($res, $res['ok'] ? 200 : 400);
        }

        // Backup Export / Import
        if ($path === '/api/backup/export' && $method === 'GET') {
            $data = $repo->exportAllJson();
            $filename = 'lasotuvi-backup-' . date('Ymd-His') . '.json';
            header('Content-Type: application/json; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
            exit;
        }

        if ($path === '/api/backup/import' && $method === 'POST') {
            $requireCsrf();
            $body = read_json_body();
            $res = $repo->importAllJson($body);
            json_response(['ok' => true] + $res);
        }

        json_response(['ok' => false, 'error' => 'API endpoint không tồn tại.'], 404);
    }

    // 4. PROTECTED ADMIN PAGES
    Auth::requireAdmin(false);
    $repo = new ChartRepository();
    $settings = $repo->getSettings();
    $groups = $repo->getGroups();

    if ($path === '/' || $path === '') {
        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'group_id' => !empty($_GET['group_id']) ? (int) $_GET['group_id'] : null,
            'favorite' => !empty($_GET['favorite']) ? 1 : 0,
            'tag' => trim((string) ($_GET['tag'] ?? '')),
            'main_star' => trim((string) ($_GET['main_star'] ?? '')),
        ];
        $charts = $repo->listCharts($filters);
        $allTags = $repo->getAllTags();
        $render('dashboard', [
            'pageTitle' => 'Danh bạ Lá Số Tử Vi',
            'activeNav' => 'dashboard',
            'charts' => $charts,
            'groups' => $groups,
            'allTags' => $allTags,
            'filters' => $filters,
            'settings' => $settings,
        ]);
    }

    if ($path === '/quick') {
        $input = [
            'full_name' => trim((string) ($_GET['full_name'] ?? 'Đương số xem nhanh')),
            'gender' => (($_GET['gender'] ?? 'M') === 'F') ? 'F' : 'M',
            'calendar_type' => (($_GET['calendar_type'] ?? 'solar') === 'lunar') ? 'lunar' : 'solar',
            'birth_year' => (int) ($_GET['birth_year'] ?? 1995),
            'birth_month' => (int) ($_GET['birth_month'] ?? 6),
            'birth_day' => (int) ($_GET['birth_day'] ?? 15),
            'birth_hour' => (int) ($_GET['birth_hour'] ?? 9),
            'birth_minute' => (int) ($_GET['birth_minute'] ?? 0),
            'lunar_is_leap' => !empty($_GET['lunar_is_leap']) ? 1 : 0,
        ];
        $viewYear = isset($_GET['year']) ? (int) $_GET['year'] : (int) date('Y');
        $viewMonth = isset($_GET['month']) ? max(1, min(12, (int) $_GET['month'])) : null;
        $viewDay = isset($_GET['day']) ? max(1, min(30, (int) $_GET['day'])) : null;
        $chartData = TuViEngine::generate($input, $viewYear, $viewMonth, $viewDay);
        $render('chart_detail', [
            'pageTitle' => 'Xem nhanh: ' . $chartData['meta']['full_name'],
            'activeNav' => 'quick',
            'isQuickMode' => true,
            'quickInput' => $input,
            'chartRecord' => null,
            'chartData' => $chartData,
            'relations' => [],
            'allCharts' => [],
            'groups' => $groups,
            'settings' => $settings,
            'starCatalog' => StarCatalog::getAllCatalogForClient(),
            'viewYear' => $viewYear,
        ]);
    }

    if (preg_match('#^/chart/(\d+)$#', $path, $m)) {
        $chartId = (int) $m[1];
        $chartRecord = $repo->findById($chartId);
        if (!$chartRecord) {
            http_response_code(404);
            $render('dashboard', [
                'pageTitle' => 'Không tìm thấy lá số',
                'activeNav' => 'dashboard',
                'charts' => $repo->listCharts(),
                'groups' => $groups,
                'allTags' => $repo->getAllTags(),
                'filters' => [],
                'settings' => $settings,
                'flashError' => 'Lá số #' . $chartId . ' không tồn tại hoặc đã bị xóa.',
            ]);
        }
        $viewYear = isset($_GET['year']) ? max(1900, min(2100, (int) $_GET['year'])) : (int) $chartRecord['default_view_year'];
        $viewMonth = isset($_GET['month']) ? max(1, min(12, (int) $_GET['month'])) : null;
        $viewDay = isset($_GET['day']) ? max(1, min(30, (int) $_GET['day'])) : null;
        $chartData = TuViEngine::generate($chartRecord, $viewYear, $viewMonth, $viewDay);
        $relations = $repo->getRelations($chartId);
        $allCharts = $repo->listCharts();

        $render('chart_detail', [
            'pageTitle' => $chartRecord['full_name'] . ' — Lá Số Tử Vi',
            'activeNav' => 'dashboard',
            'isQuickMode' => false,
            'quickInput' => null,
            'chartRecord' => $chartRecord,
            'chartData' => $chartData,
            'relations' => $relations,
            'allCharts' => $allCharts,
            'groups' => $groups,
            'settings' => $settings,
            'starCatalog' => StarCatalog::getAllCatalogForClient(),
            'viewYear' => $viewYear,
        ]);
    }

    if ($path === '/settings') {
        $render('settings', [
            'pageTitle' => 'Cài đặt hệ thống & Sao lưu',
            'activeNav' => 'settings',
            'groups' => $groups,
            'settings' => $settings,
        ]);
    }

    http_response_code(404);
    echo '404 — Không tìm thấy trang.';
} catch (\Throwable $e) {
    if (str_starts_with($path, '/api/')) {
        json_response(['ok' => false, 'error' => $e->getMessage()], 400);
    }
    http_response_code(500);
    echo '<h1>Đã xảy ra lỗi hệ thống</h1><pre>' . e($e->getMessage()) . '</pre>';
}
