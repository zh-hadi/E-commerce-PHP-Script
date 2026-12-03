<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/site_upload.php';
require_admin();
$pdo = get_db();
if (is_post()) {
    verify_csrf();
    try {
        $action = $_POST['action'] ?? 'save';
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'delete') {
            $st = $pdo->prepare('SELECT image FROM banners WHERE id=?');
            $st->execute([$id]);
            $old = $st->fetchColumn();
            $pdo->prepare('DELETE FROM banners WHERE id=?')->execute([$id]);
            if ($old && is_file(BASE_PATH . '/uploads/site/' . basename($old))) @unlink(BASE_PATH . '/uploads/site/' . basename($old));
            set_flash('success', 'Banner deleted.');
        } else {
            $st = $pdo->prepare('SELECT image FROM banners WHERE id=?');
            $st->execute([$id]);
            $old = $id ? $st->fetchColumn() : null;
            $image = upload_site_image($_FILES['image'] ?? [], $old ?: null);
            $title = trim((string)($_POST['title'] ?? ''));
            if ($title === '') throw new RuntimeException('Banner title is required.');
            $buttonUrl = trim((string)($_POST['button_url'] ?? ''));
            if ($buttonUrl !== '' && !preg_match('~^(https?://|/(?!/))~i', $buttonUrl)) throw new RuntimeException('Button URL must be an http(s) URL or a local path.');
            $startsAtInput = trim((string)($_POST['starts_at'] ?? ''));
            $endsAtInput = trim((string)($_POST['ends_at'] ?? ''));
            $startsTimestamp = $startsAtInput !== '' ? strtotime($startsAtInput) : null;
            $endsTimestamp = $endsAtInput !== '' ? strtotime($endsAtInput) : null;
            if ($startsAtInput !== '' && $startsTimestamp === false) throw new RuntimeException('Please enter a valid banner start date.');
            if ($endsAtInput !== '' && $endsTimestamp === false) throw new RuntimeException('Please enter a valid banner end date.');
            if ($startsTimestamp !== null && $endsTimestamp !== null && $endsTimestamp < $startsTimestamp) throw new RuntimeException('Banner end date must be after the start date.');
            $startsAt = $startsTimestamp !== null ? date('Y-m-d H:i:s', $startsTimestamp) : null;
            $endsAt = $endsTimestamp !== null ? date('Y-m-d H:i:s', $endsTimestamp) : null;
            $values = [$title, trim((string)($_POST['subtitle'] ?? '')), $image, trim((string)($_POST['button_text'] ?? '')), $buttonUrl, isset($_POST['is_active']) ? 1 : 0, (int)($_POST['sort_order'] ?? 0), $startsAt, $endsAt];
            if ($id) {
                $values[] = $id;
                $pdo->prepare('UPDATE banners SET title=?,subtitle=?,image=?,button_text=?,button_url=?,is_active=?,sort_order=?,starts_at=?,ends_at=? WHERE id=?')->execute($values);
            } else {
                $pdo->prepare('INSERT INTO banners(title,subtitle,image,button_text,button_url,is_active,sort_order,starts_at,ends_at) VALUES(?,?,?,?,?,?,?,?,?)')->execute($values);
            }
            set_flash('success', 'Banner saved.');
        }
    } catch (Throwable $e) {
        set_flash('danger', $e->getMessage());
    }
    redirect_to('admin/banners.php');
}
$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT * FROM banners WHERE id=?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
$rows = $pdo->query('SELECT * FROM banners ORDER BY sort_order,id DESC')->fetchAll();
$pageTitle = 'Homepage Banners';
require BASE_PATH . '/includes/admin_header.php'; ?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 fw-bold"><?= $edit ? 'Edit Banner' : 'Add Homepage Banner' ?></h2>
                <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
                    <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label">Subtitle</label><textarea class="form-control" name="subtitle" rows="2"><?= e($edit['subtitle'] ?? '') ?></textarea></div>
                    <div class="mb-3"><label class="form-label">Banner Image</label><input class="form-control" type="file" name="image" accept="image/png,image/jpeg,image/webp"><?php if (!empty($edit['image'])): ?><img class="mt-2" style="max-height:70px" src="<?= e(site_upload_url($edit['image'])) ?>"><?php endif; ?></div>
                    <div class="row g-2">
                        <div class="col-6"><label class="form-label">Button Text</label><input class="form-control" name="button_text" value="<?= e($edit['button_text'] ?? '') ?>"></div>
                        <div class="col-6"><label class="form-label">Button URL</label><input class="form-control" name="button_url" value="<?= e($edit['button_url'] ?? '') ?>"></div>
                    </div>
                    <div class="row g-2 mt-2">
                        <div class="col-md-6"><label class="form-label">Show From (optional)</label><input class="form-control" type="datetime-local" name="starts_at" value="<?= !empty($edit['starts_at']) ? e(date('Y-m-d\TH:i', strtotime($edit['starts_at']))) : '' ?>"></div>
                        <div class="col-md-6"><label class="form-label">Show Until (optional)</label><input class="form-control" type="datetime-local" name="ends_at" value="<?= !empty($edit['ends_at']) ? e(date('Y-m-d\TH:i', strtotime($edit['ends_at']))) : '' ?>"></div>
                    </div>
                    <div class="form-text">Leave both dates empty to display the banner whenever it is active.</div>
                    <div class="row mt-3">
                        <div class="col-6"><label class="form-label">Sort Order</label><input class="form-control" type="number" name="sort_order" value="<?= (int)($edit['sort_order'] ?? 0) ?>"></div>
                        <div class="col-6 pt-4">
                            <div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="active" <?= !isset($edit['is_active']) || (int)$edit['is_active'] === 1 ? 'checked' : '' ?>><label class="form-check-label" for="active">Active</label></div>
                        </div>
                    </div><button class="btn btn-dark mt-3">Save Banner</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h5 fw-bold">Homepage Banners</h2><?php foreach ($rows as $b): ?><div class="d-flex gap-3 border-bottom py-3 align-items-center"><?php if ($b['image']): ?><img src="<?= e(site_upload_url($b['image'])) ?>" style="width:110px;height:65px;object-fit:cover" alt=""><?php endif; ?><div class="flex-grow-1"><strong><?= e($b['title']) ?></strong>
                            <div class="small text-muted"><?= e($b['subtitle']) ?></div>
                            <?php if (!empty($b['starts_at']) || !empty($b['ends_at'])): ?><div class="small text-muted mt-1">Schedule: <?= !empty($b['starts_at']) ? e(date('d M Y H:i', strtotime($b['starts_at']))) : 'Any time' ?> — <?= !empty($b['ends_at']) ? e(date('d M Y H:i', strtotime($b['ends_at']))) : 'No end date' ?></div><?php endif; ?>
                            <span class="badge <?= $b['is_active'] ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $b['is_active'] ? 'Active' : 'Inactive' ?></span>
                        </div><a class="btn btn-sm btn-outline-dark" href="?edit=<?= (int)$b['id'] ?>">Edit</a>
                        <form method="post" onsubmit="return confirm('Delete banner?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$b['id'] ?>"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                    </div><?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php require BASE_PATH . '/includes/admin_footer.php'; ?>