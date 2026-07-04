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
                <thead><tr><th>Month</th><th>Borrowings</th></tr></thead>
                <tbody>
                    <?php if (empty($data)): ?>
                    <tr><td colspan="2" class="text-center py-4">No data available.</td></tr>
                    <?php else: ?>
                    <?php foreach ($data as $row): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['month']) ?></td>
                        <td><strong><?= (int) $row['count'] ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
