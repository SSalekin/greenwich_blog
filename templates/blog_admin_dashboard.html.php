<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2>Admin dashboard</h2>

<ul class="admin-nav">
    <li><a href="admin-users.php">Manage users</a></li>
    <li><a href="admin-articles.php">Manage articles</a></li>
    <li><a href="admin-comments.php">Manage comments</a></li>
</ul>

<table>
    <tr><th>Users</th><th>Articles</th><th>Comments</th><th>Images</th></tr>
    <tr>
        <td><?= (int) $counts['users'] ?></td>
        <td><?= (int) $counts['articles'] ?></td>
        <td><?= (int) $counts['comments'] ?></td>
        <td><?= (int) $counts['images'] ?></td>
    </tr>
</table>

<h3>Recent articles</h3>
<?php if (empty($recentArticles)): ?>
    <p>No articles yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($recentArticles as $article): ?>
            <li>
                <a href="article.php?id=<?= (int) $article['id'] ?>"><?= e($article['title']) ?></a>
                by <?= e($article['author_name']) ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<h3>Recent comments</h3>
<?php if (empty($recentComments)): ?>
    <p>No comments yet.</p>
<?php else: ?>
    <ul>
        <?php foreach ($recentComments as $comment): ?>
            <li>
                <?= e($comment['comment_text']) ?>
                by <?= e($comment['author_name']) ?>
                on <a href="article.php?id=<?= (int) $comment['article_id'] ?>"><?= e($comment['article_title']) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
