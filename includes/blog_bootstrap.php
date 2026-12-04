<?php
declare(strict_types=1);

define('BLOG_BOOTSTRAP', true);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

ini_set('display_errors', '0');

if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

mb_internal_encoding('UTF-8');
date_default_timezone_set('UTC');

require __DIR__ . '/BlogSupport.php';
require __DIR__ . '/BlogFunctions.php';
require __DIR__ . '/BlogAuth.php';

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function render_error(int $status, string $message): void
{
    http_response_code($status);

    $title = 'Error ' . $status;
    $currentUser = $GLOBALS['currentUser'] ?? null;

    ob_start();
    include __DIR__ . '/../templates/blog_error.html.php';
    $output = ob_get_clean();

    include __DIR__ . '/../templates/blog_layout.html.php';
    exit;
}

set_exception_handler(function (Throwable $e): void {
    error_log('Unhandled blog exception: ' . $e->getMessage());

    try {
        render_error(500, 'A server error occurred.');
    } catch (Throwable $inner) {
        error_log('Error handler failed: ' . $inner->getMessage());
        http_response_code(500);
        echo 'A server error occurred.';
    }
});

$currentUser = null;

try {
    if (getenv('IS_DDEV_PROJECT') === 'true' || getenv('BLOG_DB_HOST') !== false) {
        // DDEV: the database service is reachable as `db`, not `localhost`.
        $dbHost = getenv('BLOG_DB_HOST') ?: 'db';
        $dbName = getenv('BLOG_DB_NAME') ?: 'week9';
        $dbUser = getenv('BLOG_DB_USER') ?: 'root';
        $dbPass = getenv('BLOG_DB_PASS') ?: 'root';
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPass
        );
    } else {
        // Non-DDEV setup: keep using the untouched legacy connection file.
        require __DIR__ . '/DatabaseConnection.php';
    }

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

    $currentUser = current_user();
    $GLOBALS['currentUser'] = $currentUser;
} catch (Throwable $e) {
    error_log('Blog bootstrap error: ' . $e->getMessage());
    $currentUser = null;
    $GLOBALS['currentUser'] = null;
    render_error(500, 'A server error occurred.');
}
