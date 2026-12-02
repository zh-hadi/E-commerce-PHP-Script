<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/upload.php';
require_admin();
$pdo = get_db();
$editId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$isEdit = $editId && $editId > 0;
$product = ['id' => 0, 'name' => '', 'description' => '', 'price' => '', 'stock' => '0', 'image' => null, 'is_active' => 1, 'category_id' => '', 'subcategory_id' => ''];
if ($isEdit) {
    $st = $pdo->prepare('SELECT * FROM products WHERE id=?');
    $st->execute([$editId]);
    $found = $st->fetch();
    if (!$found) {
        set_flash('warning', 'Product not found.');
        redirect_to('admin/products.php');
    }
    $product = $found;
}
$errors = [];
if (is_post()) {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $priceRaw = trim((string)($_POST['price'] ?? ''));
    $stockRaw = trim((string)($_POST['stock'] ?? ''));
    $categoryRaw = trim((string)($_POST['category_id'] ?? ''));
    $subcategoryRaw = trim((string)($_POST['subcategory_id'] ?? ''));
    $active = isset($_POST['is_active']) ? 1 : 0;
    if (mb_strlen($name) < 2 || mb_strlen($name) > 180) $errors['name'] = 'Product name must be between 2 and 180 characters.';
    if (mb_strlen($description) < 20) $errors['description'] = 'Please write a useful product description (at least 20 characters).';
    if ($priceRaw === '' || !is_numeric($priceRaw) || (float)$priceRaw < 0 || (float)$priceRaw > 99999999.99) $errors['price'] = 'Enter a valid price in BDT.';
    if ($stockRaw === '' || filter_var($stockRaw, FILTER_VALIDATE_INT) === false || (int)$stockRaw < 0) $errors['stock'] = 'Stock must be a whole number equal to or greater than zero.';
    $categoryId = $categoryRaw === '' ? null : (int)$categoryRaw;
    $subcategoryId = $subcategoryRaw === '' ? null : (int)$subcategoryRaw;
    if ($categoryId === null) {
        $errors['category_id'] = 'Please choose a main category.';
    } else {
        $st = $pdo->prepare('SELECT id FROM categories WHERE id=? AND parent_id IS NULL AND is_active=1');
        $st->execute([$categoryId]);
        if (!$st->fetch()) $errors['category_id'] = 'Choose a valid active main category.';
    }
    if ($subcategoryId !== null) {
        $st = $pdo->prepare('SELECT id FROM categories WHERE id=? AND parent_id=? AND is_active=1');
        $st->execute([$subcategoryId, $categoryId]);
        if (!$st->fetch()) $errors['subcategory_id'] = 'Choose a subcategory belonging to the selected category.';
    }
    $newImage = $product['image'];
    if (!$errors && !empty($_FILES['image']['name'])) {
        $upload = handle_product_image_upload($_FILES['image'], $product['image']);
        if (!$upload['ok']) $errors['image'] = $upload['error'];
        else $newImage = $upload['filename'];
    }
    if (!$errors) {
        if ($isEdit) {
            $st = $pdo->prepare('UPDATE products SET name=?,description=?,price=?,stock=?,image=?,is_active=?,category_id=?,subcategory_id=? WHERE id=?');
            $st->execute([$name, $description, (float)$priceRaw, (int)$stockRaw, $newImage, $active, $categoryId, $subcategoryId, $editId]);
        } else {
            $st = $pdo->prepare('INSERT INTO products(name,description,price,stock,image,is_active,category_id,subcategory_id) VALUES(?,?,?,?,?,?,?,?)');
            $st->execute([$name, $description, (float)$priceRaw, (int)$stockRaw, $newImage, $active, $categoryId, $subcategoryId]);
        }
        set_flash('success', $isEdit ? 'Product updated successfully.' : 'Product created successfully.');
        redirect_to('admin/products.php');
    }
    $product = array_merge($product, ['name' => $name, 'description' => $description, 'price' => $priceRaw, 'stock' => $stockRaw, 'category_id' => $categoryRaw, 'subcategory_id' => $subcategoryRaw, 'is_active' => $active]);
}
$mainCategories = $pdo->query('SELECT id,name FROM categories WHERE parent_id IS NULL AND is_active=1 ORDER BY sort_order,name')->fetchAll();
$subcategories = $pdo->query('SELECT id,name,parent_id FROM categories WHERE parent_id IS NOT NULL AND is_active=1 ORDER BY sort_order,name')->fetchAll();
$pageTitle = ($isEdit ? 'Edit Product' : 'Add Product') . ' — ' . APP_NAME;
$headerHeading = $isEdit ? 'Edit Product' : 'Add New Product';
require BASE_PATH . '/includes/admin_header.php';
?>
<div class="mb-3"><a href="<?= e(app_url('admin/products.php')) ?>" class="btn btn-outline-secondary btn-sm">&larr; Back to Products</a></div>
<div class="card border-0 shadow-sm">
    <div class="card-body p-4 p-lg-5">
        <form method="post" enctype="multipart/form-data" data-ajax-form novalidate><?= csrf_field() ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="mb-3"><label class="form-label" for="name">Product name *</label><input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" maxlength="180" value="<?= e((string)$product['name']) ?>" required><?php if (isset($errors['name'])): ?><div class="invalid-feedback d-block"><?= e($errors['name']) ?></div><?php endif; ?></div>
                    <div class="mb-3"><label class="form-label" for="description">Full product description *</label><textarea class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>" id="description" name="description" rows="11" required><?= e((string)$product['description']) ?></textarea><?php if (isset($errors['description'])): ?><div class="invalid-feedback d-block"><?= e($errors['description']) ?></div><?php endif; ?><div class="form-text">Include materials, dimensions, finish, care instructions and delivery notes.</div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="price">Price (৳ BDT) *</label><input class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" type="number" step="0.01" min="0" id="price" name="price" value="<?= e((string)$product['price']) ?>" required><?php if (isset($errors['price'])): ?><div class="invalid-feedback d-block"><?= e($errors['price']) ?></div><?php endif; ?></div>
                        <div class="col-md-6"><label class="form-label" for="stock">Available stock *</label><input class="form-control <?= isset($errors['stock']) ? 'is-invalid' : '' ?>" type="number" min="0" step="1" id="stock" name="stock" value="<?= e((string)$product['stock']) ?>" required><?php if (isset($errors['stock'])): ?><div class="invalid-feedback d-block"><?= e($errors['stock']) ?></div><?php endif; ?></div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><label class="form-label" for="category_id">Main category *</label><select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id" required>
                                <option value="">Choose category</option><?php foreach ($mainCategories as $c): ?><option value="<?= $c['id'] ?>" <?= ((string)$product['category_id'] === (string)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                            </select><?php if (isset($errors['category_id'])): ?><div class="invalid-feedback d-block"><?= e($errors['category_id']) ?></div><?php endif; ?></div>
                        <div class="col-md-6"><label class="form-label" for="subcategory_id">Subcategory</label><select class="form-select <?= isset($errors['subcategory_id']) ? 'is-invalid' : '' ?>" id="subcategory_id" name="subcategory_id">
                                <option value="">Choose subcategory (optional)</option><?php foreach ($subcategories as $c): ?><option value="<?= $c['id'] ?>" data-parent="<?= $c['parent_id'] ?>" <?= ((string)$product['subcategory_id'] === (string)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
                            </select><?php if (isset($errors['subcategory_id'])): ?><div class="invalid-feedback d-block"><?= e($errors['subcategory_id']) ?></div><?php endif; ?></div>
                    </div>
                    <div class="form-check form-switch mt-4"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?= (int)$product['is_active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="is_active">Publish product in storefront</label></div>
                </div>
                <div class="col-lg-4"><label class="form-label" for="image">Product photo</label><input type="file" class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?> mb-2" id="image" name="image" accept="image/jpeg,image/png,image/webp"><?php if (isset($errors['image'])): ?><div class="invalid-feedback d-block"><?= e($errors['image']) ?></div><?php endif; ?><div class="furniture-image-preview mt-3"><img src="<?= e(product_image_url($product['image'])) ?>" alt="Product preview" class="img-fluid"></div>
                    <p class="small text-muted mt-2">JPG, PNG or WEBP. Maximum 2MB. Use a clear product photo with a neutral background.</p>
                    <div class="alert alert-light border small">Furniture tip: use landscape product images with consistent lighting for a clean catalog.</div>
                </div>
            </div>
            <hr class="my-4"><button type="submit" class="btn btn-dark px-4"><?= $isEdit ? 'Save Product Changes' : 'Create Product' ?></button>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const main = document.getElementById('category_id'),
            sub = document.getElementById('subcategory_id');
        if (!main || !sub) return;
        const filter = () => {
            [...sub.options].forEach((o, i) => {
                if (i === 0) return;
                const show = o.dataset.parent === main.value;
                o.hidden = !show;
                if (!show && o.selected) sub.value = '';
            });
        };
        main.addEventListener('change', filter);
        filter();
    });
</script>
<?php require BASE_PATH . '/includes/admin_footer.php'; ?>