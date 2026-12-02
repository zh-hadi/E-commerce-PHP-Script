<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$pageTitle = 'Contact Us — ' . site_setting('company_name', APP_NAME);
require BASE_PATH . '/includes/header.php'; ?><div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-lg-5">
        <h1 class="h2 fw-bold mb-4">Contact Us</h1>
        <p class="text-muted">We would be happy to help with your order or any questions.</p>
        <div class="row g-4">
            <div class="col-md-6">
                <h2 class="h6">Company Information</h2><?php if (site_setting('company_address')): ?><p><i class="bi bi-geo-alt me-2"></i><?= nl2br(e(site_setting('company_address'))) ?></p><?php endif; ?><?php if (site_setting('company_phone')): ?><p><i class="bi bi-telephone me-2"></i><?= e(site_setting('company_phone')) ?></p><?php endif; ?><?php if (site_setting('company_email')): ?><p><i class="bi bi-envelope me-2"></i><a href="mailto:<?= e(site_setting('company_email')) ?>"><?= e(site_setting('company_email')) ?></a></p><?php endif; ?>
            </div>
            <div class="col-md-6">
                <h2 class="h6">Business</h2>
                <p><?= e(site_setting('company_name', APP_NAME)) ?></p>
                <p class="text-muted small">For order-related questions, please include your order number when contacting us.</p>
            </div>
        </div>
    </div>
</div><?php require BASE_PATH . '/includes/footer.php'; ?>