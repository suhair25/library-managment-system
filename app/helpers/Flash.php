<?php
/**
 * Flash message helper for success/error notifications
 */

class Flash
{
    public static function set(string $type, string $message): void
    {
        Auth::init();
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    public static function get(): ?array
    {
        Auth::init();
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    public static function success(string $message): void
    {
        self::set('success', $message);
    }

    public static function error(string $message): void
    {
        self::set('error', $message);
    }
}
