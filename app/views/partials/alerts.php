<?php
$flash = Flash::get();
if ($flash):
    $alertClass = $flash['type'] === 'success' ? 'alert-success' : 'alert-danger';
?>
<div class="alert <?= $alertClass ?> alert-dismissible fade show" role="alert">
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
