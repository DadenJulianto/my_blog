<?php

declare(strict_types=1);

class Controller
{
    public function view(string $viewPath, array $data = []): void
    {
        $file = ROOT_PATH . '/app/views/' . $viewPath . '.php';

        if (!file_exists($file)) {
            http_response_code(500);
            echo "View not found: {$viewPath}";
            return;
        }

        extract($data);
        require $file;
    }

    public function model(string $modelName): object
    {
        $file = ROOT_PATH . '/app/models/' . $modelName . '.php';

        if (!file_exists($file)) {
            throw new Exception("Model not found: {$modelName}");
        }

        require_once $file;

        return new $modelName();
    }
}