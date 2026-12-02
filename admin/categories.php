<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pdo = get_db();
$errors = [];
$form = ['id'=>0,'name'=>'','description'=>'','parent_id'=>'','sort_order'=>0,'is_active'=>1];
if (isset($_GET['edit'])) {
    $st=$pdo->prepare('SELECT * FROM categories WHERE id=?'); $st->execute([(int)$_GET['edit']]);
    $found=$st->fetch(); if ($found) $form=$found;
}
if (is_post()) {
    verify_csrf(); $action=(string)($_POST['action']??'save');
    if ($action==='delete') {
        $id=(int)($_POST['id']??0);
        if ($id>0) {
            // Products retain integrity: category references become NULL; children become top-level categories.
            $pdo->prepare('UPDATE categories SET parent_id=NULL WHERE parent_id=?')->execute([$id]);
            $pdo->prepare('UPDATE products SET category_id=NULL WHERE category_id=?')->execute([$id]);
            $pdo->prepare('UPDATE products SET subcategory_id=NULL WHERE subcategory_id=?')->execute([$id]);
            $pdo->prepare('DELETE FROM categories WHERE id=?')->execute([$id]);
            set_flash('success','Category deleted. Linked products were kept.');
        }
        redirect_to('admin/categories.php');
    }
    $form=['id'=>(int)($_POST['id']??0),'name'=>trim((string)($_POST['name']??'')),'description'=>trim((string)($_POST['description']??'')),'parent_id'=>trim((string)($_POST['parent_id']??'')),'sort_order'=>(int)($_POST['sort_order']??0),'is_active'=>isset($_POST['is_active'])?1:0];
    if (mb_strlen($form['name'])<2 || mb_strlen($form['name'])>100) $errors['name']='Name must be between 2 and 100 characters.';
    $parentId=$form['parent_id']===''?null:(int)$form['parent_id'];
    if ($parentId!==null) {
        $st=$pdo->prepare('SELECT id,parent_id FROM categories WHERE id=?'); $st->execute([$parentId]); $parent=$st->fetch();
        if (!$parent || $parent['parent_id']!==null) $errors['parent_id']='Choose a valid top-level category. Subcategories cannot have another parent.';
        if ($parentId===$form['id']) $errors['parent_id']='A category cannot be its own parent.';
    }
    if ($parentId !== null && $form['id'] > 0) {
        $childCheck=$pdo->prepare('SELECT COUNT(*) FROM categories WHERE parent_id=?');
        $childCheck->execute([$form['id']]);
        if ((int)$childCheck->fetchColumn() > 0) $errors['parent_id']='This category already has subcategories. Move or remove them before changing its parent.';
    }
    if (!$errors) {
        $duplicate=$pdo->prepare('SELECT COUNT(*) FROM categories WHERE name=? AND parent_id <=> ? AND id<>?');
        $duplicate->execute([$form['name'],$parentId,$form['id']]);
        if ((int)$duplicate->fetchColumn()>0) $errors['name']='A category with this name already exists at this level.';
    }
    if (!$errors) {
        try {
            if ($form['id']) {
                $st=$pdo->prepare('UPDATE categories SET name=?,description=?,parent_id=?,sort_order=?,is_active=? WHERE id=?');
                $st->execute([$form['name'],$form['description']?:null,$parentId,$form['sort_order'],$form['is_active'],$form['id']]);
            } else {
                $st=$pdo->prepare('INSERT INTO categories(name,description,parent_id,sort_order,is_active) VALUES(?,?,?,?,?)');
                $st->execute([$form['name'],$form['description']?:null,$parentId,$form['sort_order'],$form['is_active']]);
            }
            set_flash('success','Category saved successfully.'); redirect_to('admin/categories.php');
        } catch (PDOException $e) { $errors['name']='This category name could not be saved. Please check for a duplicate.'; }
    }
}
$parents=$pdo->query('SELECT id,name FROM categories WHERE parent_id IS NULL ORDER BY name')->fetchAll();
$categories=$pdo->query('SELECT c.*,p.name parent_name,(SELECT COUNT(*) FROM products pr WHERE pr.category_id=c.id OR pr.subcategory_id=c.id) product_count FROM categories c LEFT JOIN categories p ON p.id=c.parent_id ORDER BY COALESCE(c.parent_id,c.id),c.parent_id IS NOT NULL,c.sort_order,c.name')->fetchAll();
$pageTitle='Categories'; $headerHeading='Category Management'; require BASE_PATH.'/includes/admin_header.php';
?>
<div class="row g-4"><div class="col-lg-4"><div class="card border-0 shadow-sm"><div class="card-body p-4"><h2 class="h5 fw-semibold mb-3"><?= $form['id']?'Edit Category':'Add Category' ?></h2>
<form method="post" data-ajax-form novalidate><?=csrf_field()?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)$form['id'] ?>">
<div class="mb-3"><label class="form-label" for="name">Category name *</label><input class="form-control <?=isset($errors['name'])?'is-invalid':''?>" id="name" name="name" value="<?=e((string)$form['name'])?>" maxlength="100" required><?php if(isset($errors['name'])):?><div class="invalid-feedback d-block js-field-error"><?=e($errors['name'])?></div><?php endif;?></div>
<div class="mb-3"><label class="form-label" for="parent_id">Parent category</label><select class="form-select" id="parent_id" name="parent_id"><option value="">None — main category</option><?php foreach($parents as $p): if((int)$p['id']===(int)$form['id'])continue;?><option value="<?=$p['id']?>" <?=((string)$form['parent_id']===(string)$p['id'])?'selected':''?>><?=e($p['name'])?></option><?php endforeach;?></select><div class="form-text">Leave empty for a main category. Select one to create a subcategory.</div><?php if(isset($errors['parent_id'])):?><div class="invalid-feedback d-block"><?=e($errors['parent_id'])?></div><?php endif;?></div>
<div class="mb-3"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4"><?=e((string)$form['description'])?></textarea></div>
<div class="row g-3"><div class="col-6"><label class="form-label" for="sort_order">Sort order</label><input class="form-control" type="number" id="sort_order" name="sort_order" value="<?= (int)$form['sort_order'] ?>"></div><div class="col-6 d-flex align-items-end"><div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" <?= (int)$form['is_active']?'checked':'' ?>><label class="form-check-label" for="is_active">Active</label></div></div></div>
<button class="btn btn-dark mt-3">Save Category</button><?php if($form['id']):?> <a class="btn btn-outline-secondary mt-3" href="<?=e(app_url('admin/categories.php'))?>">Cancel</a><?php endif;?></form></div></div></div>
<div class="col-lg-8"><div class="card border-0 shadow-sm"><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 mb-0">Categories &amp; Subcategories</h2><span class="text-muted small"><?=count($categories)?> total</span></div><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Name</th><th>Type</th><th>Products</th><th>Status</th><th class="text-end">Actions</th></tr></thead><tbody><?php foreach($categories as $c):?><tr><td><strong><?= $c['parent_id']?'↳ ':'' ?><?=e($c['name'])?></strong><?php if($c['description']):?><div class="small text-muted"><?=e(mb_strimwidth($c['description'],0,70,'…'))?></div><?php endif;?></td><td><?= $c['parent_id']?'Subcategory':'Main category' ?><?php if($c['parent_name']):?><div class="small text-muted"><?=e($c['parent_name'])?></div><?php endif;?></td><td><?= (int)$c['product_count']?></td><td><?= (int)$c['is_active']?'Active':'Hidden' ?></td><td class="text-end"><a class="btn btn-sm btn-outline-dark" href="?edit=<?=(int)$c['id']?>">Edit</a><form method="post" class="d-inline" onsubmit="return confirm('Delete this category? Products will remain in the store.');"><?=csrf_field()?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$c['id']?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach;?><?php if(!$categories):?><tr><td colspan="5" class="text-center text-muted py-4">No categories created yet.</td></tr><?php endif;?></tbody></table></div></div></div></div></div>
<?php require BASE_PATH.'/includes/admin_footer.php'; ?>
