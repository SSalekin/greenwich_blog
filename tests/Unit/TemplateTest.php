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
