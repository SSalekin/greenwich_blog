<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<h2><?= $mode === 'register' ? 'Register' : 'Login' ?></h2>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="" method="post">
    <?= csrf_field() ?>

    <?php if ($mode === 'register'): ?>
        <label for="username">Username</label>
        <input type="text" id="username" name="username" value="<?= e($old['username'] ?? '') ?>" autocomplete="username" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" autocomplete="email" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="new-password" required>

        <label for="password_confirm">Confirm password</label>
        <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required>

        <button type="submit">Create account</button>
    <?php else: ?>
        <label for="login">Username or email</label>
        <input type="text" id="login" name="login" value="<?= e($old['login'] ?? '') ?>" autocomplete="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="current-password" required>

        <button type="submit">Log in</button>
    <?php endif; ?>
</form>

<p>
    <?php if ($mode === 'register'): ?>
        Already have an account? <a href="login.php">Log in</a>.
    <?php else: ?>
        Need an account? <a href="register.php">Register</a>.
    <?php endif; ?>
</p>
