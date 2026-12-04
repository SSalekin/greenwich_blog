<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<?php $search = $search ?? ''; ?>
<h2>Articles</h2>

<form action="blog.php" method="get" class="search-form" role="search">
    <label class="visually-hidden" for="article-search">Search articles</label>
    <input type="search" id="article-search" name="q" value="<?= e($search) ?>" placeholder="Search by title or author" maxlength="100">
    <button type="submit">Search</button>
    <?php if ($search !== ''): ?>
        <a class="search-clear" href="blog.php">Clear</a>
    <?php endif; ?>
</form>

<p>
    <?php if ($search !== ''): ?>
        <?= (int) $pagination['total'] ?> result<?= (int) $pagination['total'] === 1 ? '' : 's' ?> for &ldquo;<?= e($search) ?>&rdquo;.
    <?php else: ?>
        <?= (int) $pagination['total'] ?> article<?= (int) $pagination['total'] === 1 ? '' : 's' ?> in the blog.
    <?php endif; ?>
</p>

<?php if (empty($articles)): ?>
    <?php if ($search !== ''): ?>
        <p>No articles match &ldquo;<?= e($search) ?>&rdquo;. <a href="blog.php">Clear search</a>.</p>
    <?php else: ?>
        <p>No articles yet. <a href="write.php">Write the first one</a>.</p>
    <?php endif; ?>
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
            <a href="<?= e('blog.php?' . http_build_query(['page' => (int) $pagination['page'] - 1, 'q' => $search])) ?>">&larr; Newer</a>
        <?php endif; ?>
        <span>Page <?= (int) $pagination['page'] ?> of <?= (int) $pagination['pages'] ?></span>
        <?php if ((int) $pagination['page'] < (int) $pagination['pages']): ?>
            <a href="<?= e('blog.php?' . http_build_query(['page' => (int) $pagination['page'] + 1, 'q' => $search])) ?>">Older &rarr;</a>
        <?php endif; ?>
    </nav>
<?php endif; ?>
