<?php

declare(strict_types=1);
$pageTitle = $pageTitle ?? APP_NAME;
$user = current_user();
$cartCount = cart_count();
$siteName = site_setting('company_name', APP_NAME);
$logoUrl = site_upload_url(site_setting('logo'));
$navPages = [];
try {
    $navPages = get_db()->query("SELECT title, slug FROM cms_pages WHERE is_published = 1 AND show_in_header = 1 ORDER BY sort_order, title LIMIT 8")->fetchAll();
} catch (Throwable $e) {
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?= e(asset_url('fav.png')) ?>" type="image/x-icon">
    <title><?= e($pageTitle) ?></title>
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

<body class="d-flex flex-column min-vh-100 bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= e(app_url('public/index.php')) ?>">
                <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($siteName) ?>" style="max-height:42px;max-width:150px;object-fit:contain"><?php else: ?><i class="bi bi-bag-check-fill text-warning"></i><?php endif; ?>
                <!-- <span><?= e($siteName) ?></span> -->
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= e(app_url('public/index.php')) ?>">Shop</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="<?= e(app_url('public/contact.php')) ?>">Contact Us</a></li>
                    <?php foreach ($navPages as $navPage): ?><li class="nav-item"><a class="nav-link" href="<?= e(app_url('public/page.php?slug=' . rawurlencode($navPage['slug']))) ?>"><?= e($navPage['title']) ?></a></li><?php endforeach; ?>
                    <?php if (is_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="<?= e(app_url('admin/dashboard.php')) ?>">
                                <i class="bi bi-speedometer2 me-1"></i>Admin Panel
                            </a>
                        </li>
                    <?php elseif (is_customer()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= e(app_url('customer/dashboard.php')) ?>">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= e(app_url('customer/orders.php')) ?>">My Orders</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?= e(app_url('public/index.php')) ?>" method="get">
                    <div class="input-group input-group-sm">
                        <input type="search" name="q" class="form-control" placeholder="Search products..." value="<?= e($_GET['q'] ?? '') ?>">
                        <button class="btn btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
                    </div>
                </form>

                <ul class="navbar-nav align-items-lg-center gap-lg-2">
                    <?php if (!is_admin()): ?>
                        <li class="nav-item">
                            <a class="btn btn-outline-warning btn-sm position-relative" href="<?= e(app_url('customer/cart.php')) ?>">
                                <i class="bi bi-cart3 me-1"></i>Cart
                                <?php if ($cartCount > 0): ?>
                                    <span class="badge rounded-pill bg-danger ms-1"><?= $cartCount ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php if ($user): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle text-white" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i><?= e($user['name']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="<?= e(app_url('admin/dashboard.php')) ?>">Admin Dashboard</a></li>
                                    <li><a class="dropdown-item" href="<?= e(app_url('admin/products.php')) ?>">Manage Products</a></li>
                                    <li><a class="dropdown-item" href="<?= e(app_url('admin/orders.php')) ?>">Manage Orders</a></li>
                                <?php else: ?>
                                    <li><a class="dropdown-item" href="<?= e(app_url('customer/dashboard.php')) ?>">Dashboard</a></li>
                                    <li><a class="dropdown-item" href="<?= e(app_url('customer/profile.php')) ?>">My Profile</a></li>
                                    <li><a class="dropdown-item" href="<?= e(app_url('customer/orders.php')) ?>">Order History</a></li>
                                <?php endif; ?>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form action="<?= e(app_url('auth/logout.php')) ?>" method="post" class="px-2">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger w-100">
                                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= e(app_url('auth/login.php')) ?>">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-warning btn-sm fw-semibold" href="<?= e(app_url('auth/register.php')) ?>">Register</a>
                        </li>
                       
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        <?php require BASE_PATH . '/includes/flash.php'; ?>