<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    require_post();
    verify_csrf();

    $id = valid_id($_POST['id'] ?? null);
    if ($id === null) {
        render_error(404, 'User not found.');
    }

    $user = find_user_by_id($pdo, $id);
    if ($user === null) {
        render_error(404, 'User not found.');
    }

    $me = current_user();
    if ($me !== null && (int) $me['id'] === $id) {
        flash('error', 'You cannot modify your own account.');
        redirect('admin-users.php');
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'role') {
        $role = (string) ($_POST['role'] ?? '');
        if (!in_array($role, ['user', 'admin'], true)) {
            flash('error', 'Invalid role.');
            redirect('admin-users.php');
        }

        if ($user['role'] === 'admin' && $role === 'user' && count_admins($pdo) <= 1) {
            flash('error', 'You cannot remove the last admin.');
            redirect('admin-users.php');
        }

        set_user_role($pdo, $id, $role);
        flash('success', 'User role updated.');
        redirect('admin-users.php');
    }

    if ($action === 'delete') {
        if ($user['role'] === 'admin' && count_admins($pdo) <= 1) {
            flash('error', 'You cannot delete the last admin.');
            redirect('admin-users.php');
        }

        $paths = user_image_paths($pdo, $id);
        delete_user($pdo, $id);
        delete_uploaded_files(array_map('upload_absolute_path', $paths));
        flash('success', 'User deleted.');
        redirect('admin-users.php');
    }

    flash('error', 'Unknown action.');
    redirect('admin-users.php');
}

$users = all_users_with_counts($pdo);
$title = 'Manage users';

ob_start();
include __DIR__ . '/templates/blog_admin_users.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
