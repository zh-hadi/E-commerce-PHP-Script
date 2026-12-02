<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if (!is_post()) {
    redirect_to('public/index.php');
}
verify_csrf();
$email = trim((string)($_POST['email'] ?? ''));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 191) {
    set_flash('danger', 'Please enter a valid email address.');
    redirect_to('public/index.php');
}
try {
    $st = get_db()->prepare("INSERT INTO newsletter_subscribers(email,status) VALUES(?,'subscribed') ON DUPLICATE KEY UPDATE status='subscribed'");
    $st->execute([$email]);
    set_flash('success', 'Thank you for subscribing to our newsletter.');
} catch (Throwable $e) {
    error_log($e->getMessage());
    set_flash('danger', 'Subscription could not be saved. Please try again.');
}
redirect_to('public/index.php');
