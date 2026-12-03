<?php

declare(strict_types=1);

define('APP_NAME', 'Furniture Shop');
define('APP_ENV', 'development');
// Automatically detect the project URL from its folder under Apache's document root.
// Works with any XAMPP folder name: /ecom, /hadi, /myshop, etc.
$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
$projectRoot = realpath(__DIR__ . '/..') ?: dirname(__DIR__);
$documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');
$projectRoot = str_replace('\\', '/', $projectRoot);

if ($documentRoot !== '' && stripos($projectRoot, $documentRoot . '/') === 0) {
    $basePath = substr($projectRoot, strlen($documentRoot));
    define('BASE_URL', '/' . trim($basePath, '/'));
} else {
    // Fallback for non-standard hosting layouts.
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $publicPos = strpos($scriptName, '/public/');
    if ($publicPos !== false) {
        $basePath = substr($scriptName, 0, $publicPos);
    } else {
        $basePath = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
    }
    define('BASE_URL', $basePath === '/' ? '' : $basePath);
}
define('BASE_PATH', dirname(__DIR__));
define('UPLOAD_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products');
define('UPLOAD_URL', BASE_URL . '/uploads/products');
define('CURRENCY_SYMBOL', '৳');
define('DEFAULT_TIMEZONE', 'Asia/Dhaka');

date_default_timezone_set(DEFAULT_TIMEZONE);

if (APP_ENV === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL);
}
