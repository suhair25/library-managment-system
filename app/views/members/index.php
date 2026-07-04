<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-people me-2"></i>Member Management</h1>
    <a href="<?= $baseUrl ?>/member/create" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i>Register Member
    </a>
</div>

<div class="search-bar">
    <form method="GET" action="<?= $baseUrl ?>/member" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Name, member ID, or email..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">All Status</option>
                <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="suspended" <?= $status === 'suspended' ? 'selected' : '' ?>>Suspended</option>
                <option value="expired" <?= $status === 'expired' ? 'selected' : '' ?>>Expired</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Search</button>
            <a href="<?= $baseUrl ?>/member" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Members List</span>
        <small class="text-muted"><?= $pagination->summary() ?></small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Member ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Expiry</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($members)): ?>
                    <tr><td colspan="7" class="text-center py-4 text-muted">No members found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($members as $m): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($m['member_code']) ?></code></td>
                        <td><?= htmlspecialchars($m['full_name']) ?></td>
                        <td><?= htmlspecialchars($m['username'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($m['email']) ?></td>
                        <td><?= htmlspecialchars($m['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($m['membership_expiry']) ?></td>
                        <td><span class="badge badge-<?= $m['status'] ?>"><?= ucfirst($m['status']) ?></span></td>
                        <td>
                            <a href="<?= $baseUrl ?>/member/edit/<?= $m['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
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
