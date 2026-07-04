<?php
/**
 * URL Router - maps clean URLs to Controller@method
 */

class Router
{
    private string $controllerName = 'DashboardController';
    private string $method = 'index';
    private array $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        // Map URL segment to controller class name
        if (!empty($url[0])) {
            $controllerName = ucfirst(strtolower($url[0])) . 'Controller';
            $controllerFile = dirname(__DIR__) . '/controllers/' . $controllerName . '.php';

            if (file_exists($controllerFile)) {
                $this->controllerName = $controllerName;
                unset($url[0]);
            }
        }

        require_once dirname(__DIR__) . '/controllers/' . $this->controllerName . '.php';
        $controller = new $this->controllerName();

        if (!empty($url[1]) && method_exists($controller, $url[1])) {
            $this->method = $url[1];
            unset($url[1]);
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$controller, $this->method], $this->params);
    }

    /**
     * Parse ?url=controller/method/param1/param2
     */
    private function parseUrl(): array
    {
        if (isset($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        return [];
    }
}
