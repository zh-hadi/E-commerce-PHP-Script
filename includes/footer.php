</main>

<?php
$footerPages = [];
try {
    $footerPages = get_db()->query("SELECT title, slug FROM cms_pages WHERE is_published = 1 AND show_in_footer = 1 ORDER BY sort_order, title")->fetchAll();
} catch (Throwable $e) {
}
$siteName = site_setting('company_name', APP_NAME);
$logoUrl = site_upload_url(site_setting('logo'));
?>
<footer class="bg-dark text-light pt-5 pb-3 mt-auto">
    <div class="container">
        <div class="row g-4 pb-4">
            <div class="col-lg-4 col-md-6">
                <a href="<?= e(app_url('public/index.php')) ?>" class="d-inline-flex align-items-center gap-2 text-white text-decoration-none mb-3">
                    <?php if ($logoUrl): ?><img src="<?= e($logoUrl) ?>" alt="<?= e($siteName) ?>" style="max-width:160px;max-height:55px;object-fit:contain"><?php else: ?><span class="fs-4 fw-bold"><i class="bi bi-bag-check-fill text-warning me-2"></i><?= e($siteName) ?></span><?php endif; ?>
                </a>
                <p class="text-secondary mb-3"><?= nl2br(e(site_setting('company_description', 'Quality products, trusted service and a convenient shopping experience.'))) ?></p>
                <?php if (site_setting('company_address')): ?><p class="small text-secondary mb-1"><i class="bi bi-geo-alt me-2"></i><?= nl2br(e(site_setting('company_address'))) ?></p><?php endif; ?>
                <?php if (site_setting('company_phone')): ?><p class="small text-secondary mb-1"><i class="bi bi-telephone me-2"></i><?= e(site_setting('company_phone')) ?></p><?php endif; ?>
                <?php if (site_setting('company_email')): ?><p class="small text-secondary mb-3"><i class="bi bi-envelope me-2"></i><?= e(site_setting('company_email')) ?></p><?php endif; ?>
                <div class="d-flex gap-3 fs-5">
                    <?php foreach (['facebook' => 'facebook', 'youtube' => 'youtube', 'instagram' => 'instagram'] as $key => $icon): $url = site_setting('social_' . $key);
                        if ($url): ?><a class="text-light" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e(ucfirst($key)) ?>"><i class="bi bi-<?= e($icon) ?>"></i></a><?php endif;
                                                                                                                                                                                                    endforeach; ?>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h2 class="h6 fw-bold mb-3">Quick Links</h2>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a class="text-secondary text-decoration-none" href="<?= e(app_url('public/index.php')) ?>">Home / Shop</a></li>
                    <li><a class="text-secondary text-decoration-none" href="<?= e(app_url('public/contact.php')) ?>">Contact Us</a></li><?php foreach ($footerPages as $pg): ?><li><a class="text-secondary text-decoration-none" href="<?= e(app_url('public/page.php?slug=' . rawurlencode($pg['slug']))) ?>"><?= e($pg['title']) ?></a></li><?php endforeach; ?>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6">
                <h2 class="h6 fw-bold mb-3">Customer Service</h2>
                <ul class="list-unstyled small d-grid gap-2"><?php foreach (['about-us' => 'About Us', 'privacy-policy' => 'Privacy Policy', 'terms-and-conditions' => 'Terms & Conditions', 'return-policy' => 'Return Policy'] as $slug => $label): ?><li><a class="text-secondary text-decoration-none" href="<?= e(app_url('public/page.php?slug=' . $slug)) ?>"><?= e($label) ?></a></li><?php endforeach; ?></ul>
            </div>
            <div class="col-lg-4 col-md-6">
                <h2 class="h6 fw-bold mb-3">Subscribe to our newsletter</h2>
                <p class="text-secondary small">Get product updates and special offers in your inbox.</p>
                <form action="<?= e(app_url('public/subscribe.php')) ?>" method="post" class="input-group"><?= csrf_field() ?><input type="email" name="email" class="form-control" placeholder="Your email address" required maxlength="191"><button class="btn btn-warning fw-semibold" type="submit">Subscribe</button></form>
                <p class="small text-secondary mt-2 mb-0">We respect your privacy. Unsubscribe anytime.</p>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small text-secondary"><span><?= e(site_setting('copyright_text', '© ' . date('Y') . ' ' . $siteName . '. All rights reserved.')) ?></span><span><?= e(site_setting('footer_credit', '')) ?></span></div>
       
         <a class="nav-link small text-secondary" href="<?= e(app_url('auth/admin_login.php')) ?>">Admin</a>
                    
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
</body>

</html>