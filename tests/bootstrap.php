<?php
declare(strict_types=1);

define('BLOG_BOOTSTRAP', true);

ini_set('session.use_cookies', '0');
ini_set('session.cache_limiter', '');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require dirname(__DIR__) . '/includes/BlogSupport.php';
require dirname(__DIR__) . '/includes/BlogAuth.php';

$GLOBALS['__tests'] = [];

function test(string $name, callable $fn): void
{
    $GLOBALS['__tests'][] = [$name, $fn];
}

function assert_same(mixed $expected, mixed $actual, string $message = ''): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            $message !== ''
                ? $message
                : 'Expected ' . var_export($expected, true) . ', got ' . var_export($actual, true)
        );
    }
}

function assert_true(mixed $actual, string $message = ''): void
{
    if ($actual !== true) {
        throw new RuntimeException($message !== '' ? $message : 'Expected true, got ' . var_export($actual, true));
    }
}

function assert_false(mixed $actual, string $message = ''): void
{
    if ($actual !== false) {
        throw new RuntimeException($message !== '' ? $message : 'Expected false, got ' . var_export($actual, true));
    }
}

function assert_contains(string $needle, string $haystack, string $message = ''): void
{
    if (!str_contains($haystack, $needle)) {
        throw new RuntimeException(
            $message !== '' ? $message : 'Expected to find ' . var_export($needle, true) . ' in output'
        );
    }
}

function assert_throws(string $class, callable $fn): void
{
    try {
        $fn();
    } catch (Throwable $e) {
        if ($e instanceof $class) {
            return;
        }

        throw new RuntimeException('Expected ' . $class . ', got ' . get_class($e) . ': ' . $e->getMessage());
    }

    throw new RuntimeException('Expected ' . $class . ', but nothing was thrown');
}
