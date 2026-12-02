<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$slug = trim((string)($_GET['slug'] ?? ''));
$st = get_db()->prepare('SELECT * FROM cms_pages WHERE slug=? AND is_published=1 LIMIT 1');
$st->execute([$slug]);
$page = $st->fetch();
if (!$page) {
    http_response_code(404);
    $pageTitle = 'Page Not Found';
} else {
    $pageTitle = ($page['meta_title'] ?: $page['title']) . ' — ' . site_setting('company_name', APP_NAME);
}
require BASE_PATH . '/includes/header.php'; ?><div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-lg-5">
        <h1 class="h2 fw-bold mb-4"><?= e($page['title'] ?? 'Page Not Found') ?></h1><?php if ($page): ?><article class="cms-content"><?= sanitize_cms_html((string)$page['content']) ?></article><?php else: ?><p class="text-muted">The page you requested could not be found.</p><a class="btn btn-dark" href="<?= e(app_url('public/index.php')) ?>">Back to Store</a><?php endif; ?>
    </div>
</div><?php require BASE_PATH . '/includes/footer.php'; ?>