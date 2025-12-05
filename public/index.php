<?php
    define('BASE_PATH', dirname(__DIR__));
    require __DIR__ . "/../vendor/autoload.php";
    require __DIR__ . "/../app/core/router.php";

    $url = $_ENV['APP_URL'] ?? 'http://localhost/Inventario-Rubik/public';
    define('BASE_URL', $url);

    $router = new Router();
    require "../routes/web.php";
    
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $method = $_SERVER['REQUEST_METHOD'];

    $router->path($uri, $method);

?>