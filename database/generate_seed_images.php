<?php
declare(strict_types=1);

$uploadDir = dirname(__DIR__) . '/uploads';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
    fwrite(STDERR, "Could not create uploads directory.\n");
    exit(1);
}

function rgb(GdImage $image, string $hex): int
{
    $hex = ltrim($hex, '#');
    $r = hexdec(substr($hex, 0, 2));
    $g = hexdec(substr($hex, 2, 2));
    $b = hexdec(substr($hex, 4, 2));

    return imagecolorallocate($image, (int) $r, (int) $g, (int) $b);
}

function gradient(GdImage $image, int $width, int $height, string $from, string $to): void
{
    $start = rgb($image, $from);
    $end = rgb($image, $to);

    for ($y = 0; $y < $height; $y++) {
        $ratio = $y / max(1, $height - 1);
        $r = (int) round((1 - $ratio) * (($start >> 16) & 0xFF) + $ratio * (($end >> 16) & 0xFF));
        $g = (int) round((1 - $ratio) * (($start >> 8) & 0xFF) + $ratio * (($end >> 8) & 0xFF));
        $b = (int) round((1 - $ratio) * ($start & 0xFF) + $ratio * ($end & 0xFF));
        $color = imagecolorallocate($image, $r, $g, $b);
        imagefilledrectangle($image, 0, $y, $width, $y + 1, $color);
    }
}

function saveImage(GdImage $image, string $path): void
{
    imagepng($image, $path, 6);
    imagedestroy($image);
    echo 'wrote ' . $path . PHP_EOL;
}

$width = 1200;
$height = 800;

// Calm: deep blue gradient with soft translucent circles.
$image = imagecreatetruecolor($width, $height);
gradient($image, $width, $height, '#0B1F4B', '#1D4ED8');
$soft = imagecolorallocatealpha($image, 255, 255, 255, 108);
imagefilledellipse($image, 900, 180, 520, 520, $soft);
imagefilledellipse($image, 220, 640, 360, 360, $soft);
imagefilledrectangle($image, 90, 560, 430, 570, imagecolorallocatealpha($image, 255, 255, 255, 70));
imagefilledrectangle($image, 90, 600, 360, 610, imagecolorallocatealpha($image, 255, 255, 255, 45));
saveImage($image, $uploadDir . '/seed-calm.png');

// Deep work: navy-to-blue diagonal bands.
$image = imagecreatetruecolor($width, $height);
gradient($image, $width, $height, '#102A5C', '#2563EB');
$line = imagecolorallocatealpha($image, 255, 255, 255, 105);
for ($x = -$height; $x < $width; $x += 90) {
    imagefilledpolygon($image, [
        $x, 0,
        $x + 34, 0,
        $x + $height + 34, $height,
        $x + $height, $height,
    ], $line);
}
imagefilledellipse($image, 950, 600, 280, 280, imagecolorallocatealpha($image, 255, 255, 255, 95));
saveImage($image, $uploadDir . '/seed-deep-work.png');

// Journal: pale blue page with minimal rules.
$image = imagecreatetruecolor($width, $height);
gradient($image, $width, $height, '#EFF6FF', '#DBEAFE');
$ink = imagecolorallocate($image, 29, 78, 216);
$light = imagecolorallocatealpha($image, 29, 78, 216, 95);
imagefilledrectangle($image, 170, 130, 1030, 670, imagecolorallocate($image, 255, 255, 255));
imagefilledrectangle($image, 220, 210, 610, 224, $ink);
for ($y = 290; $y <= 580; $y += 58) {
    imagefilledrectangle($image, 220, $y, 980, $y + 10, $light);
}
imagefilledrectangle($image, 760, 160, 980, 170, $ink);
saveImage($image, $uploadDir . '/seed-journal.png');
