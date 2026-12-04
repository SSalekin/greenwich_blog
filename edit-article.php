<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_login();

$id = valid_id($_GET['id'] ?? $_POST['id'] ?? null);
if ($id === null) {
    render_error(404, 'Article not found.');
}

$article = get_article($pdo, $id);
if ($article === null) {
    render_error(404, 'Article not found.');
}

if (!is_owner_or_admin($article)) {
    render_error(403, 'You cannot edit this article.');
}

$errors = [];
$old = ['title' => $article['title'], 'body' => $article['body']];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $old['title'] = trim((string) ($_POST['title'] ?? ''));
    $old['body'] = (string) ($_POST['body'] ?? '');
    $errors = validate_article($_POST);

    $uploads = ['images' => [], 'errors' => []];
    if ($errors === []) {
        $uploads = store_uploaded_images(
            $_FILES['images'] ?? [],
            $old['title'],
            __DIR__ . '/uploads'
        );
        $errors = $uploads['errors'];
    }

    if ($errors === []) {
        $removeIds = $_POST['remove_images'] ?? [];
        if (!is_array($removeIds)) {
            $removeIds = [$removeIds];
        }

        $movedPaths = array_column($uploads['images'], 'file_path');
        $removePaths = [];

        $pdo->beginTransaction();
        try {
            update_article($pdo, $id, $old['title'], $old['body']);

            foreach ($removeIds as $imageId) {
                $imageId = valid_id($imageId);
                if ($imageId === null) {
                    continue;
                }

                $image = get_image($pdo, $imageId);
                if ($image !== null && (int) $image['article_id'] === $id) {
                    $removePaths[] = $image['file_path'];
                    delete_image($pdo, $imageId);
                }
            }

            foreach ($uploads['images'] as $image) {
                create_image(
                    $pdo,
                    $id,
                    $image['file_path'],
                    $image['original_name'],
                    $image['mime_type'],
                    $image['file_size'],
                    $image['alt_text']
                );
            }

            $pdo->commit();

            foreach ($removePaths as $path) {
                delete_uploaded_file(upload_absolute_path($path));
            }

            flash('success', 'Article updated.');
            redirect('article.php?id=' . $id);
        } catch (Throwable $e) {
            $pdo->rollBack();
            delete_uploaded_files(array_map('upload_absolute_path', $movedPaths));
            throw $e;
        }
    }

    if ($errors !== []) {
        http_response_code(422);
    }
}

$title = 'Edit article';
$mode = 'edit';
$images = article_images($pdo, $id);

ob_start();
include __DIR__ . '/templates/blog_form.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
