<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<?php
$profile = $profile ?? [];
$articles = $articles ?? [];
$isOwner = $isOwner ?? false;
$profileErrors = $profileErrors ?? [];
$passwordErrors = $passwordErrors ?? [];
$profileOld = $profileOld ?? [];
$passwordOld = $passwordOld ?? [];

$username = (string) ($profile['username'] ?? '');
$displayName = trim((string) ($profile['display_name'] ?? '')) ?: $username;
$initial = $displayName !== '' ? mb_strtoupper(mb_substr($displayName, 0, 1)) : '?';
$bio = (string) ($profile['bio'] ?? '');
$profileDisplay = $profileOld['display_name'] ?? (($profile['display_name'] ?? '') !== '' ? $profile['display_name'] : $username);
$profileBio = $profileOld['bio'] ?? $bio;
$profileId = (int) ($profile['id'] ?? 0);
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
    </div>
</section>

<?php if ($isOwner): ?>
    <section class="profile-edit">
        <h3>Edit profile</h3>
        <p class="meta">Username and email cannot be changed.</p>

        <?php if (!empty($profileErrors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($profileErrors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="profile.php?id=<?= $profileId ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="profile">

            <label for="profile_username">Username</label>
            <input type="text" id="profile_username" value="<?= e($username) ?>" readonly>

            <label for="profile_email">Email</label>
            <input type="email" id="profile_email" value="<?= e($profile['email'] ?? '') ?>" readonly>

            <label for="display_name">Display name</label>
            <input type="text" id="display_name" name="display_name" value="<?= e($profileDisplay) ?>" maxlength="80" required>

            <label for="bio">Bio</label>
            <textarea id="bio" name="bio" rows="5" maxlength="1000"><?= e($profileBio) ?></textarea>

            <button type="submit">Save profile</button>
        </form>

        <h3>Change password</h3>

        <?php if (!empty($passwordErrors)): ?>
            <div class="errors">
                <ul>
                    <?php foreach ($passwordErrors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="profile.php?id=<?= $profileId ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="password">

            <label for="current_password">Current password</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>

            <label for="new_password">New password</label>
            <input type="password" id="new_password" name="new_password" autocomplete="new-password" required>

            <label for="new_password_confirm">Confirm new password</label>
            <input type="password" id="new_password_confirm" name="new_password_confirm" autocomplete="new-password" required>

            <button type="submit">Change password</button>
        </form>
    </section>
<?php endif; ?>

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
