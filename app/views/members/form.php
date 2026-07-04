<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
$member = $member ?? [];
$history = $history ?? [];
$isEdit = !empty($member['id']);
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-person-plus me-2"></i><?= $isEdit ? 'Edit Member' : 'Register Member' ?></h1>
    <a href="<?= $baseUrl ?>/member" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<?php if ($isEdit): ?>
<div class="row mb-3">
    <div class="col-auto">
        <form action="<?= $baseUrl ?>/member/renew/<?= $member['id'] ?>" method="POST" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-arrow-repeat"></i> Renew Membership</button>
        </form>
        <?php if ($member['status'] !== 'suspended'): ?>
        <form action="<?= $baseUrl ?>/member/suspend/<?= $member['id'] ?>" method="POST" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <button type="submit" class="btn btn-warning btn-sm" data-confirm="Suspend this member?"><i class="bi bi-pause-circle"></i> Suspend</button>
        </form>
        <?php else: ?>
        <form action="<?= $baseUrl ?>/member/activate/<?= $member['id'] ?>" method="POST" class="d-inline">
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
            <button type="submit" class="btn btn-info btn-sm"><i class="bi bi-play-circle"></i> Activate</button>
        </form>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-body">
        <form action="<?= $baseUrl ?>/member/<?= $isEdit ? 'update/' . $member['id'] : 'store' ?>" method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

            <?php if ($isEdit): ?>
            <div class="mb-3">
                <label class="form-label">Member ID</label>
                <input type="text" class="form-control" readonly value="<?= htmlspecialchars($member['member_code']) ?>">
            </div>
            <?php endif; ?>

            <div class="col-12 mb-4">
                <div class="card border-secondary bg-light">
                    <div class="card-body p-3">
                        <h5 class="card-title mb-2">Login Credentials</h5>
                        <p class="card-text text-muted small mb-3">Set or update this member's login username and password here.</p>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" value="<?= htmlspecialchars(($loginUser['username'] ?? $member['email'] ?? '') ) ?>" placeholder="Use email or custom username">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <?php if (!$isEdit): ?><span class="text-danger">*</span><?php else: ?><small class="text-muted">(optional)</small><?php endif; ?></label>
                                <input type="password" name="password" class="form-control" placeholder="<?= $isEdit ? 'Leave blank to keep existing password' : 'Set a new password for this member' ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm Password <?= $isEdit ? '' : '<span class="text-danger">*</span>' ?></label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="<?= $isEdit ? 'Leave blank to keep existing password' : 'Confirm the member password' ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($member['full_name'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($member['email'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($member['phone'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Membership Start</label>
                    <input type="date" name="membership_start" class="form-control" value="<?= htmlspecialchars($member['membership_start'] ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Membership Expiry</label>
                    <input type="date" name="membership_expiry" class="form-control" value="<?= htmlspecialchars($member['membership_expiry'] ?? date('Y-m-d', strtotime('+1 year'))) ?>">
                </div>
                <?php if ($isEdit): ?>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $member['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="suspended" <?= $member['status'] === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                        <option value="expired" <?= $member['status'] === 'expired' ? 'selected' : '' ?>>Expired</option>
                    </select>
                </div>
                <?php endif; ?>
                <div class="col-12 mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($member['address'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Member' : 'Register Member' ?>
            </button>
        </form>
    </div>
</div>

<?php if ($isEdit && !empty($history)): ?>
<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2"></i>Borrowing History</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Book</th><th>Issued</th><th>Due</th><th>Returned</th><th>Status</th></tr></thead>
                <tbody>
                    <?php foreach ($history as $h): ?>
                    <tr>
                        <td><?= htmlspecialchars($h['title']) ?></td>
                        <td><?= htmlspecialchars($h['issue_date'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($h['due_date'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($h['return_date'] ?? '-') ?></td>
                        <td><span class="badge badge-<?= $h['status'] ?>"><?= ucfirst($h['status']) ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>
