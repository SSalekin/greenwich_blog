<?php
declare(strict_types=1);

test('e escapes tags and quotes', function () {
    assert_same('&lt;b&gt;&quot;x&quot;&lt;/b&gt;', e('<b>"x"</b>'));
});

test('valid_id accepts only positive integers', function () {
    assert_same(5, valid_id('5'));
    assert_same(null, valid_id('0'));
    assert_same(null, valid_id('-1'));
    assert_same(null, valid_id('1.2'));
    assert_same(null, valid_id('abc'));
});

test('csrf_is_valid compares tokens safely', function () {
    assert_true(csrf_is_valid('abc123', 'abc123'));
    assert_false(csrf_is_valid('abc123', 'abc124'));
    assert_false(csrf_is_valid(null, 'abc123'));
});

test('validate_registration enforces field rules', function () {
    assert_same([], validate_registration([
        'username' => 'alice_1', 'email' => 'alice@example.com',
        'password' => 'secret123', 'password_confirm' => 'secret123',
    ]));
    assert_true(isset(validate_registration([
        'username' => 'a', 'email' => 'bad', 'password' => 'short',
        'password_confirm' => 'different',
    ])['username']));
});

test('validate_article enforces exact limits and multibyte length', function () {
    assert_same([], validate_article(['title' => 'Hello', 'body' => str_repeat('a', 20000)]));
    assert_true(isset(validate_article(['title' => 'Hi', 'body' => 'ok'])['title']));
    assert_true(isset(validate_article(['title' => 'Hello', 'body' => str_repeat('a', 20001)])['body']));
    assert_same([], validate_article(['title' => 'Hello', 'body' => str_repeat('é', 20000)]));
});

test('validate_comment enforces 1 to 2000 characters', function () {
    assert_same([], validate_comment(['comment_text' => 'Nice']));
    assert_true(isset(validate_comment(['comment_text' => ''])['comment_text']));
    assert_same([], validate_comment(['comment_text' => str_repeat('a', 2000)]));
    assert_true(isset(validate_comment(['comment_text' => str_repeat('a', 2001)])['comment_text']));
});

test('permission helpers cover owner, admin, and guest', function () {
    $article = ['user_id' => 7];
    assert_true(user_can_manage_article(['id' => 7, 'role' => 'user'], $article));
    assert_true(user_can_manage_article(['id' => 9, 'role' => 'admin'], $article));
    assert_false(user_can_manage_article(['id' => 9, 'role' => 'user'], $article));
    assert_false(user_can_manage_article(null, $article));

    $comment = ['user_id' => 3, 'article_user_id' => 7];
    assert_true(user_can_delete_comment(['id' => 3, 'role' => 'user'], $comment));
    assert_true(user_can_delete_comment(['id' => 7, 'role' => 'user'], $comment));
    assert_true(user_can_delete_comment(['id' => 9, 'role' => 'admin'], $comment));
    assert_false(user_can_delete_comment(['id' => 9, 'role' => 'user'], $comment));
});

test('normalize_page and snippet behave predictably', function () {
    assert_same(1, normalize_page(null));
    assert_same(1, normalize_page('0'));
    assert_same(3, normalize_page('3'));
    assert_same(1, normalize_page('abc'));
    assert_same(200, mb_strlen(article_snippet(str_repeat('a', 300))));
});

test('is_post_method is case-insensitive and rejects GET', function () {
    assert_true(is_post_method('POST'));
    assert_true(is_post_method('post'));
    assert_false(is_post_method('GET'));
});

test('validate_profile enforces display name and bio limits', function () {
    assert_same([], validate_profile(['display_name' => 'Alice', 'bio' => '']));
    assert_same([], validate_profile(['display_name' => 'A', 'bio' => str_repeat('b', 1000)]));
    assert_true(isset(validate_profile(['display_name' => '', 'bio' => 'x'])['display_name']));
    assert_true(isset(validate_profile(['display_name' => 'Alice', 'bio' => str_repeat('b', 1001)])['bio']));
});

test('validate_password_change requires current, length, and confirmation', function () {
    assert_same([], validate_password_change([
        'current_password' => 'oldpass123',
        'new_password' => 'newpass123',
        'new_password_confirm' => 'newpass123',
    ]));
    assert_true(isset(validate_password_change([
        'current_password' => '', 'new_password' => 'newpass123', 'new_password_confirm' => 'newpass123',
    ])['current_password']));
    assert_true(isset(validate_password_change([
        'current_password' => 'oldpass123', 'new_password' => 'short', 'new_password_confirm' => 'short',
    ])['new_password']));
    assert_true(isset(validate_password_change([
        'current_password' => 'oldpass123', 'new_password' => 'newpass123', 'new_password_confirm' => 'otherpass123',
    ])['new_password_confirm']));
});

test('validate_contact enforces name, email, subject, and message rules', function () {
    assert_same([], validate_contact([
        'name' => 'Alice',
        'email' => 'alice@example.com',
        'subject' => 'Hello there',
        'message' => 'This is a valid contact message.',
    ]));
    assert_true(isset(validate_contact([
        'name' => '', 'email' => 'alice@example.com',
        'subject' => 'Hello', 'message' => 'This is a valid contact message.',
    ])['name']));
    assert_true(isset(validate_contact([
        'name' => 'Alice', 'email' => 'bad',
        'subject' => 'Hello', 'message' => 'This is a valid contact message.',
    ])['email']));
    assert_true(isset(validate_contact([
        'name' => 'Alice', 'email' => 'alice@example.com',
        'subject' => 'Hi', 'message' => 'This is a valid contact message.',
    ])['subject']));
    assert_true(isset(validate_contact([
        'name' => 'Alice', 'email' => 'alice@example.com',
        'subject' => 'Hello', 'message' => 'short',
    ])['message']));
});
