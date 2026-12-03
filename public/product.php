<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id <= 0) {
    set_flash('warning', 'Invalid product selected.');
    redirect_to('public/index.php');
}

$pdo = get_db();
$stmt = $pdo->prepare('SELECT p.*, c.name AS category_name, sc.name AS subcategory_name FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN categories sc ON sc.id=p.subcategory_id WHERE p.id = ? AND p.is_active = 1 LIMIT 1');
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    set_flash('warning', 'Product not found or no longer available.');
    redirect_to('public/index.php');
}

$inStock = (int)$product['stock'] > 0;
$pageTitle = $product['name'] . ' — ' . APP_NAME;
$pageCss = 'product.css';
require BASE_PATH . '/includes/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
        <li class="breadcrumb-item"><a href="<?= e(app_url('public/index.php')) ?>">Shop</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($product['name']) ?></li>
    </ol>
</nav>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-md-5">
        <div class="row g-4 product-detail-layout">
            <div class="col-md-6">
                <div class="product-detail-frame">
                    <img src="<?= e(product_image_url($product['image'])) ?>" alt="<?= e($product['name']) ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-2">
                    <?php if ($inStock): ?>
                        <span class="badge text-bg-success">In Stock (<?= (int)$product['stock'] ?> available)</span>
                    <?php else: ?>
                        <span class="badge text-bg-danger">Out of Stock</span>
                    <?php endif; ?>
                </div>

                <div class="product-detail-category mb-2"><?= e($product['category_name'] ?? 'Furniture') ?><?= !empty($product['subcategory_name']) ? ' / ' . e($product['subcategory_name']) : '' ?></div>
                <h1 class="product-detail-title mb-3"><?= e($product['name']) ?></h1>
                <div class="product-detail-price mb-3"><?= e(format_price($product['price'])) ?></div>

                <div class="product-long-description mb-4"><?= nl2br(e($product['description'])) ?></div>

                <?php if ($inStock && !is_admin()): ?>
                    <form action="<?= e(app_url('customer/cart.php')) ?>" method="post" class="row g-2 align-items-end product-detail-actions">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">

                        <div class="col-4 col-sm-3">
                            <label for="quantity" class="form-label small fw-semibold">Quantity</label>
                            <input
                                type="number"
                                id="quantity"
                                name="quantity"
                                class="form-control"
                                value="1"
                                min="1"
                                max="<?= (int)$product['stock'] ?>"
                                required>
                        </div>
                        <div class="col-8 col-sm-9">
                            <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                                <i class="bi bi-cart-plus me-2"></i>Add to Shopping Cart
                            </button>
                        </div>
                    </form>
                <?php elseif (is_admin()): ?>
                    <div class="alert alert-info small mb-0">
                        You are logged in as an administrator. <a href="<?= e(app_url('admin/product_form.php?id=' . (int)$product['id'])) ?>">Edit this product</a>.
                    </div>
                <?php else: ?>
                    <button class="btn btn-secondary w-100 py-2" disabled>Currently Unavailable</button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>