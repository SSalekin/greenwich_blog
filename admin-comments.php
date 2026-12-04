<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_admin();

$comments = all_comments_with_context($pdo);
$title = 'Manage comments';

ob_start();
include __DIR__ . '/templates/blog_admin_comments.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
