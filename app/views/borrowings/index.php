<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-arrow-left-right me-2"></i>Borrow & Return</h1>
    <div>
        <a href="<?= $baseUrl ?>/borrowing/issue" class="btn btn-primary"><i class="bi bi-plus"></i> Issue Book</a>
        <a href="<?= $baseUrl ?>/borrowing/returnPage" class="btn btn-success"><i class="bi bi-arrow-return-left"></i> Return Book</a>
        <a href="<?= $baseUrl ?>/borrowing/reserve" class="btn btn-warning"><i class="bi bi-bookmark-plus"></i> Reserve</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header">Active Borrowings</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Member</th><th>Book</th><th>Issued</th><th>Due</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($borrowings)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No active borrowings.</td></tr>
                    <?php else: ?>
                    <?php foreach ($borrowings as $b): ?>
                    <tr class="<?= $b['status'] === 'overdue' ? 'table-danger' : '' ?>">
                        <td><?= htmlspecialchars($b['full_name']) ?> <small class="text-muted">(<?= htmlspecialchars($b['member_code']) ?>)</small></td>
                        <td><?= htmlspecialchars($b['title']) ?></td>
                        <td><?= htmlspecialchars($b['issue_date']) ?></td>
                        <td><?= htmlspecialchars($b['due_date']) ?></td>
                        <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($reservations)): ?>
<div class="card">
    <div class="card-header">Active Reservations</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Member</th><th>Book</th><th>Reserved On</th></tr></thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['full_name']) ?></td>
                        <td><?= htmlspecialchars($r['title']) ?></td>
                        <td><?= htmlspecialchars($r['created_at']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $paginationLinks ?? '' ?>
