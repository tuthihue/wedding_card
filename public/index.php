<?php
declare(strict_types=1);
session_start();
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
if (BASE_URL === '/') define('BASE_URL', '');
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $path = __DIR__ . '/../app/' . str_replace('\\', '/', $relative) . '.php';
        if (is_file($path)) require $path;
    }
});

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$baseUrl = rtrim(BASE_URL, '/');
if ($baseUrl !== '' && $path === $baseUrl) {
    $path = '/';
} elseif ($baseUrl !== '' && str_starts_with($path, $baseUrl . '/')) {
    $path = substr($path, strlen($baseUrl));
}
if ($path === '') $path = '/';
if ($path === '/') {
    (new App\Controllers\HomeController())->index();
} elseif ($path === '/wish') {
    (new App\Controllers\WishController())->store();
} else {
    http_response_code(404);
    echo 'Trang bạn tìm kiếm không tồn tại.';
}
