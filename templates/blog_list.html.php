<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2>Articles</h2>
<p><?= (int) $pagination['total'] ?> article(s) in the blog.</p>

<?php if (empty($articles)): ?>
    <p>No articles yet. <a href="write.php">Write the first one</a>.</p>
<?php else: ?>
    <?php foreach ($articles as $article): ?>
        <article class="article-card">
            <?php if (!empty($article['thumbnail_path'])): ?>
                <img class="article-thumb" src="<?= e($article['thumbnail_path']) ?>" alt="<?= e($article['title']) ?>">
            <?php endif; ?>
            <h2><a href="article.php?id=<?= (int) $article['id'] ?>"><?= e($article['title']) ?></a></h2>
            <p class="meta">
                By <a href="profile.php?id=<?= (int) $article['user_id'] ?>"><?= e($article['author_name']) ?></a>
                on <?= e(format_datetime($article['created_at'])) ?>
            </p>
            <p><?= e(article_snippet($article['body'])) ?></p>
        </article>
    <?php endforeach; ?>

    <nav class="pagination" aria-label="Article pages">
        <?php if ((int) $pagination['page'] > 1): ?>
            <a href="blog.php?page=<?= (int) $pagination['page'] - 1 ?>">&larr; Newer</a>
        <?php endif; ?>
        <span>Page <?= (int) $pagination['page'] ?> of <?= (int) $pagination['pages'] ?></span>
        <?php if ((int) $pagination['page'] < (int) $pagination['pages']): ?>
            <a href="blog.php?page=<?= (int) $pagination['page'] + 1 ?>">Older &rarr;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
