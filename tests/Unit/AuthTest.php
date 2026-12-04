<?php
declare(strict_types=1);

test('csrf token is stable and field includes it', function () {
    $_SESSION = [];
    $token = csrf_token();
    assert_same(64, strlen($token));
    assert_same($token, csrf_token());
    assert_contains('name="csrf_token"', csrf_field());
    assert_contains($token, csrf_field());
});

test('verify_csrf succeeds for a matching token', function () {
    $_SESSION = ['csrf_token' => 'abc123'];
    $_POST = ['csrf_token' => 'abc123'];
    verify_csrf();
    assert_true(true);
});

test('flash messages are one-time', function () {
    $_SESSION = [];
    flash('success', 'Saved');
    assert_same(['type' => 'success', 'message' => 'Saved'], get_flash());
    assert_same(null, get_flash());
});

test('login_user and logout_user update the session', function () {
    $_SESSION = [];
    login_user(42);
    assert_same(42, $_SESSION['user_id']);
    logout_user();
    assert_false(isset($_SESSION['user_id']));
});
