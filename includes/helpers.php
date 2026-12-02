<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function app_url(string $path = ''): string
{
    $clean = ltrim($path, '/');

    // Public pages are exposed at the project root; /public is an internal folder.
    if (str_starts_with($clean, 'public/')) {
        $clean = substr($clean, strlen('public/'));
    }

    return ($clean === '') ? BASE_URL . '/' : BASE_URL . '/' . $clean;
}

function asset_url(string $path): string
{
    return app_url('assets/' . ltrim($path, '/'));
}

function product_image_url(?string $filename): string
{
    if (!empty($filename) && preg_match('~^https://images\.unsplash\.com/[a-zA-Z0-9_/?=&%-]+$~', $filename)) {
        return $filename;
    }
    if (!empty($filename)) {
        $safeFile = basename($filename);
        $fullPath = UPLOAD_PATH . DIRECTORY_SEPARATOR . $safeFile;
        if (is_file($fullPath)) {
            return UPLOAD_URL . '/' . rawurlencode($safeFile);
        }
    }
    return 'https://placehold.co/600x420/e9ecef/495057?text=No+Product+Image';
}

function format_price(float|int|string $amount): string
{
    return CURRENCY_SYMBOL . number_format((float)$amount, 2, '.', ',');
}

function redirect_to(string $path): never
{
    header('Location: ' . app_url($path));
    exit;
}

function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function cart_count(): int
{
    $cart = $_SESSION['cart'] ?? [];
    if (!is_array($cart)) {
        return 0;
    }
    $count = 0;
    foreach ($cart as $qty) {
        $count += max(0, (int)$qty);
    }
    return $count;
}

function order_status_badge(string $status): string
{
    return match ($status) {
        'Pending'    => 'warning text-dark',
        'Confirmed'  => 'info text-dark',
        'Processing' => 'primary',
        'Shipped'    => 'secondary',
        'Delivered'  => 'success',
        'Cancelled'  => 'danger',
        default      => 'dark',
    };
}


function site_setting(string $key, string $default = ''): string
{
    static $settings = null;
    if ($settings === null) {
        try {
            $settings = [];
            foreach (get_db()->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll() as $row) {
                $settings[$row['setting_key']] = (string)$row['setting_value'];
            }
        } catch (Throwable $e) {
            $settings = [];
        }
    }
    return array_key_exists($key, $settings) ? $settings[$key] : $default;
}

function site_upload_url(?string $filename): string
{
    if (!$filename) return '';
    $safe = basename($filename);
    $path = BASE_PATH . '/uploads/site/' . $safe;
    return is_file($path) ? app_url('uploads/site/' . rawurlencode($safe)) : '';
}

function slugify(string $value): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    return trim($value, '-') ?: 'page-' . bin2hex(random_bytes(3));
}


function sanitize_cms_html(string $html): string
{
    $html = preg_replace('#<(script|style|iframe|object|embed|form|input|button|textarea|svg|math)[^>]*>.*?</\\1>#is', '', $html) ?? '';
    $html = strip_tags($html, '<p><br><h1><h2><h3><h4><h5><h6><ul><ol><li><strong><b><em><i><u><blockquote><a><img><div><span><table><thead><tbody><tr><th><td><hr>');
    $html = preg_replace('/\\s+on[a-z]+\\s*=\\s*("[^"]*"|\'[^\']*\'|[^\\s>]+)/i', '', $html) ?? $html;
    $html = preg_replace('~(href|src)\s*=\s*(["\x27])\s*(javascript:|data:)[^"\x27]*\2~i', '$1="#"', $html) ?? $html;
    return $html;
}
