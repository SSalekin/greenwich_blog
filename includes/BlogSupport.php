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

function validate_profile(array $data): array
{
    $errors = [];
    $displayName = trim((string) ($data['display_name'] ?? ''));
    $bio = trim((string) ($data['bio'] ?? ''));

    if (mb_strlen($displayName) < 1 || mb_strlen($displayName) > 80) {
        $errors['display_name'] = 'Display name must be 1-80 characters.';
    }

    if (mb_strlen($bio) > 1000) {
        $errors['bio'] = 'Bio must be at most 1,000 characters.';
    }

    return $errors;
}

function validate_password_change(array $data): array
{
    $errors = [];
    $current = (string) ($data['current_password'] ?? '');
    $new = (string) ($data['new_password'] ?? '');
    $confirm = (string) ($data['new_password_confirm'] ?? '');

    if ($current === '') {
        $errors['current_password'] = 'Enter your current password.';
    }

    if (strlen($new) < 8 || strlen($new) > 72) {
        $errors['new_password'] = 'New password must be 8-72 characters.';
    }

    if ($new !== $confirm) {
        $errors['new_password_confirm'] = 'New passwords do not match.';
    }

    return $errors;
}

function validate_contact(array $data): array
{
    $errors = [];
    $name = trim((string) ($data['name'] ?? ''));
    $email = trim((string) ($data['email'] ?? ''));
    $subject = trim((string) ($data['subject'] ?? ''));
    $message = trim((string) ($data['message'] ?? ''));

    if (mb_strlen($name) < 1 || mb_strlen($name) > 100) {
        $errors['name'] = 'Name must be 1-100 characters.';
    }

    if ($email === '' || mb_strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }

    if (mb_strlen($subject) < 3 || mb_strlen($subject) > 150) {
        $errors['subject'] = 'Subject must be 3-150 characters.';
    }

    if (mb_strlen($message) < 10 || mb_strlen($message) > 5000) {
        $errors['message'] = 'Message must be 10-5,000 characters.';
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

function upload_absolute_path(string $relativePath): string
{
    return dirname(__DIR__) . '/' . ltrim($relativePath, '/');
}

function store_uploaded_images(array $files, string $altText, string $uploadDir): array
{
    $names = $files['name'] ?? [];
    $errors = $files['error'] ?? [];
    $tmpNames = $files['tmp_name'] ?? [];
    $sizes = $files['size'] ?? [];

    if (!is_array($names)) {
        $names = [$names];
        $errors = [$errors];
        $tmpNames = [$tmpNames];
        $sizes = [$sizes];
    }

    $normalized = [];
    foreach ($names as $index => $name) {
        $error = (int) ($errors[$index] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            continue;
        }

        $normalized[] = [
            'name' => (string) $name,
            'error' => $error,
            'tmp_name' => (string) ($tmpNames[$index] ?? ''),
            'size' => (int) ($sizes[$index] ?? 0),
        ];
    }

    if ($normalized === []) {
        return ['images' => [], 'errors' => []];
    }

    if (count($normalized) > 5) {
        return ['images' => [], 'errors' => ['You may upload at most 5 images at a time.']];
    }

    $errors = [];
    foreach ($normalized as $file) {
        $fileErrors = validate_upload_meta($file);
        if ($fileErrors !== []) {
            $errors = array_merge($errors, $fileErrors);
        }
    }

    if ($errors !== []) {
        return ['images' => [], 'errors' => array_values(array_unique($errors))];
    }

    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
        return ['images' => [], 'errors' => ['The uploads directory is not writable.']];
    }

    $allowed = allowed_image_mimes();
    $images = [];
    $moved = [];

    foreach ($normalized as $file) {
        $mime = '';
        if (class_exists('finfo')) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $detected = $finfo->file($file['tmp_name']);
            if (is_string($detected)) {
                $mime = $detected;
            }
        } elseif (function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($file['tmp_name']);
        }

        $extension = $allowed[$mime] ?? '';
        if ($extension === '') {
            $errors[] = 'Only JPEG, PNG, GIF, and WebP images are allowed.';
            break;
        }

        $storedName = bin2hex(random_bytes(16)) . '.' . $extension;
        $destination = rtrim($uploadDir, '/') . '/' . $storedName;

        $ok = is_uploaded_file($file['tmp_name'])
            ? move_uploaded_file($file['tmp_name'], $destination)
            : rename($file['tmp_name'], $destination);

        if (!$ok) {
            $errors[] = 'The uploaded image could not be saved.';
            break;
        }

        $moved[] = $destination;
        $images[] = [
            'file_path' => 'uploads/' . $storedName,
            'original_name' => basename($file['name']),
            'mime_type' => $mime,
            'file_size' => $file['size'],
            'alt_text' => mb_substr($altText, 0, 255),
        ];
    }

    if ($errors !== []) {
        foreach ($moved as $path) {
            delete_uploaded_file($path);
        }

        return ['images' => [], 'errors' => array_values(array_unique($errors))];
    }

    return ['images' => $images, 'errors' => []];
}

function delete_uploaded_file(string $absolutePath): void
{
    if (is_file($absolutePath) && !@unlink($absolutePath)) {
        error_log('Unable to delete uploaded file: ' . $absolutePath);
    }
}

function delete_uploaded_files(array $absolutePaths): void
{
    foreach ($absolutePaths as $path) {
        delete_uploaded_file((string) $path);
    }
}

function contact_admin_email(): string
{
    $email = (string) (getenv('CONTACT_ADMIN_EMAIL') ?: 'admin@example.com');

    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : 'admin@example.com';
}

function send_contact_email(array $data): bool
{
    $to = contact_admin_email();
    $name = trim(str_replace(["\r", "\n"], ' ', (string) ($data['name'] ?? '')));
    $email = trim((string) ($data['email'] ?? ''));
    $subject = trim(str_replace(["\r", "\n"], ' ', (string) ($data['subject'] ?? '')));
    $message = trim((string) ($data['message'] ?? ''));

    $from = (string) (getenv('CONTACT_FROM_EMAIL') ?: 'no-reply@localhost');
    $from = str_replace(["\r", "\n"], '', $from);

    $body = "New contact message from Greenwich Blog\n\n";
    $body .= "Name: {$name}\n";
    $body .= "Email: {$email}\n";
    $body .= "Subject: {$subject}\n\n";
    $body .= "Message:\n{$message}\n";

    $headers = implode("\r\n", [
        'From: Greenwich Blog <' . $from . '>',
        'Reply-To: ' . $email,
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . phpversion(),
    ]);

    return mail($to, '[Greenwich Blog] ' . $subject, $body, $headers);
}

function contact_rate_limited(): bool
{
    $lastSent = (int) ($_SESSION['contact_last_sent'] ?? 0);

    return $lastSent > 0 && (time() - $lastSent) < 60;
}
