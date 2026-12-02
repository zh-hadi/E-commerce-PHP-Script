<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();
$pdo = get_db();
if (is_post()) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    if ($id && $action === 'delete') {
        $pdo->prepare('DELETE FROM newsletter_subscribers WHERE id=?')->execute([$id]);
        set_flash('success', 'Subscriber removed.');
    } elseif ($id && $action === 'toggle') {
        $pdo->prepare("UPDATE newsletter_subscribers SET status=IF(status='subscribed','unsubscribed','subscribed') WHERE id=?")->execute([$id]);
        set_flash('success', 'Subscriber status updated.');
    }
    redirect_to('admin/subscribers.php');
}
$rows = $pdo->query('SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC')->fetchAll();
$pageTitle = 'Newsletter Subscribers';
require BASE_PATH . '/includes/admin_header.php'; ?><div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5 fw-bold">Newsletter Subscribers (<?= count($rows) ?>)</h2>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Email</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody><?php foreach ($rows as $r): ?><tr>
                            <td><?= e($r['email']) ?></td>
                            <td><?= e($r['subscribed_at']) ?></td>
                            <td><?= e($r['status']) ?></td>
                            <td class="text-end">
                                <form method="post" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="toggle"><button class="btn btn-sm btn-outline-secondary">Toggle</button></form>
                                <form method="post" class="d-inline" onsubmit="return confirm('Remove subscriber?')"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="hidden" name="action" value="delete"><button class="btn btn-sm btn-outline-danger">Delete</button></form>
                            </td>
                        </tr><?php endforeach; ?></tbody>
            </table>
        </div>
    </div>
</div><?php require BASE_PATH . '/includes/admin_footer.php'; ?>