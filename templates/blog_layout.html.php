<?php
defined('BLOG_BOOTSTRAP') || exit;

$currentUser = $currentUser ?? null;
$title = $title ?? 'IJDB Blog';
$output = $output ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="blog.css">
</head>
<body>
    <header>
        <h1>IJDB Blog</h1>
    </header>

    <nav>
        <ul>
            <li><a href="blog.php">Blog</a></li>
            <?php if ($currentUser !== null): ?>
                <li><a href="write.php">Write</a></li>
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <li><a href="admin.php">Admin</a></li>
                <?php endif; ?>
                <li class="nav-user"><?= e($currentUser['username'] ?? '') ?></li>
                <li>
                    <form action="logout.php" method="post" class="inline-form">
                        <?= csrf_field() ?>
                        <button type="submit">Logout</button>
                    </form>
                </li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <?php if ($flash = get_flash()): ?>
        <div class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endif; ?>

    <main>
        <?= $output ?>
    </main>

    <footer>&copy; IJDB <?= date('Y') ?></footer>
</body>
</html>
