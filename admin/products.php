<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/upload.php';
require_admin();

$pdo = get_db();

if (is_post() && ($_POST['action'] ?? '') === 'delete') {
    verify_csrf();
    $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);

    if ($productId && $productId > 0) {
        $stmt = $pdo->prepare('SELECT image FROM products WHERE id = ? LIMIT 1');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        if ($product) {
            $del = $pdo->prepare('DELETE FROM products WHERE id = ?');
            $del->execute([$productId]);
            delete_product_image($product['image']);
            set_flash('success', 'Product deleted successfully.');
        }
    }
    redirect_to('admin/products.php');
}

$products = $pdo->query('SELECT p.*, c.name AS category_name, sc.name AS subcategory_name FROM products p LEFT JOIN categories c ON c.id=p.category_id LEFT JOIN categories sc ON sc.id=p.subcategory_id ORDER BY p.created_at DESC')->fetchAll();

$pageTitle = 'Manage Products — ' . APP_NAME;
$headerHeading = 'Product Management';
require BASE_PATH . '/includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted small mb-0">Total Products: <strong><?= count($products) ?></strong></p>
    <a href="<?= e(app_url('admin/product_form.php')) ?>" class="btn btn-dark btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Add New Product
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($products)): ?>
            <div class="p-5 text-center text-muted">
                No products found. Click <strong>Add New Product</strong> to create one.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $prod): ?>
                            <tr>
                                <td>
                                    <img src="<?= e(product_image_url($prod['image'])) ?>" alt="<?= e($prod['name']) ?>" class="rounded border" style="width: 52px; height: 52px; object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= e($prod['name']) ?></div>
                                    <div class="small text-muted"><?= e(mb_strimwidth($prod['description'], 0, 70, '...')) ?></div>
                                </td>
                                <td><?=e($prod['category_name']??'Uncategorized')?><?php if(!empty($prod['subcategory_name'])):?><div class="small text-muted"><?=e($prod['subcategory_name'])?></div><?php endif;?></td>
                                <td class="fw-semibold"><?= e(format_price($prod['price'])) ?></td>
                                <td>
                                    <?php if ((int)$prod['stock'] <= 5): ?>
                                        <span class="badge text-bg-danger"><?= (int)$prod['stock'] ?> left</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-light border"><?= (int)$prod['stock'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ((int)$prod['is_active'] === 1): ?>
                                        <span class="badge text-bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Hidden</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="<?= e(app_url('admin/product_form.php?id=' . (int)$prod['id'])) ?>" class="btn btn-sm btn-outline-primary">
                                            Edit
                                        </a>
                                        <form method="post" onsubmit="return confirm('Delete this product permanently?');">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="product_id" value="<?= (int)$prod['id'] ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require BASE_PATH . '/includes/admin_footer.php'; ?>
