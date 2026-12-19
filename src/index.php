<?php declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$router = new Router([
    `~^/$~` => 'http/index.php',
]);

$route = $router->route($_SERVER['REQUEST_URI']);
$handler = require $route->handlerId;
echo $handler($route->params);