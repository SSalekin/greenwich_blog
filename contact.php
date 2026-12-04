<?php
require __DIR__ . '/includes/blog_bootstrap.php';

$errors = [];
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$rateLimited = false;

if ($currentUser !== null) {
    $old['name'] = $currentUser['display_name'] !== '' ? $currentUser['display_name'] : $currentUser['username'];
    $old['email'] = $currentUser['email'];
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();

    if (trim((string) ($_POST['website'] ?? '')) !== '') {
        flash('success', 'Thank you. Your message has been sent.');
        redirect('contact.php');
    }

    $old['name'] = trim((string) ($_POST['name'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['subject'] = trim((string) ($_POST['subject'] ?? ''));
    $old['message'] = trim((string) ($_POST['message'] ?? ''));

    $rateLimited = contact_rate_limited();
    $errors = validate_contact($_POST);

    if ($rateLimited) {
        $errors['message'] = 'Please wait a minute before sending another message.';
    }

    if ($errors === []) {
        if (send_contact_email($_POST)) {
            $_SESSION['contact_last_sent'] = time();
            flash('success', 'Thank you. Your message has been sent to the admin.');
            redirect('contact.php');
        }

        error_log('Contact email could not be sent to ' . contact_admin_email());
        $errors['message'] = 'The message could not be sent right now. Please try again later.';
    }

    if ($errors !== []) {
        http_response_code($rateLimited ? 429 : 422);
    }
}

$title = 'Contact';

ob_start();
include __DIR__ . '/templates/blog_contact.html.php';
$output = ob_get_clean();

include __DIR__ . '/templates/blog_layout.html.php';
