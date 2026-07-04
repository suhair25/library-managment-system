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
                    <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Total</th><th>Available</th><th>Borrowed</th></tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                    <tr><td colspan="6" class="text-center py-4">No books in inventory.</td></tr>
                    <?php else: ?>
                    <?php foreach ($books as $b): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($b['isbn']) ?></code></td>
                        <td><?= htmlspecialchars($b['title']) ?></td>
                        <td><?= htmlspecialchars($b['author']) ?></td>
                        <td><?= (int) $b['total_copies'] ?></td>
                        <td><?= (int) $b['available_copies'] ?></td>
                        <td><?= (int) $b['total_copies'] - (int) $b['available_copies'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
