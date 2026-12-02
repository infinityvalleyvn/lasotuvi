<?php
declare(strict_types=1);

/**
 * Cấu hình kết nối MySQL và thiết lập hệ thống.
 * Hỗ trợ tự động nhận diện LocalWP (socket / port 10049) và dễ dàng chỉnh sửa khi upload lên Hosting.
 */

$localWpSocket = (getenv('HOME') ?: '/Users/namtran')
    . '/Library/Application Support/Local/run/LaSoTuVi9/mysql/mysqld.sock';

$dbHost = getenv('LASOTUVI_DB_HOST') ?: '127.0.0.1';
$dbPort = getenv('LASOTUVI_DB_PORT') ?: (file_exists($localWpSocket) ? 10049 : 3306);
$dbName = getenv('LASOTUVI_DB_NAME') ?: 'local';
$dbUser = getenv('LASOTUVI_DB_USER') ?: 'root';
$dbPass = getenv('LASOTUVI_DB_PASS') ?: 'root';
$dbSocket = getenv('LASOTUVI_DB_SOCKET') ?: (file_exists($localWpSocket) ? $localWpSocket : '');

return [
    'app_name' => 'Lá Số Tử Vi Tân Biên',
    'timezone' => 'Asia/Ho_Chi_Minh',
    'db' => [
        'host' => $dbHost,
        'port' => (int) $dbPort,
        'dbname' => $dbName,
        'username' => $dbUser,
        'password' => $dbPass,
        'socket' => $dbSocket,
        'charset' => 'utf8mb4',
    ],
];
