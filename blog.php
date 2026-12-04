<?php
require __DIR__ . '/includes/blog_bootstrap.php';

$page = normalize_page($_GET['page'] ?? null);
$search = trim((string) ($_GET['q'] ?? ''));
$search = mb_substr($search, 0, 100);
$pagination = paginated_articles($pdo, $page, 10, $search);
$articles = $pagination['items'];
$title = $search !== '' ? 'Search: ' . $search : 'Blog';

ob_start();
include __DIR__ . '/templates/blog_list.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
