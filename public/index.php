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
require BASE_PATH . '/includes/header.php';
?>
<section class="furniture-hero mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7"><span class="eyebrow">A HOME, WELL CONSIDERED</span>
            <h1>Furniture that feels<br><em>like it belongs.</em></h1>
            <p>Thoughtful pieces, honest materials and everyday comfort. Find the right fit for every room.</p><a href="#shop" class="btn btn-dark btn-lg">Explore the collection <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
        <div class="col-lg-5"><img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1200&q=85" alt="Warm contemporary living room" class="hero-photo"></div>
    </div>
</section>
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
                            <div class="furniture-card-bottom"><strong><?= e(format_price($product['price'])) ?></strong><a href="<?= e(app_url('public/product.php?id=' . (int)$product['id'])) ?>" aria-label="View <?= e($product['name']) ?>"><i class="bi bi-arrow-up-right"></i></a></div>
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