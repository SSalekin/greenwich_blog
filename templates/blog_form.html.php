<?php defined('BLOG_BOOTSTRAP') || exit; ?>
<?php
$isEdit = $mode === 'edit';
$formAction = $isEdit ? 'edit-article.php?id=' . (int) $article['id'] : '';
$titleValue = $old['title'] ?? ($article['title'] ?? '');
$bodyValue = $old['body'] ?? ($article['body'] ?? '');
?>
<h2><?= $isEdit ? 'Edit article' : 'Write an article' ?></h2>

<?php if (!empty($errors)): ?>
    <div class="errors">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e($formAction) ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <label for="title">Title</label>
    <input type="text" id="title" name="title" value="<?= e($titleValue) ?>" maxlength="200" required>

    <label for="body">Article</label>
    <textarea id="body" name="body" rows="14" required><?= e($bodyValue) ?></textarea>

    <?php if ($isEdit && !empty($images)): ?>
        <fieldset>
            <legend>Existing images</legend>
            <?php foreach ($images as $image): ?>
                <label class="checkbox-label">
                    <input type="checkbox" name="remove_images[]" value="<?= (int) $image['id'] ?>">
                    Remove <?= e($image['original_name']) ?>
                </label>
            <?php endforeach; ?>
        </fieldset>
    <?php endif; ?>

    <label for="images">Add images (JPEG, PNG, GIF, WebP; max 5 files, 5 MB each)</label>
    <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/gif,image/webp">

    <button type="submit"><?= $isEdit ? 'Save changes' : 'Publish article' ?></button>
</form>
