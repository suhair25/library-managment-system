<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><?= htmlspecialchars($reportTitle) ?></h1>
    <div>
        <button onclick="window.print()" class="btn btn-outline-secondary btn-sm"><i class="bi bi-printer"></i> Print</button>
        <a href="<?= $baseUrl ?>/report" class="btn btn-outline-primary btn-sm"><i class="bi bi-arrow-left"></i> Back</a>
    </div>
</div>

<div class="report-header">
    <h2>Library Management ERP System</h2>
    <p><?= htmlspecialchars($reportTitle) ?> — Generated on <?= date('F j, Y') ?></p>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped report-table mb-0">
                <thead>
                    <tr><th>Member</th><th>Book</th><th>Days Overdue</th><th>Amount (Rs.)</th><th>Contact</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($data)): ?>
                    <tr><td colspan="5" class="text-center py-4">No outstanding fines.</td></tr>
                    <?php else: ?>
                    <?php
                    $total = 0;
                    foreach ($data as $row):
                        $total += (float) $row['amount'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($row['full_name']) ?> (<?= htmlspecialchars($row['member_code']) ?>)</td>
                        <td><?= htmlspecialchars($row['book_title']) ?></td>
                        <td><?= (int) $row['days_overdue'] ?></td>
                        <td><strong>Rs.<?= number_format((float) $row['amount'], 2) ?></strong></td>
                        <td><?= htmlspecialchars($row['phone'] ?? $row['email']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table-warning fw-bold">
                        <td colspan="3" class="text-end">Total Outstanding:</td>
                        <td colspan="2">Rs.<?= number_format($total, 2) ?></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
