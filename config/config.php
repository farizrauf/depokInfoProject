<?php
declare(strict_types=1);

define('APP_NAME', 'InfoDepok');
define('APP_TAGLINE', 'Portal informasi layanan dan potensi Kota Depok');

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'infodepok');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if (str_ends_with($basePath, '/admin')) {
    $basePath = rtrim(dirname($basePath), '/');
}

define('BASE_URL', $basePath === '' || $basePath === '/' ? '' : $basePath);
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

if (session_status() === PHP_SESSION_NONE) {
    $sessionPath = ROOT_PATH . '/storage/sessions';
    if (!is_dir($sessionPath)) {
        mkdir($sessionPath, 0775, true);
    }
    if (is_writable($sessionPath)) {
        session_save_path($sessionPath);
    }
    session_start();
}

date_default_timezone_set('Asia/Jakarta');
