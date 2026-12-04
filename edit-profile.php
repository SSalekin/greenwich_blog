<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_login();

$profile = current_user();
$id = (int) $profile['id'];
$profileErrors = [];
$passwordErrors = [];
$profileOld = [
    'display_name' => $profile['display_name'] !== '' ? $profile['display_name'] : $profile['username'],
    'bio' => $profile['bio'] ?? '',
];
$passwordOld = [];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_post();
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'profile') {
        $profileOld['display_name'] = trim((string) ($_POST['display_name'] ?? ''));
        $profileOld['bio'] = trim((string) ($_POST['bio'] ?? ''));
        $profileErrors = validate_profile($_POST);

        if ($profileErrors === []) {
            update_user_profile($pdo, $id, $profileOld['display_name'], $profileOld['bio']);
            flash('success', 'Profile updated.');
            redirect('profile.php');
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
            redirect('profile.php');
        }

        http_response_code(422);
    } else {
        render_error(400, 'Unknown profile action.');
    }
}

$title = 'Edit profile';

ob_start();
include __DIR__ . '/templates/blog_profile_edit.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
