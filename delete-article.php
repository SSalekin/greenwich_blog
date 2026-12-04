<?php
require __DIR__ . '/includes/blog_bootstrap.php';

require_post();
require_login();
verify_csrf();

$id = valid_id($_POST['id'] ?? null);
if ($id === null) {
    render_error(404, 'Article not found.');
}

$article = get_article($pdo, $id);
if ($article === null) {
    render_error(404, 'Article not found.');
}

if (!is_owner_or_admin($article)) {
    render_error(403, 'You cannot delete this article.');
}

$paths = article_image_paths($pdo, $id);
delete_article($pdo, $id);

foreach ($paths as $path) {
    delete_uploaded_file(upload_absolute_path($path));
}

flash('success', 'Article deleted.');
redirect('blog.php');
