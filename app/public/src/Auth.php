<?php
declare(strict_types=1);

namespace App;

/**
 * Xác thực và quản lý phiên đăng nhập Admin.
 */
final class Auth
{
    public static function check(): bool
    {
        return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    }

    public static function username(): string
    {
        return (string) ($_SESSION['admin_username'] ?? 'admin');
    }

    public static function attempt(string $username, string $password): bool
    {
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT setting_key, setting_value FROM settings WHERE setting_key IN ("admin_username", "admin_password_hash")');
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $storedUser = 'admin';
        $storedHash = '';
        foreach ($rows as $row) {
            if ($row['setting_key'] === 'admin_username') {
                $storedUser = (string) $row['setting_value'];
            } elseif ($row['setting_key'] === 'admin_password_hash') {
                $storedHash = (string) $row['setting_value'];
            }
        }

        if ($storedHash === '' || $username !== $storedUser) {
            return false;
        }

        if (!password_verify($password, $storedHash)) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $storedUser;
        csrf_token();
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                (bool) $params['secure'],
                (bool) $params['httponly']
            );
        }
        session_destroy();
    }

    public static function requireAdmin(bool $isApi = false): void
    {
        if (self::check()) {
            return;
        }
        if ($isApi) {
            json_response(['ok' => false, 'error' => 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'], 401);
        }
        header('Location: ' . base_url('/login'));
        exit;
    }

    public static function updatePassword(string $currentPassword, string $newPassword): array
    {
        if (mb_strlen($newPassword) < 6) {
            return ['ok' => false, 'error' => 'Mật khẩu mới phải có ít nhất 6 ký tự.'];
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT setting_value FROM settings WHERE setting_key = "admin_password_hash"');
        $stmt->execute();
        $hash = (string) $stmt->fetchColumn();

        if (!password_verify($currentPassword, $hash)) {
            return ['ok' => false, 'error' => 'Mật khẩu hiện tại không chính xác.'];
        }

        $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $upd = $pdo->prepare('UPDATE settings SET setting_value = :v WHERE setting_key = "admin_password_hash"');
        $upd->execute([':v' => $newHash]);

        return ['ok' => true];
    }
}
