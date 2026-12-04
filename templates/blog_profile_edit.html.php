<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<?php
$profile = $profile ?? [];
$profileErrors = $profileErrors ?? [];
$passwordErrors = $passwordErrors ?? [];
$profileOld = $profileOld ?? [];

$username = (string) ($profile['username'] ?? '');
$displayName = trim((string) ($profile['display_name'] ?? '')) ?: $username;
$profileDisplay = $profileOld['display_name'] ?? (($profile['display_name'] ?? '') !== '' ? $profile['display_name'] : $username);
$profileBio = $profileOld['bio'] ?? (string) ($profile['bio'] ?? '');
?>
<h2>Edit profile</h2>
<p><a href="profile.php">Back to profile</a></p>

<section class="profile-edit">
    <h3>Profile details</h3>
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

    <form action="edit-profile.php" method="post">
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

    <form action="edit-profile.php" method="post">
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
