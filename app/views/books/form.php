<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
$book = $book ?? [];
$isEdit = !empty($book['id']);
?>
<?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

<div class="page-header">
    <h1><i class="bi bi-book me-2"></i><?= $isEdit ? 'Edit Book' : 'Add New Book' ?></h1>
    <a href="<?= $baseUrl ?>/book" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= $baseUrl ?>/book/<?= $isEdit ? 'update/' . $book['id'] : 'store' ?>" method="POST" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">ISBN *</label>
                    <input type="text" name="isbn" class="form-control" required value="<?= htmlspecialchars($book['isbn'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($book['title'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Author *</label>
                    <input type="text" name="author" class="form-control" required value="<?= htmlspecialchars($book['author'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Genre *</label>
                    <input type="text" name="genre" class="form-control" required list="genreList" value="<?= htmlspecialchars($book['genre'] ?? '') ?>">
                    <datalist id="genreList">
                        <?php foreach ($genres as $g): ?>
                        <option value="<?= htmlspecialchars($g) ?>">
                        <?php endforeach; ?>
                        <option value="Fiction">
                        <option value="Non-Fiction">
                        <option value="Technology">
                        <option value="Science Fiction">
                        <option value="Mystery">
                        <option value="Fantasy">
                        <option value="Classic">
                        <option value="Young Adult">
                    </datalist>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Publisher</label>
                    <input type="text" name="publisher" class="form-control" value="<?= htmlspecialchars($book['publisher'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Publication Year</label>
                    <input type="number" name="publication_year" class="form-control" min="1000" max="2099" value="<?= htmlspecialchars($book['publication_year'] ?? '') ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Total Copies *</label>
                    <input type="number" name="total_copies" class="form-control" required min="1" value="<?= (int) ($book['total_copies'] ?? 1) ?>">
                </div>
                <div class="col-12 mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($book['description'] ?? '') ?></textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i><?= $isEdit ? 'Update Book' : 'Add Book' ?>
            </button>
        </form>
    </div>
</div>
