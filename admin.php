<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_admin();

$counts = [
    'users' => count_users($pdo),
    'articles' => count_articles($pdo),
    'comments' => count_comments($pdo),
    'images' => count_images($pdo),
];
$recentArticles = latest_articles($pdo, 5);
$recentComments = latest_comments($pdo, 5);
$title = 'Admin dashboard';

ob_start();
include __DIR__ . '/templates/blog_admin_dashboard.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
