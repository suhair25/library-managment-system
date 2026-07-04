<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-clock-history me-2"></i>My Borrowing History</h1>
</div>

<?php if ($member): ?>
<div class="card mb-4">
    <div class="card-body">
        <strong><?= htmlspecialchars($member['full_name']) ?></strong>
        <span class="text-muted ms-2"><?= htmlspecialchars($member['member_code']) ?></span>
        <span class="badge badge-<?= $member['status'] ?> ms-2"><?= ucfirst($member['status']) ?></span>
    </div>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Book</th><th>ISBN</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($history)): ?>
                    <tr><td colspan="6" class="text-center py-4 text-muted">No borrowing history.</td></tr>
                    <?php else: ?>
                    <?php foreach ($history as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['title']) ?></td>
                        <td><code><?= htmlspecialchars($h['isbn']) ?></code></td>
                        <td><?= htmlspecialchars($h['issue_date'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($h['due_date'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($h['return_date'] ?? '-') ?></td>
                        <td><span class="badge badge-<?= $h['status'] ?>"><?= ucfirst($h['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
