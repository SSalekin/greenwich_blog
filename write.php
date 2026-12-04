<?php
require __DIR__ . '/includes/blog_bootstrap.php';
require_login();

$errors = [];
$old = ['title' => '', 'body' => ''];
$uploads = ['images' => [], 'errors' => []];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    $old['title'] = trim((string) ($_POST['title'] ?? ''));
    $old['body'] = (string) ($_POST['body'] ?? '');
    $errors = validate_article($_POST);

    if ($errors === []) {
        $uploads = store_uploaded_images(
            $_FILES['images'] ?? [],
            $old['title'],
            __DIR__ . '/uploads'
        );
        $errors = $uploads['errors'];
    }

    if ($errors === []) {
        $movedPaths = array_column($uploads['images'], 'file_path');

        $pdo->beginTransaction();
        try {
            $articleId = create_article($pdo, (int) current_user()['id'], $old['title'], $old['body']);

            foreach ($uploads['images'] as $image) {
                create_image(
                    $pdo,
                    $articleId,
                    $image['file_path'],
                    $image['original_name'],
                    $image['mime_type'],
                    $image['file_size'],
                    $image['alt_text']
                );
            }

            $pdo->commit();
            flash('success', 'Article published.');
            redirect('article.php?id=' . $articleId);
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

$title = 'Write an article';
$mode = 'create';
$article = null;
$images = [];

ob_start();
include __DIR__ . '/templates/blog_form.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
