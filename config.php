<?php
/**
 * Database and app configuration.
 * Adjust DB_* values to match your XAMPP MySQL settings.
 */
declare(strict_types=1);

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'mini_ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/** Project root directory on server (folder containing this file) */
define('BASE_PATH', __DIR__);
/** Web path from site root e.g. /mini_ecommerce — change if you deploy elsewhere */
define('BASE_URL', '/mini_ecommerce');

/** Uploaded product images (web path) */
define('UPLOAD_DIR_FS', __DIR__ . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR . 'products');
define('UPLOAD_URL', BASE_URL . '/assets/images/products');

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

function redirect(string $path): void
{
    if (str_starts_with($path, 'http')) {
        header('Location: ' . $path);
    } else {
        header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    }
    exit;
}

function require_login(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('auth/login.php');
    }
}

function require_admin(): void
{
    require_login();
    if (($_SESSION['user_role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Access denied.');
    }
}

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function is_admin(): bool
{
    return ($_SESSION['user_role'] ?? '') === 'admin';
}

function h(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

function flash(string $key): ?string
{
    if (!empty($_SESSION['flash'][$key])) {
        $m = $_SESSION['flash'][$key];
        unset($_SESSION['flash'][$key]);
        return $m;
    }
    return null;
}

function set_flash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

/** Resolved URL for a product image file name stored in DB; falls back to placeholder. */
function product_image_url(?string $filename): string
{
    $base = basename((string) $filename);
    if ($base !== '' && $base !== '.' && is_file(UPLOAD_DIR_FS . DIRECTORY_SEPARATOR . $base)) {
        return UPLOAD_URL . '/' . rawurlencode($base);
    }
    return BASE_URL . '/assets/images/placeholder.svg';
}
