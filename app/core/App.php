<?php
/**
 * Application Bootstrap
 */

class App
{
    public static function run(): void
    {
        // Error reporting for development
        error_reporting(E_ALL);
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');

        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }
        ini_set('error_log', $logDir . '/error.log');

        // Load core classes
        require_once dirname(__DIR__) . '/core/Database.php';
        require_once dirname(__DIR__) . '/core/Model.php';
        require_once dirname(__DIR__) . '/core/Controller.php';
        require_once dirname(__DIR__) . '/core/Auth.php';
        require_once dirname(__DIR__) . '/core/Router.php';

        // Load helpers
        require_once dirname(__DIR__) . '/helpers/Flash.php';
        require_once dirname(__DIR__) . '/helpers/Validation.php';
        require_once dirname(__DIR__) . '/helpers/Pagination.php';

        Auth::init();

        new Router();
    }
}
