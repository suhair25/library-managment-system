<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
$loanDays = $config['LOAN_DAYS'] ?? 14;
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-book me-2"></i>Issue Book</h1>
    <a href="<?= $baseUrl ?>/borrowing" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="alert alert-info">
    <i class="bi bi-info-circle me-2"></i>
    Due date is automatically set to <strong><?= $loanDays ?> days</strong> from issue date.
    Max <strong><?= $config['MAX_BORROWINGS'] ?? 3 ?></strong> active borrowings per member.
    Members with unpaid fines cannot borrow.
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= $baseUrl ?>/borrowing/storeIssue" method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Member *</label>
                    <select name="member_id" class="form-select" required id="memberSelect">
                        <option value="">-- Choose Member --</option>
                        <?php foreach ($members as $m): ?>
                        <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['member_code'] . ' - ' . $m['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Book *</label>
                    <select name="book_id" class="form-select" required id="bookSelect">
                        <option value="">-- Choose Book --</option>
                        <?php foreach ($books as $b): ?>
                        <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title'] . ' (' . $b['available_copies'] . ' available)') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Issue Book</button>
        </form>
    </div>
</div>

<script src="<?= $baseUrl ?>/assets/js/borrowings.js"></script>
