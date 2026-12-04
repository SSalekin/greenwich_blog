<?php
declare(strict_types=1);

function render_tpl(string $file, array $vars): string
{
    extract($vars, EXTR_SKIP);
    ob_start();
    require dirname(__DIR__, 2) . '/templates/' . $file;

    return ob_get_clean();
}

test('layout escapes title and renders guest navigation', function () {
    $_SESSION = [];
    $html = render_tpl('blog_layout.html.php', [
        'title' => '<script>x</script>', 'output' => '<p>Hello</p>', 'currentUser' => null,
    ]);
    assert_contains('&lt;script&gt;x&lt;/script&gt;', $html);
    assert_contains('<p>Hello</p>', $html);
    assert_contains('login.php', $html);
    assert_contains('register.php', $html);
    assert_false(str_contains($html, 'admin.php'));
});

test('layout shows admin link and logout form for an admin', function () {
    $_SESSION = [];
    $html = render_tpl('blog_layout.html.php', [
        'title' => 'Home', 'output' => '', 'currentUser' => ['id' => 1, 'username' => 'root', 'role' => 'admin'],
    ]);
    assert_contains('admin.php', $html);
    assert_contains('logout.php', $html);
    assert_contains('root', $html);
});

test('error template escapes the message', function () {
    $html = render_tpl('blog_error.html.php', ['status' => 404, 'message' => '<b>Missing</b>']);
    assert_contains('&lt;b&gt;Missing&lt;/b&gt;', $html);
    assert_contains('404', $html);
});

test('blog list renders escaped cards and pagination', function () {
    $html = render_tpl('blog_list.html.php', [
        'articles' => [[
            'id' => 1, 'title' => '<b>T</b>', 'body' => '<script>x</script>',
            'author_name' => 'alice', 'created_at' => '2026-01-01 10:00:00',
            'thumbnail_path' => null,
        ]],
        'pagination' => ['total' => 12, 'page' => 1, 'pages' => 2],
    ]);
    assert_contains('&lt;b&gt;T&lt;/b&gt;', $html);
    assert_false(str_contains($html, '<script>'));
    assert_contains('page=2', $html);
});

test('article view renders escaped body, images, and comments', function () {
    $html = render_tpl('blog_article.html.php', [
        'article' => ['id' => 1, 'title' => 'T', 'body' => "Line1\nLine2", 'author_name' => 'alice',
                      'author_email' => 'a@example.com', 'created_at' => '2026-01-01 10:00:00', 'user_id' => 1],
        'images' => [['id' => 1, 'file_path' => 'uploads/x.png', 'alt_text' => '<alt>']],
        'comments' => [],
        'currentUser' => null,
        'commentErrors' => [],
        'commentOld' => [],
    ]);
    assert_contains('uploads/x.png', $html);
    assert_contains('&lt;alt&gt;', $html);
    assert_contains("Line1<br", $html);
});

test('auth form repopulates and escapes old values', function () {
    $html = render_tpl('blog_auth.html.php', [
        'mode' => 'register',
        'errors' => ['username' => 'Invalid <username>'],
        'old' => ['username' => '<script>x</script>', 'email' => 'a@b.com'],
    ]);
    assert_contains('&lt;script&gt;x&lt;/script&gt;', $html);
    assert_contains('Invalid &lt;username&gt;', $html);
    assert_contains('name="password_confirm"', $html);
});

test('article form escapes old values and includes csrf', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_form.html.php', [
        'mode' => 'create', 'article' => null, 'images' => [],
        'errors' => ['title' => 'Bad <title>'],
        'old' => ['title' => '<script>x</script>', 'body' => 'Body'],
    ]);
    assert_contains('&lt;script&gt;x&lt;/script&gt;', $html);
    assert_contains('Bad &lt;title&gt;', $html);
    assert_contains('name="csrf_token"', $html);
});
