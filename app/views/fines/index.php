<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-currency-rupee me-2"></i><?= $canManage ? 'Fine Management' : 'My Fines' ?></h1>
</div>

<div class="alert alert-info">
    Fine rate: <strong>Rs.<?= number_format($fineRate, 0) ?> per overdue day</strong>
</div>

<div class="search-bar">
    <form method="GET" action="<?= $baseUrl ?>/fine" class="row g-3 align-items-end">
        <?php if ($canManage): ?>
        <div class="col-md-5">
            <label class="form-label">Search Member</label>
            <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search) ?>">
        </div>
        <?php endif; ?>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="unpaid" <?= $status === 'unpaid' ? 'selected' : '' ?>>Unpaid</option>
                <option value="paid" <?= $status === 'paid' ? 'selected' : '' ?>>Paid</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Filter</button>
            <a href="<?= $baseUrl ?>/fine" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Fines List</span>
        <small class="text-muted"><?= $pagination->summary() ?></small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <?php if ($canManage): ?><th>Member</th><?php endif; ?>
                        <th>Book</th>
                        <th>Days Overdue</th>
                        <th>Amount (Rs.)</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($fines)): ?>
                    <tr><td colspan="<?= $canManage ? 6 : 5 ?>" class="text-center py-4 text-muted">No fines found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($fines as $f): ?>
                    <tr>
                        <?php if ($canManage): ?>
                        <td><?= htmlspecialchars($f['full_name']) ?> <small class="text-muted">(<?= htmlspecialchars($f['member_code']) ?>)</small></td>
                        <?php endif; ?>
                        <td><?= htmlspecialchars($f['book_title']) ?></td>
                        <td><?= (int) $f['days_overdue'] ?></td>
                        <td><strong>Rs.<?= number_format((float) $f['amount'], 2) ?></strong></td>
                        <td><span class="badge badge-<?= $f['status'] ?>"><?= ucfirst($f['status']) ?></span></td>
                        <td>
                            <?php if ($f['status'] === 'unpaid'): ?>
                            <form action="<?= $baseUrl ?>/fine/pay/<?= $f['id'] ?>" method="POST" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <button type="submit" class="btn btn-sm btn-success" data-confirm="Record payment of Rs.<?= number_format((float) $f['amount'], 2) ?>?">
                                    <i class="bi bi-cash"></i> Pay
                                </button>
                            </form>
                            <?php else: ?>
                            <small class="text-muted"><?= htmlspecialchars($f['paid_at'] ?? '') ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $paginationLinks ?>

<script src="<?= $baseUrl ?>/assets/js/fines.js"></script>
