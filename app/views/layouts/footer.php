        </main>
    </div>

    <?php
    $config = require dirname(__DIR__, 2) . '/config/app.php';
    $baseUrl = rtrim($config['BASE_URL'] ?? '', '/');
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        window.BASE_URL = '<?= $baseUrl ?>';
    </script>
    <script src="<?= $baseUrl ?>/assets/js/main.js"></script>
</body>
</html>
