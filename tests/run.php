<?php
declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$files = array_merge(
    glob(__DIR__ . '/Unit/*Test.php') ?: [],
    glob(__DIR__ . '/Integration/*Test.php') ?: []
);
sort($files);

foreach ($files as $file) {
    require_once $file;
}

$passed = 0;
$failed = 0;

ob_start();
foreach ($GLOBALS['__tests'] as [$name, $fn]) {
    try {
        $fn();
        echo "PASS {$name}\n";
        $passed++;
    } catch (Throwable $e) {
        echo "FAIL {$name}: {$e->getMessage()}\n";
        $failed++;
    }
}
$output = ob_get_clean();

echo $output;
echo "\n{$passed} passed, {$failed} failed\n";

exit($failed === 0 ? 0 : 1);
