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
$articles = articles_by_user($pdo, $id);
$title = $profile['display_name'] !== '' ? $profile['display_name'] : $profile['username'];

ob_start();
include __DIR__ . '/templates/blog_profile.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
