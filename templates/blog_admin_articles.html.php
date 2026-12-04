<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2>Manage articles</h2>
<p><a href="admin.php">Back to dashboard</a></p>

<table>
    <thead>
        <tr><th>ID</th><th>Title</th><th>Author</th><th>Created</th><th>Comments</th><th>Images</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($articles as $article): ?>
            <tr>
                <td><?= (int) $article['id'] ?></td>
                <td><a href="article.php?id=<?= (int) $article['id'] ?>"><?= e($article['title']) ?></a></td>
                <td><?= e($article['author_name']) ?></td>
                <td><?= e(format_datetime($article['created_at'])) ?></td>
                <td><?= (int) $article['comment_count'] ?></td>
                <td><?= (int) $article['image_count'] ?></td>
                <td>
                    <a href="edit-article.php?id=<?= (int) $article['id'] ?>">Edit</a>
                    <form action="delete-article.php" method="post" class="action-form">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
