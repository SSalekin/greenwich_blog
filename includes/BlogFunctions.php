<?php
declare(strict_types=1);

defined('BLOG_BOOTSTRAP') || exit;

function blog_query(PDO $pdo, string $sql, array $params = []): PDOStatement
{
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    return $stmt;
}

function blog_fetch_one(PDO $pdo, string $sql, array $params = []): ?array
{
    $row = blog_query($pdo, $sql, $params)->fetch();

    return $row === false ? null : $row;
}

function blog_fetch_all(PDO $pdo, string $sql, array $params = []): array
{
    return blog_query($pdo, $sql, $params)->fetchAll();
}

function blog_fetch_column(PDO $pdo, string $sql, array $params = []): array
{
    return blog_query($pdo, $sql, $params)->fetchAll(PDO::FETCH_COLUMN);
}

function blog_count(PDO $pdo, string $sql, array $params = []): int
{
    return (int) blog_query($pdo, $sql, $params)->fetchColumn();
}

## Users

function create_user(PDO $pdo, string $username, string $email, string $hash): int
{
    blog_query($pdo, 'INSERT INTO users (username, email, password_hash, display_name)
        VALUES (:username, :email, :hash, :display_name)', [
        ':username' => $username,
        ':email' => $email,
        ':hash' => $hash,
        ':display_name' => $username,
    ]);

    return (int) $pdo->lastInsertId();
}

function find_user_by_login(PDO $pdo, string $login): ?array
{
    return blog_fetch_one(
        $pdo,
        'SELECT * FROM users WHERE username = :username OR email = :email LIMIT 1',
        [':username' => $login, ':email' => $login]
    );
}

function find_user_by_id(PDO $pdo, int $id): ?array
{
    return blog_fetch_one($pdo, 'SELECT * FROM users WHERE id = :id', [':id' => $id]);
}

function username_or_email_exists(PDO $pdo, string $username, string $email): array
{
    $rows = blog_fetch_all(
        $pdo,
        'SELECT username, email FROM users WHERE username = :username OR email = :email',
        [':username' => $username, ':email' => $email]
    );

    $exists = ['username' => false, 'email' => false];
    foreach ($rows as $row) {
        if ($row['username'] === $username) {
            $exists['username'] = true;
        }
        if ($row['email'] === $email) {
            $exists['email'] = true;
        }
    }

    return $exists;
}

function all_users_with_counts(PDO $pdo): array
{
    return blog_fetch_all(
        $pdo,
        'SELECT u.id, u.username, u.display_name, u.email, u.role, u.created_at,
                (SELECT COUNT(*) FROM articles a WHERE a.user_id = u.id) AS article_count,
                (SELECT COUNT(*) FROM comments c WHERE c.user_id = u.id) AS comment_count
         FROM users u
         ORDER BY u.created_at DESC, u.id DESC'
    );
}

function count_admins(PDO $pdo): int
{
    return blog_count($pdo, "SELECT COUNT(*) FROM users WHERE role = 'admin'");
}

function set_user_role(PDO $pdo, int $id, string $role): void
{
    if (!in_array($role, ['user', 'admin'], true)) {
        throw new InvalidArgumentException('Invalid role.');
    }

    blog_query($pdo, 'UPDATE users SET role = :role WHERE id = :id', [':role' => $role, ':id' => $id]);
}

function update_user_profile(PDO $pdo, int $id, string $displayName, string $bio): void
{
    blog_query(
        $pdo,
        'UPDATE users SET display_name = :display_name, bio = :bio WHERE id = :id',
        [':display_name' => $displayName, ':bio' => $bio === '' ? null : $bio, ':id' => $id]
    );
}

function update_user_password(PDO $pdo, int $id, string $hash): void
{
    blog_query($pdo, 'UPDATE users SET password_hash = :hash WHERE id = :id', [':hash' => $hash, ':id' => $id]);
}

function delete_user(PDO $pdo, int $id): void
{
    blog_query($pdo, 'DELETE FROM users WHERE id = :id', [':id' => $id]);
}

function count_users(PDO $pdo): int
{
    return blog_count($pdo, 'SELECT COUNT(*) FROM users');
}

## Articles

function create_article(PDO $pdo, int $userId, string $title, string $body): int
{
    blog_query(
        $pdo,
        'INSERT INTO articles (user_id, title, body) VALUES (:user_id, :title, :body)',
        [':user_id' => $userId, ':title' => $title, ':body' => $body]
    );

    return (int) $pdo->lastInsertId();
}

function update_article(PDO $pdo, int $id, string $title, string $body): void
{
    blog_query(
        $pdo,
        'UPDATE articles SET title = :title, body = :body WHERE id = :id',
        [':title' => $title, ':body' => $body, ':id' => $id]
    );
}

function delete_article(PDO $pdo, int $id): void
{
    blog_query($pdo, 'DELETE FROM articles WHERE id = :id', [':id' => $id]);
}

function get_article(PDO $pdo, int $id): ?array
{
    return blog_fetch_one(
        $pdo,
        'SELECT a.id, a.user_id, a.title, a.body, a.created_at, a.updated_at,
                u.username AS author_name, u.email AS author_email
         FROM articles a
         INNER JOIN users u ON u.id = a.user_id
         WHERE a.id = :id',
        [':id' => $id]
    );
}

function article_images(PDO $pdo, int $articleId): array
{
    return blog_fetch_all(
        $pdo,
        'SELECT * FROM images WHERE article_id = :article_id ORDER BY id ASC',
        [':article_id' => $articleId]
    );
}

function first_article_image(PDO $pdo, int $articleId): ?array
{
    return blog_fetch_one(
        $pdo,
        'SELECT * FROM images WHERE article_id = :article_id ORDER BY id ASC LIMIT 1',
        [':article_id' => $articleId]
    );
}

function paginated_articles(PDO $pdo, int $page, int $perPage = 10, ?string $search = null): array
{
    $perPage = max(1, $perPage);
    $search = trim((string) $search);
    $where = '';
    $params = [];

    if ($search !== '') {
        $like = '%' . addcslashes($search, '\\%_') . '%';
        $where = 'WHERE (a.title LIKE :search_title OR u.username LIKE :search_username OR u.display_name LIKE :search_display)';
        $params = [
            ':search_title' => $like,
            ':search_username' => $like,
            ':search_display' => $like,
        ];
    }

    if ($search === '') {
        $total = count_articles($pdo);
    } else {
        $total = blog_count(
            $pdo,
            'SELECT COUNT(*) FROM articles a INNER JOIN users u ON u.id = a.user_id ' . $where,
            $params
        );
    }

    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($page, $pages));
    $offset = ($page - 1) * $perPage;

    $sql = 'SELECT a.id, a.user_id, a.title, a.body, a.created_at,
                   u.username AS author_name,
                   (SELECT i.file_path FROM images i WHERE i.article_id = a.id ORDER BY i.id ASC LIMIT 1) AS thumbnail_path
            FROM articles a
            INNER JOIN users u ON u.id = a.user_id
            ' . $where . '
            ORDER BY a.created_at DESC, a.id DESC
            LIMIT :limit OFFSET :offset';

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'items' => $stmt->fetchAll(),
        'total' => $total,
        'page' => $page,
        'pages' => $pages,
    ];
}

function latest_articles(PDO $pdo, int $limit = 5): array
{
    $limit = max(1, $limit);
    $sql = 'SELECT a.id, a.user_id, a.title, a.body, a.created_at,
                   u.username AS author_name,
                   (SELECT i.file_path FROM images i WHERE i.article_id = a.id ORDER BY i.id ASC LIMIT 1) AS thumbnail_path
            FROM articles a
            INNER JOIN users u ON u.id = a.user_id
            ORDER BY a.created_at DESC, a.id DESC
            LIMIT :limit';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function count_articles(PDO $pdo): int
{
    return blog_count($pdo, 'SELECT COUNT(*) FROM articles');
}

function all_articles_with_counts(PDO $pdo): array
{
    return blog_fetch_all(
        $pdo,
        'SELECT a.id, a.title, a.created_at, u.username AS author_name,
                (SELECT COUNT(*) FROM comments c WHERE c.article_id = a.id) AS comment_count,
                (SELECT COUNT(*) FROM images i WHERE i.article_id = a.id) AS image_count
         FROM articles a
         INNER JOIN users u ON u.id = a.user_id
         ORDER BY a.created_at DESC, a.id DESC'
    );
}

function user_article_count(PDO $pdo, int $userId): int
{
    return blog_count($pdo, 'SELECT COUNT(*) FROM articles WHERE user_id = :user_id', [':user_id' => $userId]);
}

function articles_by_user(PDO $pdo, int $userId): array
{
    return blog_fetch_all(
        $pdo,
        'SELECT a.id, a.user_id, a.title, a.body, a.created_at, u.username AS author_name,
                (SELECT COUNT(*) FROM comments c WHERE c.article_id = a.id) AS comment_count,
                (SELECT COUNT(*) FROM images i WHERE i.article_id = a.id) AS image_count
         FROM articles a
         INNER JOIN users u ON u.id = a.user_id
         WHERE a.user_id = :user_id
         ORDER BY a.created_at DESC, a.id DESC',
        [':user_id' => $userId]
    );
}

function article_image_paths(PDO $pdo, int $articleId): array
{
    return blog_fetch_column(
        $pdo,
        'SELECT file_path FROM images WHERE article_id = :article_id ORDER BY id ASC',
        [':article_id' => $articleId]
    );
}

## Comments

function create_comment(PDO $pdo, int $articleId, int $userId, string $text): int
{
    blog_query(
        $pdo,
        'INSERT INTO comments (article_id, user_id, comment_text) VALUES (:article_id, :user_id, :comment_text)',
        [':article_id' => $articleId, ':user_id' => $userId, ':comment_text' => $text]
    );

    return (int) $pdo->lastInsertId();
}

function article_comments(PDO $pdo, int $articleId): array
{
    return blog_fetch_all(
        $pdo,
        'SELECT c.id, c.article_id, c.user_id, c.comment_text, c.created_at,
                u.username AS author_name, a.user_id AS article_user_id
         FROM comments c
         INNER JOIN users u ON u.id = c.user_id
         INNER JOIN articles a ON a.id = c.article_id
         WHERE c.article_id = :article_id
         ORDER BY c.created_at ASC, c.id ASC',
        [':article_id' => $articleId]
    );
}

function get_comment(PDO $pdo, int $id): ?array
{
    return blog_fetch_one(
        $pdo,
        'SELECT c.id, c.article_id, c.user_id, c.comment_text, c.created_at,
                u.username AS author_name, a.user_id AS article_user_id
         FROM comments c
         INNER JOIN users u ON u.id = c.user_id
         INNER JOIN articles a ON a.id = c.article_id
         WHERE c.id = :id',
        [':id' => $id]
    );
}

function delete_comment(PDO $pdo, int $id): void
{
    blog_query($pdo, 'DELETE FROM comments WHERE id = :id', [':id' => $id]);
}

function all_comments_with_context(PDO $pdo): array
{
    return blog_fetch_all(
        $pdo,
        'SELECT c.id, c.comment_text, c.created_at, u.username AS author_name,
                a.id AS article_id, a.title AS article_title
         FROM comments c
         INNER JOIN users u ON u.id = c.user_id
         INNER JOIN articles a ON a.id = c.article_id
         ORDER BY c.created_at DESC, c.id DESC'
    );
}

function latest_comments(PDO $pdo, int $limit = 5): array
{
    $limit = max(1, $limit);
    $sql = 'SELECT c.id, c.comment_text, c.created_at, u.username AS author_name,
                   a.id AS article_id, a.title AS article_title
            FROM comments c
            INNER JOIN users u ON u.id = c.user_id
            INNER JOIN articles a ON a.id = c.article_id
            ORDER BY c.created_at DESC, c.id DESC
            LIMIT :limit';

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function user_comment_count(PDO $pdo, int $userId): int
{
    return blog_count($pdo, 'SELECT COUNT(*) FROM comments WHERE user_id = :user_id', [':user_id' => $userId]);
}

function count_comments(PDO $pdo): int
{
    return blog_count($pdo, 'SELECT COUNT(*) FROM comments');
}

## Images

function create_image(PDO $pdo, int $articleId, string $path, string $originalName, string $mime, int $size, string $alt): int
{
    blog_query(
        $pdo,
        'INSERT INTO images (article_id, file_path, original_name, mime_type, file_size, alt_text)
         VALUES (:article_id, :file_path, :original_name, :mime_type, :file_size, :alt_text)',
        [
            ':article_id' => $articleId,
            ':file_path' => $path,
            ':original_name' => $originalName,
            ':mime_type' => $mime,
            ':file_size' => $size,
            ':alt_text' => $alt,
        ]
    );

    return (int) $pdo->lastInsertId();
}

function get_image(PDO $pdo, int $id): ?array
{
    return blog_fetch_one($pdo, 'SELECT * FROM images WHERE id = :id', [':id' => $id]);
}

function delete_image(PDO $pdo, int $id): void
{
    blog_query($pdo, 'DELETE FROM images WHERE id = :id', [':id' => $id]);
}

function count_images(PDO $pdo): int
{
    return blog_count($pdo, 'SELECT COUNT(*) FROM images');
}

function user_image_paths(PDO $pdo, int $userId): array
{
    return blog_fetch_column(
        $pdo,
        'SELECT i.file_path
         FROM images i
         INNER JOIN articles a ON a.id = i.article_id
         WHERE a.user_id = :user_id
         ORDER BY i.id ASC',
        [':user_id' => $userId]
    );
}
