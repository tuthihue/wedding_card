<?php
namespace App\Core;
class Controller {
    protected function view(string $name, array $data = []): void {
        extract($data);
        require __DIR__ . '/../Views/' . $name . '.php';
    }
    protected function redirect(string $path): never {
        $baseUrl = defined('BASE_URL') ? rtrim(BASE_URL, '/') : '';
        if ($baseUrl !== '' && str_starts_with($path, '/') && !str_starts_with($path, '//')) {
            $path = $baseUrl . $path;
        }
        header('Location: ' . $path);
        exit;
    }
}
