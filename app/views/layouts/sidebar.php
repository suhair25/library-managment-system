<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
$role = Auth::role();
$currentUrl = $_GET['url'] ?? 'dashboard';
?>
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <i class="bi bi-book-half"></i>
                <span>Library ERP</span>
            </div>
            <ul class="sidebar-nav">
                <li>
                    <a href="<?= $baseUrl ?>/dashboard" class="<?= str_starts_with($currentUrl, 'dashboard') ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li class="nav-section">Catalogue</li>
                <li>
                    <a href="<?= $baseUrl ?>/book" class="<?= str_starts_with($currentUrl, 'book') ? 'active' : '' ?>">
                        <i class="bi bi-book"></i> Books
                    </a>
                </li>

                <?php if (Auth::hasRole(['admin', 'librarian'])): ?>
                <li class="nav-section">Management</li>
                <li>
                    <a href="<?= $baseUrl ?>/member" class="<?= str_starts_with($currentUrl, 'member') ? 'active' : '' ?>">
                        <i class="bi bi-people"></i> Members
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/borrowing" class="<?= str_starts_with($currentUrl, 'borrowing') ? 'active' : '' ?>">
                        <i class="bi bi-arrow-left-right"></i> Borrow & Return
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/fine" class="<?= str_starts_with($currentUrl, 'fine') ? 'active' : '' ?>">
                        <i class="bi bi-currency-rupee"></i> Fines
                    </a>
                </li>
                <?php endif; ?>

                <?php if ($role === 'member'): ?>
                <li class="nav-section">My Account</li>
                <li>
                    <a href="<?= $baseUrl ?>/member/history" class="<?= str_contains($currentUrl, 'history') ? 'active' : '' ?>">
                        <i class="bi bi-clock-history"></i> My History
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/borrowing/reserve" class="<?= str_contains($currentUrl, 'reserve') ? 'active' : '' ?>">
                        <i class="bi bi-bookmark-plus"></i> Reserve Book
                    </a>
                </li>
                <li>
                    <a href="<?= $baseUrl ?>/fine" class="<?= str_starts_with($currentUrl, 'fine') ? 'active' : '' ?>">
                        <i class="bi bi-currency-rupee"></i> My Fines
                    </a>
                </li>
                <?php endif; ?>

                <?php if (Auth::hasRole(['admin', 'librarian'])): ?>
                <li class="nav-section">Reports</li>
                <li>
                    <a href="<?= $baseUrl ?>/report" class="<?= str_starts_with($currentUrl, 'report') ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-bar-graph"></i> Reports
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </aside>
