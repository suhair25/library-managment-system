<?php
/**
 * Base Controller - view rendering, redirects, input helpers
 */

class Controller
{
    protected array $config;

    public function __construct()
    {
        $loaded = require dirname(__DIR__) . '/config/app.php';
        if (!is_array($loaded)) {
            throw new RuntimeException('Invalid app config: expected array, got ' . gettype($loaded));
        }
        $this->config = $loaded;
    }

    /**
     * Render a view inside the main layout
     */
    protected function view(string $view, array $data = [], bool $useLayout = true): void
    {
        extract($data);

        $viewFile = dirname(__DIR__) . '/views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("View not found: {$view}");
        }

        if ($useLayout) {
            $contentView = $viewFile;
            require dirname(__DIR__) . '/views/layouts/header.php';
            require dirname(__DIR__) . '/views/layouts/sidebar.php';
            echo '<main class="main-content">';
            require $contentView;
            require dirname(__DIR__) . '/views/layouts/footer.php';
        } else {
            require $viewFile;
        }
    }

    /**
     * Redirect to a URL relative to BASE_URL
     */
    protected function redirect(string $path): void
    {
        $base = rtrim($this->config['BASE_URL'] ?? '', '/');
        header('Location: ' . $base . '/' . ltrim($path, '/'));
        exit;
    }

    /**
     * Get POST input with optional sanitization
     */
    protected function input(string $key, mixed $default = null): mixed
    {
        $value = $_POST[$key] ?? $_GET[$key] ?? $default;
        if (is_string($value)) {
            return trim($value);
        }
        return $value;
    }

    /**
     * Escape output for HTML
     */
    protected function e(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Verify CSRF token from POST request
     */
    protected function verifyCsrf(): bool
    {
        $token = $_POST['csrf_token'] ?? '';
        return Auth::verifyCsrfToken($token);
    }

    /**
     * JSON response
     */
    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
