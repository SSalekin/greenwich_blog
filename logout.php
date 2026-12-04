<?php
require __DIR__ . '/includes/blog_bootstrap.php';

require_post();
verify_csrf();
logout_user();
session_start();
flash('success', 'You have been logged out.');
redirect('blog.php');
