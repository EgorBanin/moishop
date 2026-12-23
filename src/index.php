<?php declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

$registry = new \app\Registry([
    'http' => __DIR__ . '/http',
]);
$router = new \app\Router([
    '~^/$~' => 'http/index.php',
    '~^(?<method>(get|post)) /admin/(?<dir>.+)$~' => app\Route::template('http/admin/{dir}/{method}.php')->access(['admin']),
]);
$rq = \app\Request::fromEnv($_SERVER, file_get_contents('php://input'));
$handler = $router->route($rq->locator());
$handler = $registry->get($handler->handlerId);
echo $handler($handler->params);