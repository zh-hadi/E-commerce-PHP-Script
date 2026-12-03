<?php

declare(strict_types=1);
$pageTitle = $pageTitle ?? ('Admin — ' . APP_NAME);
$currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="shortcut icon" href="<?= e(asset_url('fav.png')) ?>" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')) ?>">
    <?php
    if (empty($pageCss)) {
        $activeScript = realpath($_SERVER['SCRIPT_FILENAME'] ?? '') ?: '';
        $relativeScript = $activeScript !== '' && str_starts_with($activeScript, BASE_PATH) ? ltrim(substr($activeScript, strlen(BASE_PATH)), DIRECTORY_SEPARATOR) : '';
        $autoCssName = $relativeScript !== '' ? str_replace([DIRECTORY_SEPARATOR, '.php'], ['-', '.css'], $relativeScript) : '';
        $autoCssPath = $autoCssName !== '' ? BASE_PATH . '/assets/css/pages/' . $autoCssName : '';
        $pageCss = ($autoCssPath !== '' && is_file($autoCssPath)) ? $autoCssName : '';
    }
    if (!empty($pageCss)): ?>
        <link rel="stylesheet" href="<?= e(asset_url('css/pages/' . ltrim($pageCss, '/'))) ?>">
    <?php endif; ?>
</head>

<body class="bg-light">

    <div class="d-flex min-vh-100">
        <aside class="admin-sidebar bg-dark text-white p-3 d-flex flex-column flex-shrink-0">
            <a href="<?= e(app_url('admin/dashboard.php')) ?>" class="d-flex align-items-center gap-2 text-white text-decoration-none fs-5 fw-bold pb-3 mb-3 border-bottom border-secondary">
                <!-- <i class="bi bi-shield-lock-fill text-warning"></i> -->
                  <img src="<?= e(asset_url('logo.jpg')) ?>" alt="admin logo" style="max-height:42px;max-width:150px;object-fit:contain">
                <span> Admin</span>
                <!-- <span><?= e(APP_NAME) ?> Admin</span> -->
            </a>

            <ul class="nav nav-pills flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a href="<?= e(app_url('admin/dashboard.php')) ?>" class="nav-link text-white <?= $currentScript === 'dashboard.php' ? 'active bg-warning text-dark fw-semibold' : '' ?>">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(app_url('admin/categories.php')) ?>" class="nav-link text-white <?= $currentScript === 'categories.php' ? 'active bg-warning text-dark fw-semibold' : '' ?>">
                        <i class="bi bi-tags me-2"></i>Categories
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(app_url('admin/products.php')) ?>" class="nav-link text-white <?= in_array($currentScript, ['products.php', 'product_form.php'], true) ? 'active bg-warning text-dark fw-semibold' : '' ?>">
                        <i class="bi bi-box-seam me-2"></i>Products
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= e(app_url('admin/orders.php')) ?>" class="nav-link text-white <?= in_array($currentScript, ['orders.php', 'order_view.php'], true) ? 'active bg-warning text-dark fw-semibold' : '' ?>">
                        <i class="bi bi-receipt me-2"></i>Orders
                    </a>
                </li>
                <li class="nav-item mt-3 pt-3 border-top border-secondary"><span class="small text-secondary px-3">WEBSITE MANAGEMENT</span></li>
                <?php foreach ([['site_settings.php', 'sliders', 'Website Settings'], ['banners.php', 'images', 'Homepage Banners'], ['pages.php', 'file-earmark-text', 'Content Pages'], ['subscribers.php', 'envelope-paper', 'Subscribers']] as [$file, $icon, $label]): ?>
                    <li class="nav-item"><a href="<?= e(app_url('admin/' . $file)) ?>" class="nav-link text-white <?= $currentScript === $file ? 'active bg-warning text-dark fw-semibold' : '' ?>"><i class="bi bi-<?= e($icon) ?> me-2"></i><?= e($label) ?></a></li>
                <?php endforeach; ?>
                <li class="nav-item mt-3 pt-3 border-top border-secondary">
                    <a href="<?= e(app_url('public/index.php')) ?>" class="nav-link text-secondary">
                        <i class="bi bi-shop me-2"></i>View Storefront
                    </a>
                </li>
            </ul>

            <div class="pt-3 border-top border-secondary">
                <div class="small text-secondary mb-2">
                    Signed in as <strong class="text-white"><?= e($user['name'] ?? 'Admin') ?></strong>
                </div>
                <form action="<?= e(app_url('auth/logout.php')) ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0 fw-semibold"><?= e($headerHeading ?? 'Admin Panel') ?></h1>
                <!-- <span class="badge text-bg-dark">Administrator</span> -->
            </header>
            <main class="p-4 flex-grow-1">
                <?php require BASE_PATH . '/includes/flash.php'; ?>