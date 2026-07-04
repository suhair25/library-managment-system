<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-arrow-return-left me-2"></i>Return Book</h1>
    <a href="<?= $baseUrl ?>/borrowing" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Member</th><th>Book</th><th>Due Date</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($borrowings)): ?>
                    <tr><td colspan="5" class="text-center py-4 text-muted">No books to return.</td></tr>
                    <?php else: ?>
                    <?php foreach ($borrowings as $b): ?>
                    <tr class="<?= $b['status'] === 'overdue' ? 'table-danger' : '' ?>">
                        <td><?= htmlspecialchars($b['full_name']) ?></td>
                        <td><?= htmlspecialchars($b['title']) ?></td>
                        <td><?= htmlspecialchars($b['due_date']) ?></td>
                        <td><span class="badge badge-<?= $b['status'] ?>"><?= ucfirst($b['status']) ?></span></td>
                        <td>
                            <form action="<?= $baseUrl ?>/borrowing/storeReturn" method="POST" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <input type="hidden" name="borrowing_id" value="<?= $b['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-success" data-confirm="Confirm return of this book?">
                                    <i class="bi bi-check"></i> Return
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
