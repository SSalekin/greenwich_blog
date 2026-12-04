<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_admin();

$articles = all_articles_with_counts($pdo);
$title = 'Manage articles';

ob_start();
include __DIR__ . '/templates/blog_admin_articles.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
