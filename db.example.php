<?php
// Example database configuration.
// Copy this file to db.php and update your credentials.

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli(
    'localhost',
    'YOUR_DATABASE_USERNAME',
    'YOUR_DATABASE_PASSWORD',
    'progear'
);

$conn->set_charset('utf8mb4');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS'])
    ]);
    session_start();
}

if (!isset($_SESSION['last_activity'])) {
    $_SESSION['last_activity'] = time();
}

if (time() - (int)$_SESSION['last_activity'] > 1800) {
    $_SESSION = [];
    session_regenerate_id(true);
}

$_SESSION['last_activity'] = time();

function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_check(): void {
    $token = $_POST['csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if (!$token || !hash_equals($_SESSION['csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid security token. Refresh and try again.');
    }
}

function require_user(): int {
    if (empty($_SESSION['user_id'])) {
        header('Location: /ProGear/pages/login.html');
        exit;
    }
    return (int)$_SESSION['user_id'];
}

function require_admin(): int {
    if (empty($_SESSION['admin_id'])) {
        header('Location: /ProGear/admin/login.php');
        exit;
    }
    return (int)$_SESSION['admin_id'];
}

function json_response(array $data, int $status = 200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function is_ajax(): bool {
    return strtolower($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json'
        || strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
}