<?php
defined('BLOG_BOOTSTRAP') || exit;

$currentUser = $currentUser ?? null;
$title = $title ?? 'Greenwich Blog';
$output = $output ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Greenwich Blog</title>
    <link rel="stylesheet" href="blog.css">
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="wordmark" href="blog.php">Greenwich Blog</a>
            <span class="tagline">Stories, ideas, and notes</span>
        </div>
    </header>

    <nav class="site-nav" aria-label="Main navigation">
        <ul class="nav-inner">
            <li><a href="blog.php">Articles</a></li>
            <li><a href="contact.php">Contact</a></li>
            <?php if ($currentUser !== null): ?>
                <li><a href="write.php">Write</a></li>
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <li><a href="admin.php">Admin</a></li>
                <?php endif; ?>
                <li class="nav-user"><a href="profile.php"><?= e($currentUser['username'] ?? '') ?></a></li>
                <li>
                    <form action="logout.php" method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <button type="submit">Log out</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a href="login.php">Log in</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <?php if ($flash = get_flash()): ?>
        <div class="flash flash-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <main class="site-main">
        <?= $output ?>
    </main>

    <footer class="site-footer">&copy; <?= date('Y') ?> Greenwich Blog</footer>
</body>
</html>
