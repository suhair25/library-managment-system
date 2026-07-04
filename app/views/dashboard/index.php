<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-speedometer2 me-2"></i>Dashboard</h1>
</div>

<!-- KPI Cards -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card books h-100">
            <div class="card-body">
                <div class="kpi-label">Total Books</div>
                <div class="kpi-value"><?= number_format($stats['totalBooks']) ?></div>
                <i class="bi bi-book stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card members h-100">
            <div class="card-body">
                <div class="kpi-label">Active Members</div>
                <div class="kpi-value"><?= number_format($stats['activeMembers']) ?></div>
                <i class="bi bi-people stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card borrowed h-100">
            <div class="card-body">
                <div class="kpi-label">Borrowed Today</div>
                <div class="kpi-value"><?= number_format($stats['borrowedToday']) ?></div>
                <i class="bi bi-arrow-left-right stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card kpi-card fines h-100">
            <div class="card-body">
                <div class="kpi-label">Outstanding Fines</div>
                <div class="kpi-value">Rs.<?= number_format($stats['outstandingFines'], 0) ?></div>
                <i class="bi bi-currency-rupee stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mb-4">
    <div class="col-lg-8 mb-3">
        <div class="card chart-card h-100">
            <div class="card-header">Monthly Borrowing Activity</div>
            <div class="chart-container">
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-3">
        <div class="card chart-card h-100">
            <div class="card-header">Inventory Status</div>
            <div class="chart-container">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-6 mb-3">
        <div class="card chart-card h-100">
            <div class="card-header">Most Borrowed Books</div>
            <div class="chart-container">
                <canvas id="mostBorrowedChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6 mb-3">
        <div class="card h-100">
            <div class="card-header">Recent Activity</div>
            <ul class="list-group list-group-flush recent-activity-list">
                <?php if (empty($recentBorrowings)): ?>
                <li class="list-group-item text-muted text-center">No recent activity</li>
                <?php else: ?>
                <?php foreach ($recentBorrowings as $r): ?>
                <li class="list-group-item d-flex justify-content-between">
                    <span><strong><?= htmlspecialchars($r['full_name']) ?></strong> - <?= htmlspecialchars($r['title']) ?></span>
                    <span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span>
                </li>
                <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<script>
window.dashboardData = {
    monthly: <?= json_encode($monthlyActivity) ?>,
    mostBorrowed: <?= json_encode($mostBorrowed) ?>,
    inventory: <?= json_encode($inventory) ?>
};
</script>
<script src="<?= $baseUrl ?>/assets/js/dashboard.js"></script>
