<?php
require __DIR__ . '/includes/blog_bootstrap.php';

$id = valid_id($_GET['id'] ?? null);
if ($id === null) {
    render_error(404, 'Article not found.');
}

$article = get_article($pdo, $id);
if ($article === null) {
    render_error(404, 'Article not found.');
}

$images = article_images($pdo, $id);
$comments = article_comments($pdo, $id);
$commentErrors = [];
$commentOld = [];
$title = $article['title'];

ob_start();
include __DIR__ . '/templates/blog_article.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
