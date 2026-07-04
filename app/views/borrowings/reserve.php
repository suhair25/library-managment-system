<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-bookmark-plus me-2"></i>Reserve Book</h1>
    <a href="<?= $baseUrl ?>/dashboard" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="alert alert-warning">
    <i class="bi bi-info-circle me-2"></i>Reservations are only available for books with no copies currently available.
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= $baseUrl ?>/borrowing/storeReserve" method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

            <?php if ($isStaff): ?>
            <div class="mb-3">
                <label class="form-label">Select Member *</label>
                <select name="member_id" class="form-select" required>
                    <option value="">-- Choose Member --</option>
                    <?php foreach ($members as $m): ?>
                    <option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['member_code'] . ' - ' . $m['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php else: ?>
            <input type="hidden" name="member_id" value="<?= (int) $defaultMemberId ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label">Select Book (Unavailable) *</label>
                <select name="book_id" class="form-select" required>
                    <option value="">-- Choose Book --</option>
                    <?php foreach ($books as $b): ?>
                    <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['title'] . ' - ' . $b['author']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($books)): ?>
                <small class="text-muted">All books are currently available. No reservations needed.</small>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-warning" <?= empty($books) ? 'disabled' : '' ?>>
                <i class="bi bi-bookmark-plus"></i> Reserve Book
            </button>
        </form>
    </div>
</div>
