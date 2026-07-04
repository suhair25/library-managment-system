<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-file-earmark-bar-graph me-2"></i>Reports</h1>
</div>

<div class="row">
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-trophy fs-1 text-primary mb-3"></i>
                <h5>Most Borrowed Books</h5>
                <p class="text-muted small">Top books by borrow count</p>
                <a href="<?= $baseUrl ?>/report/mostBorrowed" class="btn btn-outline-primary btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-exclamation-triangle fs-1 text-danger mb-3"></i>
                <h5>Overdue Books</h5>
                <p class="text-muted small">Books past due date</p>
                <a href="<?= $baseUrl ?>/report/overdue" class="btn btn-outline-danger btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-calendar3 fs-1 text-info mb-3"></i>
                <h5>Monthly Activity</h5>
                <p class="text-muted small">Borrowing trends by month</p>
                <a href="<?= $baseUrl ?>/report/monthly" class="btn btn-outline-info btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-boxes fs-1 text-success mb-3"></i>
                <h5>Inventory Status</h5>
                <p class="text-muted small">Available vs borrowed copies</p>
                <a href="<?= $baseUrl ?>/report/inventory" class="btn btn-outline-success btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-4 mb-3">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="bi bi-currency-rupee fs-1 text-warning mb-3"></i>
                <h5>Outstanding Fines</h5>
                <p class="text-muted small">Unpaid fines summary</p>
                <a href="<?= $baseUrl ?>/report/outstandingFines" class="btn btn-outline-warning btn-sm">View Report</a>
            </div>
        </div>
    </div>
</div>
