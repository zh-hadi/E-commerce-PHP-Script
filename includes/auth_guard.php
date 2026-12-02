<?php

declare(strict_types=1);

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user']['id']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'admin';
}

function is_customer(): bool
{
    return is_logged_in() && ($_SESSION['user']['role'] ?? '') === 'customer';
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['user'] = [
        'id'    => (int)$user['id'],
        'name'  => (string)$user['name'],
        'email' => (string)$user['email'],
        'role'  => (string)$user['role'],
    ];
}

function require_login(string $loginPath = 'auth/login.php'): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to continue.');
        redirect_to($loginPath);
    }
}

function require_admin(): void
{
    if (!is_admin()) {
        set_flash('danger', 'Administrator access is required.');
        redirect_to('auth/admin_login.php');
    }
}

function require_customer(): void
{
    if (!is_logged_in()) {
        set_flash('warning', 'Please log in to your customer account.');
        redirect_to('auth/login.php');
    }
    if (!is_customer()) {
        set_flash('warning', 'This section is reserved for customer accounts.');
        redirect_to('admin/dashboard.php');
    }
}
