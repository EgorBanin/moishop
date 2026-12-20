<?php declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

$registry = new \app\Registry([
    'http' => __DIR__ . '/http',
]);
$router = new \app\Router([
    '~^/$~' => 'http/index.php',
]);
$route = $router->route($_SERVER['REQUEST_URI']);
$handler = $registry->get($route->handlerId);
echo $handler($route->params);