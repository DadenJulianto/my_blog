<?php

declare(strict_types=1);

class App
{
    private string $controller = 'HomeController';
    private string $method = 'index';
    private array $params = [];

    public function __construct()
    {
        $url = $this->getUrl();

        // 1) Controller
        if (!empty($url[0])) {
            $candidate = ucfirst($url[0]) . 'Controller';

            if (file_exists(ROOT_PATH . '/app/controllers/' . $candidate . '.php')) {
                $this->controller = $candidate;
                array_shift($url);
            }
        }

        require_once ROOT_PATH . '/app/controllers/' . $this->controller . '.php';
        $controllerObject = new $this->controller();

        // 2) Method
        if (!empty($url[0]) && method_exists($controllerObject, $url[0])) {
            $this->method = $url[0];
            array_shift($url);
        }

        // 3) Params
        $this->params = $url ? array_values($url) : [];

        // 4) Dispatch
        call_user_func_array([$controllerObject, $this->method], $this->params);
    }

    private function getUrl(): array
    {
        if (!isset($_GET['url'])) {
            return [];
        }

        $url = rtrim($_GET['url'], '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);

        return $url === '' ? [] : explode('/', $url);
    }
}