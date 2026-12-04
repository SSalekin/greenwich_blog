<?php
require __DIR__ . '/includes/blog_bootstrap.php';

if (is_logged_in()) {
    redirect('blog.php');
}

$errors = [];
$old = ['username' => '', 'email' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $old['username'] = trim((string) ($_POST['username'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $errors = validate_registration($_POST);

    $exists = username_or_email_exists($pdo, $old['username'], $old['email']);
    if ($exists['username']) {
        $errors['username'] = 'That username is already taken.';
    }
    if ($exists['email']) {
        $errors['email'] = 'That email is already registered.';
    }

    if ($errors === []) {
        try {
            $id = create_user(
                $pdo,
                $old['username'],
                $old['email'],
                password_hash((string) ($_POST['password'] ?? ''), PASSWORD_DEFAULT)
            );
            login_user($id);
            flash('success', 'Welcome to the blog!');
            redirect('blog.php');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors['username'] = 'That username or email is already taken.';
            } else {
                throw $e;
            }
        }
    }

    if ($errors !== []) {
        http_response_code(422);
    }
}

$title = 'Register';
$mode = 'register';

ob_start();
include __DIR__ . '/templates/blog_auth.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
