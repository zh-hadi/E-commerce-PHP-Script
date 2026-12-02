<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pdo = get_db();
if (is_post()) {
    verify_csrf();
    $action = $_POST['action'] ?? 'save';
    try {
        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare('DELETE FROM cms_pages WHERE id=?')->execute([$id]);
            set_flash('success', 'Page deleted.');
        } else {
            $id = (int)($_POST['id'] ?? 0);
            $title = trim((string)($_POST['title'] ?? ''));
            $slug = slugify(trim((string)($_POST['slug'] ?? '')) ?: $title);
            $content = trim((string)($_POST['content'] ?? ''));
            if ($title === '' || $content === '') throw new RuntimeException('Title and content are required.');
            $data = [$title, $slug, $content, trim((string)($_POST['meta_title'] ?? '')), trim((string)($_POST['meta_description'] ?? '')), isset($_POST['is_published']) ? 1 : 0, isset($_POST['show_in_header']) ? 1 : 0, isset($_POST['show_in_footer']) ? 1 : 0, (int)($_POST['sort_order'] ?? 0)];
            if ($id) {
                $data[] = $id;
                $pdo->prepare('UPDATE cms_pages SET title=?,slug=?,content=?,meta_title=?,meta_description=?,is_published=?,show_in_header=?,show_in_footer=?,sort_order=? WHERE id=?')->execute($data);
            } else {
                $pdo->prepare('INSERT INTO cms_pages(title,slug,content,meta_title,meta_description,is_published,show_in_header,show_in_footer,sort_order) VALUES(?,?,?,?,?,?,?,?,?)')->execute($data);
            }
            set_flash('success', 'Page saved.');
        }
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
    }
    redirect_to('admin/pages.php');
}
$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM cms_pages WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
$pages = $pdo->query('SELECT * FROM cms_pages ORDER BY sort_order,title')->fetchAll();
$pageTitle = 'Content Pages';
require BASE_PATH . '/includes/admin_header.php'; ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 fw-bold"><?= $edit ? 'Edit Page' : 'Create Page' ?></h2>
                <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>"><input type="hidden" name="action" value="save">
                    <div class="mb-3"><label class="form-label">Page Title</label><input class="form-control" name="title" required maxlength="180" value="<?= e($edit['title'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">URL Slug</label><input class="form-control" name="slug" value="<?= e($edit['slug'] ?? '') ?>" placeholder="auto from title"></div>
                    <div class="mb-3"><label class="form-label">Page Content (HTML supported)</label><textarea class="form-control" name="content" rows="10" required><?= e($edit['content'] ?? '') ?></textarea></div>
                    <div class="mb-3"><label class="form-label">SEO Meta Title</label><input class="form-control" name="meta_title" value="<?= e($edit['meta_title'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">SEO Meta Description</label><textarea class="form-control" name="meta_description" rows="2"><?= e($edit['meta_description'] ?? '') ?></textarea></div>
                    <div class="row g-2">
                        <div class="col-4"><label class="form-label">Sort Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
                        <div class="col-8 pt-4">
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_published" id="pub" <?= !isset($edit['is_published']) || (int)$edit['is_published'] === 1 ? 'checked' : '' ?>><label for="pub">Published</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="show_in_header" id="head" <?= (int)($edit['show_in_header'] ?? 0) ? 'checked' : '' ?>><label for="head">Show in header</label></div>
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="show_in_footer" id="foot" <?= !isset($edit['show_in_footer']) || (int)$edit['show_in_footer'] === 1 ? 'checked' : '' ?>><label for="foot">Show in footer</label></div>
                        </div>
                    </div><button class="btn btn-dark mt-3">Save Page</button><?php if ($edit): ?> <a class="btn btn-outline-secondary mt-3" href="<?= e(app_url('admin/pages.php')) ?>">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 fw-bold">Website Pages</h2>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Menu</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($pages as $pg): ?><tr>
                                    <td><strong><?= e($pg['title']) ?></strong>
                                        <div class="small text-muted">/<?= e($pg['slug']) ?></div>
                                    </td>
                                    <td><?= (int)$pg['is_published'] ? 'Published' : 'Draft' ?></td>
                                    <td><?= (int)$pg['show_in_header'] ? 'Header ' : '' ?><?= (int)$pg['show_in_footer'] ? 'Footer' : '' ?></td>
                                    <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="?edit=<?= (int)$pg['id'] ?>">Edit</a>
                                        <form method="post" class="d-inline" onsubmit="return confirm('Delete this page?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$pg['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                                    </td>
                                </tr><?php endforeach; ?></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require BASE_PATH . '/includes/admin_footer.php'; ?>