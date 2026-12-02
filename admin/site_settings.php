<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once BASE_PATH . '/includes/site_upload.php';
require_admin();
$pdo = get_db();
$fields = ['company_name' => 'Company / Store Name', 'company_description' => 'Company Description', 'company_email' => 'Company Email', 'company_phone' => 'Company Phone', 'company_address' => 'Company Address', 'social_facebook' => 'Facebook URL', 'social_youtube' => 'YouTube URL', 'social_instagram' => 'Instagram URL', 'copyright_text' => 'Copyright Text', 'footer_credit' => 'Footer Credit'];
if (is_post()) {
    verify_csrf();
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO site_settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
        foreach ($fields as $key => $label) {
            $value = trim((string)($_POST[$key] ?? ''));
            if (str_starts_with($key, 'social_') && $value !== '' && !filter_var($value, FILTER_VALIDATE_URL)) throw new RuntimeException($label . ' must be a valid URL.');
            if (strlen($value) > 5000) throw new RuntimeException($label . ' is too long.');
            $stmt->execute([$key, $value]);
        }
        $logo = upload_site_image($_FILES['logo'] ?? [], site_setting('logo'));
        if ($logo) $stmt->execute(['logo', $logo]);
        $pdo->commit();
        set_flash('success', 'Website settings updated successfully.');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash('danger', $e->getMessage());
    }
    redirect_to('admin/site_settings.php');
}
$pageTitle = 'Website Settings';
require BASE_PATH . '/includes/admin_header.php'; ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <h2 class="h5 fw-bold">Store Branding & Company Information</h2>
        <p class="text-muted">These values appear in the storefront header, footer and contact page.</p>
        <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Store Logo</label><input class="form-control" type="file" name="logo" accept="image/png,image/jpeg,image/webp">
                <div class="form-text">JPG, PNG or WEBP, maximum 5 MB.</div><?php if ($logo = site_upload_url(site_setting('logo'))): ?><img src="<?= e($logo) ?>" alt="Current logo" class="mt-3" style="max-height:65px;max-width:200px"><?php endif; ?>
            </div>
            <div class="row g-3"><?php foreach ($fields as $key => $label): ?><div class="col-md-6"><label class="form-label" for="<?= e($key) ?>"><?= e($label) ?></label><?php if (in_array($key, ['company_description', 'company_address', 'copyright_text', 'footer_credit'], true)): ?><textarea class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" rows="<?= $key === 'company_description' || $key === 'company_address' ? 3 : 2 ?>"><?= e(site_setting($key)) ?></textarea><?php else: ?><input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" value="<?= e(site_setting($key)) ?>" maxlength="500"><?php endif; ?></div><?php endforeach; ?></div><button class="btn btn-dark mt-4">Save Website Settings</button>
        </form>
    </div>
</div>
<?php require BASE_PATH . '/includes/admin_footer.php'; ?>