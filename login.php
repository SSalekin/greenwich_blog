<?php
require __DIR__ . '/includes/blog_bootstrap.php';

if (is_logged_in()) {
    redirect('blog.php');
}

$errors = [];
$old = ['login' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $old['login'] = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $user = find_user_by_login($pdo, $old['login']);

    if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
        $errors['login'] = 'Invalid username or password.';
        http_response_code(422);
    } else {
        if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            blog_query($pdo, 'UPDATE users SET password_hash = :hash WHERE id = :id', [
                ':hash' => $newHash,
                ':id' => (int) $user['id'],
            ]);
        }

        login_user((int) $user['id']);
        flash('success', 'Welcome back!');
        redirect('blog.php');
    }
}

$title = 'Login';
$mode = 'login';

ob_start();
include __DIR__ . '/templates/blog_auth.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
