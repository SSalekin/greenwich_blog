<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<article>
    <h2><?= e($article['title']) ?></h2>
    <p class="meta">
        By <a href="profile.php?id=<?= (int) $article['user_id'] ?>"><?= e($article['author_name']) ?></a>
        on <?= e(format_datetime($article['created_at'])) ?>
    </p>

    <?php if (user_can_manage_article($currentUser, $article)): ?>
        <div class="article-actions">
            <a class="button-link" href="edit-article.php?id=<?= (int) $article['id'] ?>">Edit</a>
            <form action="delete-article.php" method="post" class="action-form">
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int) $article['id'] ?>">
                <button type="submit">Delete article</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="article-body"><?= nl2br(e($article['body'])) ?></div>

    <?php if (!empty($images)): ?>
        <div class="article-images">
            <?php foreach ($images as $image): ?>
                <img src="<?= e($image['file_path']) ?>" alt="<?= e($image['alt_text'] !== '' ? $image['alt_text'] : $article['title']) ?>">
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</article>

<section class="comments">
    <h3>Comments (<?= count($comments) ?>)</h3>

    <?php if (empty($comments)): ?>
        <p>No comments yet.</p>
    <?php endif; ?>

    <?php foreach ($comments as $comment): ?>
        <div class="comment">
            <p class="meta">
                <strong><a href="profile.php?id=<?= (int) $comment['user_id'] ?>"><?= e($comment['author_name']) ?></a></strong>
                on <?= e(format_datetime($comment['created_at'])) ?>
            </p>
            <p><?= nl2br(e($comment['comment_text'])) ?></p>
            <?php if (user_can_delete_comment($currentUser, $comment)): ?>
                <form action="delete-comment.php" method="post" class="action-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int) $comment['id'] ?>">
                    <button type="submit">Delete comment</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php if ($currentUser !== null): ?>
        <form action="add-comment.php" method="post" class="comment-form">
            <input type="hidden" name="article_id" value="<?= (int) $article['id'] ?>">
            <?= csrf_field() ?>

            <?php if (!empty($commentErrors)): ?>
                <div class="errors">
                    <ul>
                        <?php foreach ($commentErrors as $error): ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <label for="comment_text">Add a comment</label>
            <textarea id="comment_text" name="comment_text" rows="4"><?= e($commentOld['comment_text'] ?? '') ?></textarea>
            <div class="form-actions">
                <button type="submit">Post comment</button>
            </div>
        </form>
    <?php else: ?>
        <p><a href="login.php">Log in</a> to comment.</p>
    <?php endif; ?>
</section>
