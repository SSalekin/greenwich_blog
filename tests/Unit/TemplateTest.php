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

test('admin users table renders role controls and escapes values', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_admin_users.html.php', [
        'users' => [['id' => 2, 'username' => '<b>bob</b>', 'email' => 'b@example.com',
                     'role' => 'user', 'created_at' => '2026-01-01 10:00:00',
                     'article_count' => 3, 'comment_count' => 1]],
    ]);
    assert_contains('&lt;b&gt;bob&lt;/b&gt;', $html);
    assert_contains('name="role"', $html);
    assert_contains('value="delete"', $html);
});

test('admin dashboard renders counts and recent items escaped', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_admin_dashboard.html.php', [
        'counts' => ['users' => 2, 'articles' => 3, 'comments' => 4, 'images' => 5],
        'recentArticles' => [['id' => 1, 'title' => '<b>A</b>', 'author_name' => 'alice']],
        'recentComments' => [['id' => 1, 'comment_text' => '<script>C</script>', 'author_name' => 'bob',
                              'article_id' => 1, 'article_title' => '<i>T</i>']],
    ]);
    assert_contains('&lt;b&gt;A&lt;/b&gt;', $html);
    assert_contains('&lt;script&gt;C&lt;/script&gt;', $html);
    assert_contains('&lt;i&gt;T&lt;/i&gt;', $html);
});

test('admin article and comment tables escape content', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $articles = render_tpl('blog_admin_articles.html.php', [
        'articles' => [['id' => 1, 'title' => '<b>Title</b>', 'author_name' => '<i>alice</i>',
                        'created_at' => '2026-01-01 10:00:00', 'comment_count' => 1, 'image_count' => 2]],
    ]);
    assert_contains('&lt;b&gt;Title&lt;/b&gt;', $articles);
    assert_contains('&lt;i&gt;alice&lt;/i&gt;', $articles);

    $comments = render_tpl('blog_admin_comments.html.php', [
        'comments' => [['id' => 1, 'comment_text' => '<script>C</script>', 'author_name' => 'bob',
                        'article_id' => 1, 'article_title' => '<b>T</b>', 'created_at' => '2026-01-01 10:00:00']],
    ]);
    assert_contains('&lt;script&gt;C&lt;/script&gt;', $comments);
    assert_contains('&lt;b&gt;T&lt;/b&gt;', $comments);
});

test('profile page renders a public view without edit controls', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_profile.html.php', [
        'profile' => [
            'id' => 2, 'username' => 'alice', 'email' => 'alice@example.com',
            'display_name' => '<b>Alice</b>', 'bio' => '<script>bio</script>',
            'created_at' => '2026-01-01 10:00:00',
        ],
        'articles' => [[
            'id' => 1, 'title' => '<b>Post</b>', 'created_at' => '2026-01-02 10:00:00',
            'comment_count' => 2, 'image_count' => 1,
        ]],
        'isOwner' => false,
        'profileErrors' => [],
        'passwordErrors' => [],
        'profileOld' => [],
        'passwordOld' => [],
    ]);
    assert_contains('&lt;b&gt;Alice&lt;/b&gt;', $html);
    assert_contains('&lt;script&gt;bio&lt;/script&gt;', $html);
    assert_contains('&lt;b&gt;Post&lt;/b&gt;', $html);
    assert_false(str_contains($html, 'name="display_name"'));
});

test('profile page shows an edit button for the owner', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_profile.html.php', [
        'profile' => [
            'id' => 2, 'username' => 'alice', 'email' => 'alice@example.com',
            'display_name' => 'Alice', 'bio' => 'Hello',
            'created_at' => '2026-01-01 10:00:00',
        ],
        'articles' => [],
        'isOwner' => true,
    ]);
    assert_contains('edit-profile.php', $html);
    assert_contains('Edit profile', $html);
    assert_false(str_contains($html, 'name="display_name"'));
});

test('edit profile page shows forms and read-only identity', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_profile_edit.html.php', [
        'profile' => [
            'id' => 2, 'username' => 'alice', 'email' => 'alice@example.com',
            'display_name' => 'Alice', 'bio' => 'Hello',
            'created_at' => '2026-01-01 10:00:00',
        ],
        'profileErrors' => [],
        'passwordErrors' => [],
        'profileOld' => [],
        'passwordOld' => [],
    ]);
    assert_contains('name="display_name"', $html);
    assert_contains('name="current_password"', $html);
    assert_contains('value="alice"', $html);
    assert_contains('value="alice@example.com"', $html);
    assert_contains('readonly', $html);
    assert_contains('name="csrf_token"', $html);
    assert_contains('action="edit-profile.php"', $html);
});

test('contact form renders errors, old values, csrf, and honeypot', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_contact.html.php', [
        'errors' => ['email' => 'Bad <email>'],
        'old' => ['name' => '<b>Alice</b>', 'email' => 'alice@example.com', 'subject' => 'Hello', 'message' => 'Message'],
    ]);
    assert_contains('&lt;b&gt;Alice&lt;/b&gt;', $html);
    assert_contains('Bad &lt;email&gt;', $html);
    assert_contains('name="csrf_token"', $html);
    assert_contains('name="website"', $html);
    assert_contains('action="contact.php"', $html);
});

test('blog list shows search form and preserves the query in pagination', function () {
    $html = render_tpl('blog_list.html.php', [
        'articles' => [[
            'id' => 1, 'user_id' => 2, 'title' => 'Calm interfaces', 'body' => 'Body',
            'author_name' => 'alice', 'created_at' => '2026-01-01 10:00:00', 'thumbnail_path' => null,
        ]],
        'pagination' => ['total' => 1, 'page' => 1, 'pages' => 3],
        'search' => 'calm & focus',
    ]);
    assert_contains('name="q"', $html);
    assert_contains('value="calm &amp; focus"', $html);
    assert_contains('q=calm+%26+focus', $html);

    $empty = render_tpl('blog_list.html.php', [
        'articles' => [],
        'pagination' => ['total' => 0, 'page' => 1, 'pages' => 1],
        'search' => 'calm & focus',
    ]);
    assert_contains('No articles match', $empty);
});

test('article owner actions are grouped in one row', function () {
    $_SESSION = ['csrf_token' => str_repeat('a', 64)];
    $html = render_tpl('blog_article.html.php', [
        'article' => [
            'id' => 1, 'user_id' => 1, 'title' => 'Title', 'body' => 'Body',
            'author_name' => 'alice', 'author_email' => 'alice@example.com',
            'created_at' => '2026-01-01 10:00:00',
        ],
        'images' => [],
        'comments' => [],
        'currentUser' => ['id' => 1, 'username' => 'alice', 'role' => 'user'],
        'commentErrors' => [],
        'commentOld' => [],
    ]);
    assert_contains('class="article-actions"', $html);
    assert_contains('button-link', $html);
    assert_contains('edit-article.php?id=1', $html);
    assert_contains('delete-article.php', $html);
    assert_contains('class="comment-form"', $html);
    assert_contains('class="form-actions"', $html);
});
