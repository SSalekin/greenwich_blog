<?php
declare(strict_types=1);

$dsn = getenv('BLOG_TEST_DSN') ?: 'mysql:host=localhost;dbname=week9_test;charset=utf8mb4';
$pdo = new PDO($dsn, getenv('BLOG_TEST_USER') ?: 'root', getenv('BLOG_TEST_PASS') ?: '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

function reset_db(PDO $pdo): void
{
    $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
    foreach (['images', 'comments', 'articles', 'users'] as $table) {
        $pdo->exec("TRUNCATE TABLE {$table}");
    }
    $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
}
