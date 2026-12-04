<?php
declare(strict_types=1);

defined('BLOG_BOOTSTRAP') || exit;

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function valid_id(mixed $value): ?int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id === false ? null : (int) $id;
}

function is_post_method(string $method): bool
{
    return strtoupper($method) === 'POST';
}

function csrf_is_valid(?string $expected, ?string $actual): bool
{
    if ($expected === null || $expected === '' || $actual === null || $actual === '') {
        return false;
    }

    return hash_equals($expected, $actual);
}

function validate_registration(array $data): array
{
    $errors = [];
    $username = trim((string) ($data['username'] ?? ''));
    $email = trim((string) ($data['email'] ?? ''));
    $password = (string) ($data['password'] ?? '');
    $confirm = (string) ($data['password_confirm'] ?? '');

    if (mb_strlen($username) < 3 || mb_strlen($username) > 30 || !preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $errors['username'] = 'Username must be 3-30 characters using letters, numbers, or underscores.';
    }

    if ($email === '' || mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors['password'] = 'Password must be 8-72 characters.';
    }

    if ($password !== $confirm) {
        $errors['password_confirm'] = 'Passwords do not match.';
    }

    return $errors;
}

function validate_article(array $data): array
{
    $errors = [];
    $title = trim((string) ($data['title'] ?? ''));
    $body = (string) ($data['body'] ?? '');

    if (mb_strlen($title) < 5 || mb_strlen($title) > 200) {
        $errors['title'] = 'Title must be 5-200 characters.';
    }

    if (trim($body) === '' || mb_strlen($body) > 20000) {
        $errors['body'] = 'Article body is required and must be at most 20,000 characters.';
    }

    return $errors;
}

function validate_comment(array $data): array
{
    $errors = [];
    $text = trim((string) ($data['comment_text'] ?? ''));

    if (mb_strlen($text) < 1 || mb_strlen($text) > 2000) {
        $errors['comment_text'] = 'Comment must be 1-2,000 characters.';
    }

    return $errors;
}

function normalize_page(mixed $value): int
{
    $page = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $page === false ? 1 : (int) $page;
}

function article_snippet(string $body, int $length = 200): string
{
    $text = trim(strip_tags($body));

    if (mb_strlen($text) <= $length) {
        return $text;
    }

    return mb_substr($text, 0, $length - 1) . '…';
}

function allowed_image_mimes(): array
{
    return [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp',
    ];
}

function validate_upload_meta(array $file): array
{
    $errors = [];
    $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
    $size = (int) ($file['size'] ?? 0);
    $tmp = (string) ($file['tmp_name'] ?? '');
    $allowed = allowed_image_mimes();

    if ($error !== UPLOAD_ERR_OK) {
        return ['Upload failed.'];
    }

    if ($size <= 0 || $size > 5 * 1024 * 1024) {
        $errors[] = 'Each image must be 5 MB or smaller.';
    }

    if ($tmp === '' || !is_file($tmp)) {
        $errors[] = 'The uploaded file could not be read.';
        return $errors;
    }

    $mime = '';
    if (class_exists('finfo')) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detected = $finfo->file($tmp);
        if (is_string($detected)) {
            $mime = $detected;
        }
    } elseif (function_exists('mime_content_type')) {
        $mime = (string) mime_content_type($tmp);
    }

    if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPEG, PNG, GIF, and WebP images are allowed.';
    }

    if (getimagesize($tmp) === false) {
        $errors[] = 'The uploaded file is not a valid image.';
    }

    return $errors;
}

function user_can_manage_article(?array $user, array $article): bool
{
    if ($user === null) {
        return false;
    }

    return ($user['role'] ?? '') === 'admin' || (int) $user['id'] === (int) $article['user_id'];
}

function user_can_delete_comment(?array $user, array $comment): bool
{
    if ($user === null) {
        return false;
    }

    if (($user['role'] ?? '') === 'admin') {
        return true;
    }

    return (int) $user['id'] === (int) $comment['user_id']
        || (int) $user['id'] === (int) $comment['article_user_id'];
}

function format_datetime(?string $value): string
{
    if ($value === null || $value === '') {
        return '';
    }

    $timestamp = strtotime($value);

    return $timestamp === false ? '' : date('d M Y, H:i', $timestamp);
}
