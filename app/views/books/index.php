<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-book me-2"></i>Book Catalogue</h1>
    <?php if ($canEdit): ?>
    <a href="<?= $baseUrl ?>/book/create" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Add Book
    </a>
    <?php endif; ?>
</div>

<div class="search-bar">
    <form method="GET" action="<?= $baseUrl ?>/book" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Title, author, or ISBN..." value="<?= htmlspecialchars($search) ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Genre</label>
            <select name="genre" class="form-select">
                <option value="">All Genres</option>
                <?php foreach ($genres as $g): ?>
                <option value="<?= htmlspecialchars($g) ?>" <?= $genre === $g ? 'selected' : '' ?>><?= htmlspecialchars($g) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary me-2"><i class="bi bi-search"></i> Search</button>
            <a href="<?= $baseUrl ?>/book" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <span>Books List</span>
        <small class="text-muted"><?= $pagination->summary() ?></small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Genre</th>
                        <th>Total</th>
                        <th>Available</th>
                        <?php if ($canEdit): ?><th>Actions</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($books)): ?>
                    <tr><td colspan="<?= $canEdit ? 7 : 6 ?>" class="text-center py-4 text-muted">No books found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($books as $book): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($book['isbn']) ?></code></td>
                        <td><?= htmlspecialchars($book['title']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><span class="badge bg-secondary"><?= htmlspecialchars($book['genre']) ?></span></td>
                        <td><?= (int) $book['total_copies'] ?></td>
                        <td>
                            <?php $avail = (int) $book['available_copies']; ?>
                            <span class="badge <?= $avail > 0 ? 'bg-success' : 'bg-danger' ?>"><?= $avail ?></span>
                        </td>
                        <?php if ($canEdit): ?>
                        <td>
                            <a href="<?= $baseUrl ?>/book/edit/<?= $book['id'] ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="<?= $baseUrl ?>/book/delete/<?= $book['id'] ?>" method="POST" class="d-inline">
                                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger" data-confirm="Delete this book?"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $paginationLinks ?>

<script src="<?= $baseUrl ?>/assets/js/books.js"></script>
