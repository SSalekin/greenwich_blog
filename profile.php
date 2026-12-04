<?php
require __DIR__ . '/includes/blog_bootstrap.php';

$hasId = array_key_exists('id', $_GET);
$id = valid_id($_GET['id'] ?? null);

if ($hasId && $id === null) {
    render_error(404, 'User not found.');
}

if ($id === null) {
    if (!is_logged_in()) {
        flash('error', 'Please log in to view your profile.');
        redirect('login.php');
    }

    $id = (int) current_user()['id'];
}

$profile = find_user_by_id($pdo, $id);
if ($profile === null) {
    render_error(404, 'User not found.');
}

$isOwner = is_logged_in() && (int) current_user()['id'] === $id;
$profileErrors = [];
$passwordErrors = [];
$profileOld = [
    'display_name' => $profile['display_name'] !== '' ? $profile['display_name'] : $profile['username'],
    'bio' => $profile['bio'] ?? '',
];
$passwordOld = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_post();

    if (!is_logged_in()) {
        flash('error', 'Please log in to edit your profile.');
        redirect('login.php');
    }

    if (!$isOwner) {
        render_error(403, 'You cannot edit this profile.');
    }

    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'profile') {
        $profileOld['display_name'] = trim((string) ($_POST['display_name'] ?? ''));
        $profileOld['bio'] = trim((string) ($_POST['bio'] ?? ''));
        $profileErrors = validate_profile($_POST);

        if ($profileErrors === []) {
            update_user_profile($pdo, $id, $profileOld['display_name'], $profileOld['bio']);
            flash('success', 'Profile updated.');
            redirect('profile.php?id=' . $id);
        }

        http_response_code(422);
    } elseif ($action === 'password') {
        $passwordErrors = validate_password_change($_POST);

        if ($passwordErrors === []) {
            $current = (string) ($_POST['current_password'] ?? '');
            if (!password_verify($current, (string) $profile['password_hash'])) {
                $passwordErrors['current_password'] = 'Your current password is incorrect.';
            }
        }

        if ($passwordErrors === []) {
            update_user_password($pdo, $id, password_hash((string) $_POST['new_password'], PASSWORD_DEFAULT));
            flash('success', 'Password changed.');
            redirect('profile.php?id=' . $id);
        }

        http_response_code(422);
    } else {
        render_error(400, 'Unknown profile action.');
    }
}

$articles = articles_by_user($pdo, $id);
$title = $profile['display_name'] !== '' ? $profile['display_name'] : $profile['username'];

ob_start();
include __DIR__ . '/templates/blog_profile.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
