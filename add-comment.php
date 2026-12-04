<?php
require __DIR__ . '/includes/blog_bootstrap.php';

require_post();
require_login();
verify_csrf();

$articleId = valid_id($_POST['article_id'] ?? null);
if ($articleId === null) {
    render_error(404, 'Article not found.');
}

$article = get_article($pdo, $articleId);
if ($article === null) {
    render_error(404, 'Article not found.');
}

$errors = validate_comment($_POST);

if ($errors !== []) {
    http_response_code(422);

    $images = article_images($pdo, $articleId);
    $comments = article_comments($pdo, $articleId);
    $commentErrors = $errors;
    $commentOld = $_POST;
    $title = $article['title'];

    ob_start();
    include __DIR__ . '/templates/blog_article.html.php';
    $output = ob_get_clean();

    include __DIR__ . '/templates/blog_layout.html.php';
    exit;
}

create_comment($pdo, $articleId, (int) current_user()['id'], trim((string) $_POST['comment_text']));
flash('success', 'Comment posted.');
redirect('article.php?id=' . $articleId);
