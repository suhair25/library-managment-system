<?php
/**
 * Application configuration
 */

$envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, " \t\"'");
        if (!array_key_exists($key, $_ENV)) {
            $_ENV[$key] = $value;
        }
    }
}

// Derive BASE_URL from APP_URL if set (e.g. http://localhost/esdlms/public)
$baseUrl = '/esdlms/public';
if (!empty($_ENV['APP_URL'])) {
    $parsed = parse_url($_ENV['APP_URL']);
    $baseUrl = rtrim($parsed['path'] ?? $baseUrl, '/');
}

return [
    'APP_NAME'       => $_ENV['APP_NAME'] ?? 'Library Management ERP System',
    'BASE_URL'       => $baseUrl,
    'FINE_RATE'      => (float) ($_ENV['FINE_RATE'] ?? 5),
    'MAX_BORROWINGS' => (int) ($_ENV['MAX_BORROWINGS'] ?? 3),
    'LOAN_DAYS'      => (int) ($_ENV['LOAN_DAYS'] ?? 14),
    'ITEMS_PER_PAGE' => (int) ($_ENV['ITEMS_PER_PAGE'] ?? 10),
];
