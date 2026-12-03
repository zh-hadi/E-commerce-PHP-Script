<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$pdo = get_db();
$search = trim((string)($_GET['q'] ?? ''));
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$subId = filter_input(INPUT_GET, 'subcategory', FILTER_VALIDATE_INT) ?: 0;
$where = ['p.is_active=1'];
$params = [];
if ($search !== '') {
    $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($categoryId > 0) {
    $where[] = '(p.category_id=? OR p.subcategory_id=?)';
    $params[] = $categoryId;
    $params[] = $categoryId;
}
if ($subId > 0) {
    $where[] = 'p.subcategory_id=?';
    $params[] = $subId;
}
$sql = 'SELECT p.id,p.name,p.description,p.price,p.stock,p.image,c.name category_name,sc.name subcategory_name FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN categories sc ON sc.id=p.subcategory_id WHERE ' . implode(' AND ', $where) . ' ORDER BY p.created_at DESC';
$st = $pdo->prepare($sql);
$st->execute($params);
$products = $st->fetchAll();
$categories = $pdo->query('SELECT c.id,c.name,c.description,(SELECT COUNT(*) FROM products p WHERE p.is_active=1 AND (p.category_id=c.id OR p.subcategory_id=c.id)) product_count FROM categories c WHERE c.parent_id IS NULL AND c.is_active=1 ORDER BY c.sort_order,c.name')->fetchAll();
$subcategories = $pdo->query('SELECT id,parent_id,name FROM categories WHERE parent_id IS NOT NULL AND is_active=1 ORDER BY sort_order,name')->fetchAll();
$homeBanners = [];
try {
    $homeBanners = $pdo->query("SELECT * FROM banners WHERE is_active=1 AND (starts_at IS NULL OR starts_at<=NOW()) AND (ends_at IS NULL OR ends_at>=NOW()) ORDER BY sort_order,id DESC")->fetchAll();
} catch (Throwable $e) {
}
$pageTitle = ($search !== '' ? 'Search: ' . $search . ' — ' : '') . APP_NAME . ' Furniture';
$pageCss = 'home.css';
require BASE_PATH . '/includes/header.php';
?>
<?php if (!empty($homeBanners)): ?>
<section class="store-banner mb-5" aria-label="Featured offers">
    <?php if (count($homeBanners) > 1): ?>
    <div id="homepageBannerCarousel" class="carousel slide w-100" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-indicators">
            <?php foreach ($homeBanners as $bannerIndex => $banner): ?>
                <button type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide-to="<?= $bannerIndex ?>" class="<?= $bannerIndex === 0 ? 'active' : '' ?>" <?= $bannerIndex === 0 ? 'aria-current="true"' : '' ?> aria-label="Slide <?= $bannerIndex + 1 ?>"></button>
            <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php foreach ($homeBanners as $bannerIndex => $banner): ?>
                <div class="carousel-item <?= $bannerIndex === 0 ? 'active' : '' ?>">
                    <div class="store-banner">
                        <div class="store-banner-copy">
                            <span class="eyebrow">A HOME, WELL CONSIDERED</span>
                            <h1><?= e($banner['title']) ?></h1>
                            <?php if (trim((string)$banner['subtitle']) !== ''): ?><p><?= nl2br(e($banner['subtitle'])) ?></p><?php endif; ?>
                            <?php if (trim((string)$banner['button_text']) !== '' && trim((string)$banner['button_url']) !== ''): ?>
                                <a class="btn btn-dark btn-lg" href="<?= e($banner['button_url']) ?>"><?= e($banner['button_text']) ?> <i class="bi bi-arrow-right ms-2"></i></a>
                            <?php endif; ?>
                        </div>
                        <?php $bannerImageUrl = site_upload_url($banner['image'] ?? null); ?>
                        <?php if ($bannerImageUrl): ?><img class="store-banner-image" src="<?= e($bannerImageUrl) ?>" alt="<?= e($banner['title']) ?>"><?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide="prev" aria-label="Previous banner"><span class="carousel-control-prev-icon" aria-hidden="true"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide="next" aria-label="Next banner"><span class="carousel-control-next-icon" aria-hidden="true"></span></button>
    </div>
    <?php else: $banner = $homeBanners[0]; $bannerImageUrl = site_upload_url($banner['image'] ?? null); ?>
    <div class="store-banner w-100">
        <div class="store-banner-copy">
            <span class="eyebrow">A HOME, WELL CONSIDERED</span>
            <h1><?= e($banner['title']) ?></h1>
            <?php if (trim((string)$banner['subtitle']) !== ''): ?><p><?= nl2br(e($banner['subtitle'])) ?></p><?php endif; ?>
            <?php if (trim((string)$banner['button_text']) !== '' && trim((string)$banner['button_url']) !== ''): ?>
                <a class="btn btn-dark btn-lg" href="<?= e($banner['button_url']) ?>"><?= e($banner['button_text']) ?> <i class="bi bi-arrow-right ms-2"></i></a>
            <?php endif; ?>
        </div>
        <?php if ($bannerImageUrl): ?><img class="store-banner-image" src="<?= e($bannerImageUrl) ?>" alt="<?= e($banner['title']) ?>"><?php endif; ?>
    </div>
    <?php endif; ?>
</section>
<?php endif; ?>
<section class="mb-5">
    <div class="section-heading">
        <div><span class="eyebrow">SHOP BY ROOM</span>
            <h2>Find your space</h2>
        </div><span class="text-muted small">Considered pieces for everyday living</span>
    </div>
    <div class="category-strip"><?php foreach ($categories as $cat): ?><a class="category-tile <?= $categoryId === (int)$cat['id'] ? 'selected' : '' ?>" href="<?= e(app_url('public/index.php?category=' . (int)$cat['id'] . '#shop')) ?>"><span><?= e($cat['name']) ?></span><small><?= (int)$cat['product_count'] ?> pieces</small></a><?php endforeach; ?></div>
</section>
<section id="shop">
    <div class="section-heading align-items-end">
        <div><span class="eyebrow">THE COLLECTION</span>
            <h2><?= $search !== '' ? 'Search results' : ($categoryId ? 'Selected collection' : 'Furniture for every room') ?></h2>
            <p class="text-muted mb-0"><?= count($products) ?> pieces to explore</p>
        </div>
        <form action="<?= e(app_url('public/index.php')) ?>#shop" method="get" class="catalog-search"><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search furniture..."><button aria-label="Search"><i class="bi bi-search"></i></button></form>
    </div>
    <?php if ($categoryId): ?><div class="mb-3 d-flex flex-wrap gap-2"><a class="filter-chip" href="<?= e(app_url('public/index.php#shop')) ?>">All furniture</a><?php foreach ($subcategories as $sub): if ((int)$sub['parent_id'] !== $categoryId) continue; ?><a class="filter-chip <?= $subId === (int)$sub['id'] ? 'active' : '' ?>" href="<?= e(app_url('public/index.php?category=' . $categoryId . '&subcategory=' . (int)$sub['id'] . '#shop')) ?>"><?= e($sub['name']) ?></a><?php endforeach; ?></div><?php endif; ?>
    <?php if (!$products): ?><div class="empty-catalog">No furniture matched your selection. Try another category or search term.</div><?php else: ?><div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4"><?php foreach ($products as $product): ?><div class="col">
                    <article class="furniture-card h-100"><a class="furniture-card-image" href="<?= e(app_url('public/product.php?id=' . (int)$product['id'])) ?>"><img src="<?= e(product_image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" loading="lazy"></a>
                        <div class="furniture-card-body">
                            <div class="furniture-meta"><?= e($product['subcategory_name'] ?: $product['category_name'] ?: 'Furniture') ?></div>
                            <h3><a href="<?= e(app_url('public/product.php?id=' . (int)$product['id'])) ?>"><?= e($product['name']) ?></a></h3>
                            <p><?= e(mb_strimwidth($product['description'], 0, 105, '…')) ?></p>
                            <div class="furniture-card-bottom"><strong><?= e(format_price($product['price'])) ?></strong></div>
                            <div class="furniture-card-actions">
                                <?php if ((int)$product['stock'] > 0 && !is_admin()): ?>
                                    <form action="<?= e(app_url('customer/cart.php')) ?>" method="post" class="m-0">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-add-cart w-100"><i class="bi bi-bag-plus me-1"></i>Add to Cart</button>
                                    </form>
                                <?php else: ?>
                                    <button type="button" class="btn btn-add-cart w-100" disabled><?= (int)$product['stock'] > 0 ? 'Admin View' : 'Out of Stock' ?></button>
                                <?php endif; ?>
                                <a class="btn btn-view-details" href="<?= e(app_url('public/product.php?id=' . (int)$product['id'])) ?>">View Details</a>
                            </div>
                        </div>
                    </article>
                </div><?php endforeach; ?></div><?php endif; ?>
</section>
<section class="furniture-note mt-5">
    <div><span class="eyebrow">MADE FOR YOUR EVERYDAY</span>
        <h2>Good design is lived in.</h2>
        <p>Explore pieces selected for comfort, function and a sense of home. Need help choosing? Our team is happy to help.</p>
    </div><a href="<?= e(app_url('public/contact.php')) ?>" class="btn btn-outline-dark">Talk to our team</a>
</section>
<?php require BASE_PATH . '/includes/footer.php'; ?>