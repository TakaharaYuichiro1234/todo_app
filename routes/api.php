<?php

use App\Middlewares\AdminMiddleware;
use App\Middlewares\UserMiddleware;
use App\Middlewares\CsrfMiddleware;
use App\Controllers\Api\TodoApiController;

$router->add('GET', '/api/todos', TodoApiController::class, 'index');
$router->add('POST', '/api/todos', TodoApiController::class, 'store', [CsrfMiddleware::class]);
$router->add('DELETE', '/api/todos/{id}', TodoApiController::class, 'delete', [CsrfMiddleware::class]);
$router->add('GET', '/api/todos/search', TodoApiController::class, 'search');

return $router;