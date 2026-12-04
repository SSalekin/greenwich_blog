<?php
require __DIR__ . '/includes/blog_bootstrap.php';

require_post();
require_login();
verify_csrf();

$id = valid_id($_POST['id'] ?? null);
$comment = $id === null ? null : get_comment($pdo, $id);

if ($comment === null) {
    render_error(404, 'Comment not found.');
}

if (!can_delete_comment($comment)) {
    render_error(403, 'You cannot delete this comment.');
}

delete_comment($pdo, $id);
flash('success', 'Comment deleted.');
redirect('article.php?id=' . (int) $comment['article_id']);
