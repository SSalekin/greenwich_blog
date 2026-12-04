<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/BlogSupport.php';
require_once dirname(__DIR__, 2) . '/includes/BlogFunctions.php';

test('create_user and find_user_by_login work for username and email', function () use ($pdo) {
    reset_db($pdo);
    $id = create_user($pdo, 'alice', 'alice@example.com', password_hash('secret123', PASSWORD_DEFAULT));
    assert_true($id > 0);
    assert_same('alice', find_user_by_login($pdo, 'alice')['username']);
    assert_same('alice', find_user_by_login($pdo, 'alice@example.com')['username']);
});

test('username_or_email_exists reports each field', function () use ($pdo) {
    reset_db($pdo);
    create_user($pdo, 'alice', 'alice@example.com', 'hash');
    assert_same(['username' => true, 'email' => false], username_or_email_exists($pdo, 'alice', 'other@example.com'));
    assert_same(['username' => false, 'email' => true], username_or_email_exists($pdo, 'other', 'alice@example.com'));
});

test('duplicate username insert throws a constraint violation', function () use ($pdo) {
    reset_db($pdo);
    create_user($pdo, 'alice', 'alice@example.com', 'hash');
    assert_throws(PDOException::class, function () use ($pdo) {
        create_user($pdo, 'alice', 'other@example.com', 'hash');
    });
});

test('set_user_role and count_admins reflect changes', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'alice', 'alice@example.com', 'hash');
    assert_same(0, count_admins($pdo));
    set_user_role($pdo, $uid, 'admin');
    assert_same(1, count_admins($pdo));
    assert_same('admin', find_user_by_id($pdo, $uid)['role']);
    set_user_role($pdo, $uid, 'user');
    assert_same(0, count_admins($pdo));
});

test('paginated_articles returns 10 per page with correct totals', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    for ($i = 1; $i <= 12; $i++) {
        create_article($pdo, $uid, "Article {$i}", "Body {$i}");
    }
    $page = paginated_articles($pdo, 1, 10);
    assert_same(12, $page['total']);
    assert_same(2, $page['pages']);
    assert_same(10, count($page['items']));
    assert_same(2, count(paginated_articles($pdo, 2, 10)['items']));
    $last = paginated_articles($pdo, 99, 10);
    assert_same(2, $last['page']);
    assert_same(2, count($last['items']));
});

test('article queries join the author and thumbnail', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $aid = create_article($pdo, $uid, 'Title', 'Body');
    create_image($pdo, $aid, 'uploads/x.png', 'x.png', 'image/png', 10, 'Title');
    $article = get_article($pdo, $aid);
    assert_same('author', $article['author_name']);
    assert_same('a@example.com', $article['author_email']);
    $page = paginated_articles($pdo, 1, 10);
    assert_same('uploads/x.png', $page['items'][0]['thumbnail_path']);
});

test('article_images and article_image_paths return ordered images', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $aid = create_article($pdo, $uid, 'Title', 'Body');
    create_image($pdo, $aid, 'uploads/a.png', 'a.png', 'image/png', 10, 'Title');
    create_image($pdo, $aid, 'uploads/b.png', 'b.png', 'image/png', 10, 'Title');
    assert_same(['uploads/a.png', 'uploads/b.png'], article_image_paths($pdo, $aid));
    assert_same('uploads/a.png', article_images($pdo, $aid)[0]['file_path']);
    assert_same('uploads/a.png', first_article_image($pdo, $aid)['file_path']);
});

test('comments join authors and article ownership', function () use ($pdo) {
    reset_db($pdo);
    $author = create_user($pdo, 'author', 'a@example.com', 'hash');
    $commenter = create_user($pdo, 'commenter', 'c@example.com', 'hash');
    $aid = create_article($pdo, $author, 'Title', 'Body');
    $cid = create_comment($pdo, $aid, $commenter, 'Hello');
    $comments = article_comments($pdo, $aid);
    assert_same(1, count($comments));
    assert_same('commenter', $comments[0]['author_name']);
    assert_same($author, $comments[0]['article_user_id']);
    $comment = get_comment($pdo, $cid);
    assert_same($commenter, $comment['user_id']);
    assert_same($author, $comment['article_user_id']);
});

test('delete_article cascades comments and images', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $aid = create_article($pdo, $uid, 'Title', 'Body');
    create_comment($pdo, $aid, $uid, 'Hello');
    create_image($pdo, $aid, 'uploads/x.png', 'x.png', 'image/png', 10, 'Title');
    delete_article($pdo, $aid);
    assert_same(0, count(article_comments($pdo, $aid)));
    assert_same(0, count(article_images($pdo, $aid)));
});

test('admin list queries and counts aggregate related rows', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $aid = create_article($pdo, $uid, 'Title', 'Body');
    create_comment($pdo, $aid, $uid, 'Hello');
    create_image($pdo, $aid, 'uploads/x.png', 'x.png', 'image/png', 10, 'Title');

    $users = all_users_with_counts($pdo);
    assert_same(1, $users[0]['article_count']);
    assert_same(1, $users[0]['comment_count']);

    $articles = all_articles_with_counts($pdo);
    assert_same(1, $articles[0]['comment_count']);
    assert_same(1, $articles[0]['image_count']);

    $comments = all_comments_with_context($pdo);
    assert_same('Title', $comments[0]['article_title']);

    assert_same(1, count_users($pdo));
    assert_same(1, count_articles($pdo));
    assert_same(1, count_comments($pdo));
    assert_same(1, count_images($pdo));
    assert_same(1, user_article_count($pdo, $uid));
    assert_same(1, user_comment_count($pdo, $uid));
    assert_same(0, user_article_count($pdo, 999));
});

test('latest_articles and latest_comments order newest first', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $first = create_article($pdo, $uid, 'First', 'Body');
    $second = create_article($pdo, $uid, 'Second', 'Body');
    create_comment($pdo, $first, $uid, 'First comment');
    create_comment($pdo, $second, $uid, 'Second comment');
    assert_same('Second', latest_articles($pdo, 1)[0]['title']);
    assert_same('Second comment', latest_comments($pdo, 1)[0]['comment_text']);
});

test('delete_user cascades articles comments and image paths', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $aid = create_article($pdo, $uid, 'Title', 'Body');
    create_comment($pdo, $aid, $uid, 'Hello');
    create_image($pdo, $aid, 'uploads/x.png', 'x.png', 'image/png', 10, 'Title');
    assert_same(['uploads/x.png'], user_image_paths($pdo, $uid));
    delete_user($pdo, $uid);
    assert_same(0, count_users($pdo));
    assert_same(0, count_articles($pdo));
    assert_same(0, count_comments($pdo));
    assert_same(0, count_images($pdo));
});

test('delete_comment removes only the selected comment', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'author', 'a@example.com', 'hash');
    $aid = create_article($pdo, $uid, 'Title', 'Body');
    $first = create_comment($pdo, $aid, $uid, 'First');
    create_comment($pdo, $aid, $uid, 'Second');
    delete_comment($pdo, $first);
    $comments = article_comments($pdo, $aid);
    assert_same(1, count($comments));
    assert_same('Second', $comments[0]['comment_text']);
});

test('create_user defaults display_name to the username', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'alice', 'alice@example.com', 'hash');
    assert_same('alice', find_user_by_id($pdo, $uid)['display_name']);
});

test('update_user_profile changes only display name and bio', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'alice', 'alice@example.com', 'hash');
    update_user_profile($pdo, $uid, 'Alice Hart', 'Writing about design and attention.');
    $user = find_user_by_id($pdo, $uid);
    assert_same('Alice Hart', $user['display_name']);
    assert_same('Writing about design and attention.', $user['bio']);
    assert_same('alice', $user['username']);
    assert_same('alice@example.com', $user['email']);
});

test('update_user_password stores a verifiable hash', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'alice', 'alice@example.com', password_hash('oldpass123', PASSWORD_DEFAULT));
    update_user_password($pdo, $uid, password_hash('newpass123', PASSWORD_DEFAULT));
    $user = find_user_by_id($pdo, $uid);
    assert_true(password_verify('newpass123', $user['password_hash']));
    assert_false(password_verify('oldpass123', $user['password_hash']));
});

test('articles_by_user returns only the requested author with counts', function () use ($pdo) {
    reset_db($pdo);
    $alice = create_user($pdo, 'alice', 'alice@example.com', 'hash');
    $ben = create_user($pdo, 'ben', 'ben@example.com', 'hash');
    $a1 = create_article($pdo, $alice, 'Alice one', 'Body');
    create_article($pdo, $alice, 'Alice two', 'Body');
    $benArticle = create_article($pdo, $ben, 'Ben one', 'Body');
    create_comment($pdo, $a1, $ben, 'Hello');
    create_image($pdo, $a1, 'uploads/x.png', 'x.png', 'image/png', 10, 'Title');

    $articles = articles_by_user($pdo, $alice);
    assert_same(2, count($articles));
    assert_same('Alice two', $articles[0]['title']);
    assert_same(1, $articles[1]['comment_count']);
    assert_same(1, $articles[1]['image_count']);
    assert_same(0, count(articles_by_user($pdo, 999)));
});

test('paginated_articles searches title, username, and display name', function () use ($pdo) {
    reset_db($pdo);
    $alice = create_user($pdo, 'alice', 'alice@example.com', 'hash');
    update_user_profile($pdo, $alice, 'Alice Hart', 'Design notes.');
    $ben = create_user($pdo, 'ben', 'ben@example.com', 'hash');
    create_article($pdo, $alice, 'Calm interfaces', 'Body');
    create_article($pdo, $ben, 'Deep work', 'Body');

    $byTitle = paginated_articles($pdo, 1, 10, 'calm');
    assert_same(1, $byTitle['total']);
    assert_same('Calm interfaces', $byTitle['items'][0]['title']);

    $byUsername = paginated_articles($pdo, 1, 10, 'alice');
    assert_same(1, $byUsername['total']);
    assert_same('Calm interfaces', $byUsername['items'][0]['title']);

    $byDisplayName = paginated_articles($pdo, 1, 10, 'Alice Hart');
    assert_same(1, $byDisplayName['total']);

    $caseInsensitive = paginated_articles($pdo, 1, 10, 'CALM');
    assert_same(1, $caseInsensitive['total']);

    $empty = paginated_articles($pdo, 1, 10, 'no-such-article');
    assert_same(0, $empty['total']);
    assert_same(1, $empty['page']);
    assert_same(1, $empty['pages']);
    assert_same([], $empty['items']);
});
