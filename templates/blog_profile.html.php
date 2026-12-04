<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<?php
$profile = $profile ?? [];
$articles = $articles ?? [];
$isOwner = $isOwner ?? false;

$username = (string) ($profile['username'] ?? '');
$displayName = trim((string) ($profile['display_name'] ?? '')) ?: $username;
$initial = $displayName !== '' ? mb_strtoupper(mb_substr($displayName, 0, 1)) : '?';
$bio = (string) ($profile['bio'] ?? '');
?>
<section class="profile-header">
    <div class="profile-avatar" aria-hidden="true"><?= e($initial) ?></div>
    <div class="profile-identity">
        <h2><?= e($displayName) ?></h2>
        <p class="meta">
            @<?= e($username) ?>
            · Joined <?= e(format_datetime($profile['created_at'] ?? null)) ?>
        </p>
        <?php if ($bio !== ''): ?>
            <p class="profile-bio"><?= nl2br(e($bio)) ?></p>
        <?php endif; ?>
        <p class="meta"><?= count($articles) ?> article<?= count($articles) === 1 ? '' : 's' ?></p>
        <?php if ($isOwner): ?>
            <p class="profile-actions">
                <a class="button-link" href="edit-profile.php">Edit profile</a>
            </p>
        <?php endif; ?>
    </div>
</section>

<section class="profile-articles">
    <h3>Articles by <?= e($displayName) ?></h3>

    <?php if (empty($articles)): ?>
        <p>
            <?= $isOwner ? 'You have not published any articles yet.' : 'No articles yet.' ?>
            <?php if ($isOwner): ?>
                <a href="write.php">Write one</a>.
            <?php endif; ?>
        </p>
    <?php else: ?>
        <?php foreach ($articles as $article): ?>
            <article class="article-card profile-article">
                <h3>
                    <a href="article.php?id=<?= (int) $article['id'] ?>"><?= e($article['title']) ?></a>
                </h3>
                <p class="meta">
                    <?= e(format_datetime($article['created_at'] ?? null)) ?>
                    · <?= (int) ($article['comment_count'] ?? 0) ?> comments
                    · <?= (int) ($article['image_count'] ?? 0) ?> images
                </p>
                <p><?= e(article_snippet((string) ($article['body'] ?? ''))) ?></p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
