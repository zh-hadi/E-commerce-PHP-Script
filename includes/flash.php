<?php
declare(strict_types=1);

$flashes = get_flashes();
foreach ($flashes as $flash):
    $alertType = e($flash['type']);
?>
<div class="alert alert-<?= $alertType ?> alert-dismissible fade show" role="alert">
    <?= e($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endforeach; ?>
