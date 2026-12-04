<?php
declare(strict_types=1);

function png_fixture(): string
{
    $path = tempnam(sys_get_temp_dir(), 'png');
    file_put_contents($path, base64_decode(
        'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p9sAAAAASUVORK5CYII='
    ));

    return $path;
}

function upload_dir(): string
{
    $dir = sys_get_temp_dir() . '/blog-uploads-' . bin2hex(random_bytes(4));
    mkdir($dir);

    return $dir;
}

test('valid png is stored with a random uploads path', function () {
    $dir = upload_dir();
    $tmp = png_fixture();
    $result = store_uploaded_images([
        'name' => ['x.png'], 'type' => ['image/png'], 'tmp_name' => [$tmp],
        'error' => [UPLOAD_ERR_OK], 'size' => [filesize($tmp)],
    ], 'Alt', $dir);
    assert_same([], $result['errors']);
    assert_same(1, count($result['images']));
    assert_true(str_starts_with($result['images'][0]['file_path'], 'uploads/'));
    assert_true(file_exists($dir . '/' . basename($result['images'][0]['file_path'])));
});

test('php, svg, fake, and oversized files are rejected', function () {
    $dir = upload_dir();

    $php = tempnam(sys_get_temp_dir(), 'php');
    file_put_contents($php, '<?php echo 1;');
    $result = store_uploaded_images([
        'name' => ['x.php'], 'type' => ['application/x-php'], 'tmp_name' => [$php],
        'error' => [UPLOAD_ERR_OK], 'size' => [filesize($php)],
    ], 'Alt', $dir);
    assert_true(count($result['errors']) > 0);
    assert_false(file_exists($dir . '/x.php'));

    $svg = tempnam(sys_get_temp_dir(), 'svg');
    file_put_contents($svg, '<svg xmlns="http://www.w3.org/2000/svg"></svg>');
    $result = store_uploaded_images([
        'name' => ['x.svg'], 'type' => ['image/svg+xml'], 'tmp_name' => [$svg],
        'error' => [UPLOAD_ERR_OK], 'size' => [filesize($svg)],
    ], 'Alt', $dir);
    assert_true(count($result['errors']) > 0);

    $fake = tempnam(sys_get_temp_dir(), 'png');
    file_put_contents($fake, 'not an image');
    $result = store_uploaded_images([
        'name' => ['fake.png'], 'type' => ['image/png'], 'tmp_name' => [$fake],
        'error' => [UPLOAD_ERR_OK], 'size' => [filesize($fake)],
    ], 'Alt', $dir);
    assert_true(count($result['errors']) > 0);

    $large = tempnam(sys_get_temp_dir(), 'large');
    $handle = fopen($large, 'wb');
    ftruncate($handle, 5 * 1024 * 1024 + 1);
    fclose($handle);
    $result = store_uploaded_images([
        'name' => ['large.png'], 'type' => ['image/png'], 'tmp_name' => [$large],
        'error' => [UPLOAD_ERR_OK], 'size' => [filesize($large)],
    ], 'Alt', $dir);
    assert_true(count($result['errors']) > 0);
});

test('delete_uploaded_file removes a stored file', function () {
    $dir = upload_dir();
    $tmp = png_fixture();
    $result = store_uploaded_images([
        'name' => ['x.png'], 'type' => ['image/png'], 'tmp_name' => [$tmp],
        'error' => [UPLOAD_ERR_OK], 'size' => [filesize($tmp)],
    ], 'Alt', $dir);
    $absolute = $dir . '/' . basename($result['images'][0]['file_path']);
    assert_true(file_exists($absolute));
    delete_uploaded_file($absolute);
    assert_false(file_exists($absolute));
});
