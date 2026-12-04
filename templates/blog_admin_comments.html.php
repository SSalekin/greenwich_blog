<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2>Manage comments</h2>
<p><a href="admin.php">Back to dashboard</a></p>

<table>
    <thead>
        <tr><th>ID</th><th>Comment</th><th>Author</th><th>Article</th><th>Created</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($comments as $comment): ?>
            <tr>
                <td><?= (int) $comment['id'] ?></td>
                <td><?= e($comment['comment_text']) ?></td>
                <td><?= e($comment['author_name']) ?></td>
                <td><a href="article.php?id=<?= (int) $comment['article_id'] ?>"><?= e($comment['article_title']) ?></a></td>
                <td><?= e(format_datetime($comment['created_at'])) ?></td>
                <td>
                    <form action="delete-comment.php" method="post" class="action-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $comment['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
