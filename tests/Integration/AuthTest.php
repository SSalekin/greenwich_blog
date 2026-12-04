<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/BlogSupport.php';
require_once dirname(__DIR__, 2) . '/includes/BlogFunctions.php';
require_once dirname(__DIR__, 2) . '/includes/BlogAuth.php';

test('current_user loads the session user and is_admin reflects role', function () use ($pdo) {
    reset_db($pdo);
    $uid = create_user($pdo, 'admin1', 'admin@example.com', 'hash');
    set_user_role($pdo, $uid, 'admin');
    $_SESSION = ['user_id' => $uid];
    reset_current_user_cache();
    assert_same('admin1', current_user()['username']);
    assert_true(is_admin());
});

test('is_logged_in is false for a deleted user session', function () use ($pdo) {
    reset_db($pdo);
    $_SESSION = ['user_id' => 999];
    reset_current_user_cache();
    assert_false(is_logged_in());
    assert_false(isset($_SESSION['user_id']));
});
