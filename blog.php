<?php
require __DIR__ . '/includes/blog_bootstrap.php';

$page = normalize_page($_GET['page'] ?? null);
$pagination = paginated_articles($pdo, $page, 10);
$articles = $pagination['items'];
$title = 'Blog';

ob_start();
include __DIR__ . '/templates/blog_list.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
