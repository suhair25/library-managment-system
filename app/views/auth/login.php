<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Library Management ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= rtrim($config['BASE_URL'] ?? '', '/') ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-wrapper">
        <div class="login-card">
            <div class="text-center mb-4">
                <i class="bi bi-book-half login-icon"></i>
                <h2 class="fw-bold">Library ERP</h2>
                <p class="text-muted">Sign in to your account</p>
            </div>

            <?php require dirname(__DIR__) . '/partials/alerts.php'; ?>

            <form action="<?= rtrim($config['BASE_URL'] ?? '', '/') ?>/auth/authenticate" method="POST" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username" required autofocus>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>
            </form>

            <div class="mt-4 text-center text-muted small">
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= rtrim($config['BASE_URL'] ?? '', '/') ?>/assets/js/main.js"></script>
</body>
</html>
