<?php
/**
 * Authentication & Session Management with RBAC
 */

class Auth
{
    /**
     * Start session if not already started
     */
    public static function init(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Attempt login with username and password
     */
    public static function login(array $user): void
    {
        self::init();
        session_regenerate_id(true);

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['username']  = $user['username'];
        $_SESSION['role']      = $user['role'];
        $_SESSION['member_id'] = $user['member_id'];
        $_SESSION['email']     = $user['email'];
    }

    /**
     * Destroy session and logout
     */
    public static function logout(): void
    {
        self::init();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    /**
     * Check if user is logged in
     */
    public static function check(): bool
    {
        self::init();
        return isset($_SESSION['user_id']);
    }

    /**
     * Get current logged-in user data from session
     */
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id'        => $_SESSION['user_id'],
            'username'  => $_SESSION['username'],
            'role'      => $_SESSION['role'],
            'member_id' => $_SESSION['member_id'] ?? null,
            'email'     => $_SESSION['email'] ?? '',
        ];
    }

    /**
     * Get current user role
     */
    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    /**
     * Require login - redirect to login page if not authenticated
     */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            $config = require dirname(__DIR__) . '/config/app.php';
            $base = rtrim($config['BASE_URL'] ?? '', '/');
            header('Location: ' . $base . '/auth/login');
            exit;
        }
    }

    /**
     * Require specific roles - redirect to dashboard if unauthorized
     */
    public static function requireRole(array $roles): void
    {
        self::requireLogin();

        if (!in_array(self::role(), $roles, true)) {
            Flash::set('error', 'You do not have permission to access this page.');
            $config = require dirname(__DIR__) . '/config/app.php';
            $base = rtrim($config['BASE_URL'] ?? '', '/');
            header('Location: ' . $base . '/dashboard');
            exit;
        }
    }

    /**
     * Check if current user has one of the given roles
     */
    public static function hasRole(array $roles): bool
    {
        return self::check() && in_array(self::role(), $roles, true);
    }

    /**
     * Generate CSRF token
     */
    public static function csrfToken(): string
    {
        self::init();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     */
    public static function verifyCsrfToken(string $token): bool
    {
        self::init();
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
