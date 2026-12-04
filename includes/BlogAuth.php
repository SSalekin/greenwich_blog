<?php
declare(strict_types=1);

defined('BLOG_BOOTSTRAP') || exit;

function current_user(): ?array
{
    global $pdo;

    if (array_key_exists('__blog_current_user', $GLOBALS)) {
        return $GLOBALS['__blog_current_user'];
    }

    if (!isset($_SESSION['user_id'])) {
        $GLOBALS['__blog_current_user'] = null;
        return null;
    }

    $user = find_user_by_id($pdo, (int) $_SESSION['user_id']);
    if ($user === null) {
        unset($_SESSION['user_id']);
    }
    $GLOBALS['__blog_current_user'] = $user ?: null;

    return $GLOBALS['__blog_current_user'];
}

function reset_current_user_cache(): void
{
    unset($GLOBALS['__blog_current_user']);
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function is_admin(): bool
{
    $user = current_user();

    return $user !== null && ($user['role'] ?? '') === 'admin';
}

function login_user(int $id): void
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $id;
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    reset_current_user_cache();
}

function logout_user(): void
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

    if (session_status() === PHP_SESSION_ACTIVE) {
        session_destroy();
    }

    reset_current_user_cache();
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        render_error(403, 'You do not have permission to access this page.');
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $expected = $_SESSION['csrf_token'] ?? null;
    $actual = $_POST['csrf_token'] ?? null;

    if (!csrf_is_valid($expected, $actual)) {
        render_error(419, 'Your form session expired. Please try again.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

function is_owner_or_admin(array $article): bool
{
    return user_can_manage_article(current_user(), $article);
}

function can_delete_comment(array $comment): bool
{
    return user_can_delete_comment(current_user(), $comment);
}

function require_post(): void
{
    if (!is_post_method($_SERVER['REQUEST_METHOD'] ?? 'GET')) {
        render_error(405, 'Method not allowed.');
    }
}
